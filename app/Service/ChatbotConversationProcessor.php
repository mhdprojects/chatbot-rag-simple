<?php

namespace App\Service;

use App\AiAgent\ChatGPT;
use App\Enums\SenderTypeEnum;
use App\Helper\Utils;
use App\Prompt\GreetingDetector;
use App\Prompt\PromptSystem;
use Illuminate\Support\Facades\Log;

class ChatbotConversationProcessor{
    public function __construct(
        protected ChatbotService $chatbotService,
        protected MemberService $memberService,
        protected ConversationService $conversationService,
        protected SemanticSearchService $semanticSearchService,
        protected ToolSchemaBuilderApiService $toolSchemaBuilderApiService,
        protected ExternalApiClient $externalApiClient
    ){}

    /**
     * @throws \Exception
     */
    public function processConversation(
        string $chatbotId,
        string $memberId,
        array $params,
    ): ?array {

        $config  = $this->chatbotService->find($chatbotId);
        $member  = $this->memberService->find($memberId);

        $agent = new ChatGPT();

        $tools = $this->toolSchemaBuilderApiService->buildTools($chatbotId);
        Log::info("Tools Function Available: ".count($tools));
        Log::info(json_encode($tools));

        $memory     = $this->conversationService->getContext($params['conversation_id'], 6);
        $summary    = $memory['summary'] ?? '';
        $recent     = $memory['recent'] ?? [];

        $result = $this->conversationService->create($params);

        $embeddingQuestion = $agent->getEmbedding(input: $result->text);
        $vectorQuestion = $embeddingQuestion['data'][0]['embedding'];

        $contexts = $this->semanticSearchService->search(
            teamId: $config->team_id,
            chatbotId: $config->id,
            queryEmbedding: $vectorQuestion,
        );

        $promptSystem = new PromptSystem(new GreetingDetector());
        $isGreeting = $promptSystem->isGreeting($result->text);
        $isSalam    = $promptSystem->isSalam($result->text);

        $systemPrompt = $promptSystem->greetingSystemPrompt($config);

        $contextStr = Utils::formatContexts($contexts, 2000);
        $greetLead = $promptSystem->suggestedGreeting($isSalam);

        $recentStr = collect($recent)->map(function ($m) {
            $role = $m['role'] ===  'user' ? 'User' : 'Bot';
            return $role.': '.$m['text'];
        })->implode("\n");

        $userPrompt   = <<<PROMPT
                        Jika perlu, awali jawabanmu dengan: "{$greetLead}!".

                        Ringkasan percakapan sejauh ini (ingat dan konsisten):
                        """
                        {$summary}
                        """

                        Percakapan terakhir:
                        """
                        {$recentStr}
                        """

                        Pertanyaan pengguna saat ini:
                        """
                        {$result->text}
                        """

                        Gunakan konteks berikut jika relevan:
                        """
                        {$contextStr}
                        """

                        Instruksi:
                        - Jangan mengarang atau Jika informasi tidak ada di konteks, katakan belum tersedia.
                        - Jawaban maksimal 160 kata, fokus pada inti.
                        PROMPT;

        $systemPrompt = Utils::truncate(Utils::sanitize($systemPrompt), 2000);
        $userPrompt   = Utils::truncate(Utils::sanitize($userPrompt),   6000);

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user',   'content' => $userPrompt],
        ];
        $responseData = $agent->getChatCompletion(
            messages: $messages,
            tools: $tools,
        );

        $externalContext = [];
        $choices = $responseData['choices'][0]['message'];
        $tokenUsage = $responseData['usage'];

        if (!empty($choices['tool_calls'])){
            $messages[] = [
                'role' => 'assistant',
                'content' => null,
                'tool_calls' => array_map(function ($tc) {
                    return [
                        'id' => $tc['id'],
                        'type' => 'function',
                        'function' => [
                            'name' => $tc['function']['name'],
                            'arguments' => $tc['function']['arguments'],
                        ],
                    ];
                }, $choices['tool_calls']),
            ];

            foreach ($choices['tool_calls'] as $toolCall) {
                $fnName = $toolCall['function']['name'] ?? '';
                $args = json_decode($toolCall['function']['arguments'] ?? '{}', true) ?? [];

                [$api, $code] = $this->splitToolName($fnName);
                Log::info("API: ".$api . " code: ".$code);

                try {
                    $responseExternalAPi = $this->externalApiClient->call(
                        chatbotId: $config->id,
                        apiCode: $api,
                        endpointKeyOrCode: $code,
                        params: $args,
                    );
                    Log::info("External API Response");
                    Log::info(json_encode($responseExternalAPi));
                    $externalContext[$api.':'.$code] = $responseExternalAPi;

                    $messages[] = [
                        'role' => 'tool',
                        'tool_call_id' => $toolCall['id'],
                        'content' => json_encode($responseExternalAPi, JSON_UNESCAPED_UNICODE),
                    ];
                }catch (\Throwable $e) {
                    Log::warning('Auto external call failed', ['fn' => $fnName, 'err' => $e->getMessage()]);
                    $messages[] = [
                        'role' => 'tool',
                        'tool_call_id' => $toolCall['id'],
                        'content' => json_encode(['error' => true, 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE),
                    ];
                }
            }

            $responseData = $agent->getChatCompletion(
                messages: $messages,
            );

            $tokenUsage['prompt_tokens'] += $responseData['usage']['prompt_tokens'];
            $tokenUsage['completion_tokens'] += $responseData['usage']['completion_tokens'];
            $tokenUsage['total_tokens'] += $responseData['usage']['total_tokens'];
        }

        $bot['text']                = $responseData['choices'][0]['message']['content'];
        $bot['conversation_id']     = $params['conversation_id'];
        $bot['sender']              = SenderTypeEnum::BOT->value;
        $bot['parent_id']           = $result->id;
        $bot['prompt_tokens']       = $tokenUsage['prompt_tokens'];
        $bot['completion_tokens']   = $tokenUsage['completion_tokens'];
        $bot['total_tokens']        = $tokenUsage['total_tokens'];

        $botResult = $this->conversationService->create($bot);

        return [
            'status'    => true,
            'message'   => 'Conversation created successfully',
            'data'      => $botResult->toArray(),
            'external_context' => $externalContext,
            'contexts' => array_map(function ($c, $i) {
                return [
                    'no'            => $i + 1,
                    'chunk_id'      => $c['chunk_id'] ?? null,
                    'knowledge_id'  => $c['knowledge_id'] ?? null,
                    'score'         => $c['score'] ?? null,
                ];
            }, $contexts, array_keys($contexts)),
        ];
    }

    private function splitToolName(string $fn): array{
        $parts = explode('__', $fn, 2);

        return [$parts[0] ?? '', $parts[1] ?? ''];
    }
}
