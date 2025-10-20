<?php

namespace App\Jobs;

use App\Enums\ChannelEnum;
use App\Enums\SenderTypeEnum;
use App\Models\Chatbot;
use App\Service\ChatbotConversationProcessor;
use App\Service\ChatbotService;
use App\Service\ConversationService;
use App\Service\MemberService;
use App\Service\TelegramService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;

class HandleIncomeMessageJob implements ShouldQueue{
    use Queueable;

    private string $chatbotId;
    private string $memberId;
    private string $clientId;
    private string $text;

    /**
     * @param string $chatbotId
     * @param string $memberId
     * @param string $clientId
     * @param string $text
     */
    public function __construct(string $chatbotId, string $memberId, string $clientId, string $text){
        $this->chatbotId = $chatbotId;
        $this->memberId = $memberId;
        $this->clientId = $clientId;
        $this->text = $text;
    }

    /**
     * Execute the job.
     */
    public function handle(ChatbotService $chatbotService, MemberService $memberService, ConversationService $conversationService,
                           ChatbotConversationProcessor $chatbotConversationProcessor): void{
        Log::info("HandleIncomeMessageJob Starting");

        $config  = $chatbotService->find($this->chatbotId);
        $member  = $memberService->find($this->memberId);

        $conversationBody['team_id']    = $config->team_id;
        $conversationBody['chatbot_id'] = $config->id;
        $conversationBody['member_id']  = $member->id;
        $conversation = $conversationService->upsert($conversationBody);

        $body['conversation_id'] = $conversation->id;
        $body['sender']          = SenderTypeEnum::USER->value;
        $body['text']            = $this->text;

        try {
            $conversationProcessor = $chatbotConversationProcessor->processConversation(
                chatbotId: $config->id,
                memberId: $member->id,
                params: $body,
            );

            $this->sendTelegram($config, $conversationProcessor['data']['text']);
            Log::info("HandleIncomeMessageJob Finished Processing Conversation");

            ProcessConversationSummaryJob::dispatch($body['conversation_id']);
        } catch (\Exception $e) {
            Log::error("HandleIncomeMessageJob Error: ".$e->getMessage());
        }
    }

    private function sendTelegram(Chatbot $chatbot, $replyMessage): void{
        $telegramChannel = $this->checkTelegramExist($chatbot->channel_list);

        if (!$telegramChannel) {

            return;
        }

        if (!$telegramChannel['config']){

            return;
        }

        if (!$telegramChannel['config']['api_key']){

            return;
        }

        $tg = new TelegramService($telegramChannel['config']['api_key']);

        try {
            $tg->sendMessage($this->clientId, $replyMessage);
        } catch (ConnectionException $e) {
            Log::error("Send Telegram Error: ".$e->getMessage());
        }
    }

    private function splitToolName(string $fn): array{
        $parts = explode('__', $fn, 2);

        return [$parts[0] ?? '', $parts[1] ?? ''];
    }

    private function checkTelegramExist(array $channelList): ?array{
        foreach ($channelList as $item) {
            if ($item['channel'] == ChannelEnum::TELEGRAM->value){

                return $item;
            }
        }

        return null;
    }
}
