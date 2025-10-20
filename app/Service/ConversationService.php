<?php

namespace App\Service;

use App\AiAgent\ChatGPT;
use App\Enums\SenderTypeEnum;
use App\Models\Conversation;
use App\Models\Message;
use App\Repository\Conversation\ConversationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class ConversationService {

    public function __construct(
        protected ConversationRepositoryInterface $repository,
    ){}

    public function findConversationByMember(string $memberId): ?Conversation{
        return $this->repository->findConversationByMember($memberId);
    }

    public function getChatConversationById(string $conversationId): ?Collection{
        return $this->repository->getChatConversationById($conversationId);
    }

    public function create(array $params): ?Message{
        $data = $this->repository->create($params);

        $this->repository->incTurn($data->conversation_id);

        return $data;
    }

    public function getContext(string $conversationId, int $lastN = 10, int $maxSummaryChars = 2000): ?array{
        return $this->repository->getContext($conversationId, $lastN, $maxSummaryChars);
    }

    public function maybeSummarize(string $conversationId, int $turnThreshold = 8, int $minMessages = 12): void{
        $conversation   = $this->repository->findConversation($conversationId);
        if (!$conversation){
            return;
        }
        $messages       = $this->repository->getChatConversationById($conversationId);

        if (count($messages) === 0) return;

        if (count($messages) <= $minMessages) return;

        $turns = (int) ($conversation->turns_count ?? 0);
        if ($turns % $turnThreshold !== 0) return;

        $oldSummary = (string) ($conversation->rolling_summary ?? '');
        $dialog = $messages->map(function ($m) {
            $speaker = $m->type === SenderTypeEnum::USER ? 'User' : 'Bot';
            return "{$speaker}: ".trim((string) $m->message);
        })->implode("\n");

        $system = "Kamu adalah notulis percakapan. Buat ringkasan percakapan yang ringkas, fokus pada niat pengguna, preferensi eksplisit, batasan, dan keputusan. Sertakan poin aksi jika ada. Bahasa Indonesia, bullet atau paragraf singkat.";
        $user = <<<TXT
                Ringkasan yang ada (boleh diringkas ulang dan digabung):
                """
                {$oldSummary}
                """

                Percakapan lengkap hingga saat ini:
                """
                {$dialog}
                """

                Instruksi:
                - Gabungkan menjadi ringkasan tunggal.
                - Maksimal 20 baris.
                - Tarik preferensi/pantangan pengguna jika muncul.
                - Jangan menyertakan data PII.
                TXT;

        $agent = new ChatGPT();
        $promptMessage = [
            ['role' => 'system', 'content' => $system],
            ['role' => 'user',   'content' => $user],
        ];

        try{
            $responseData = $agent->getChatCompletion(
                messages: $promptMessage,
            );

            $rollingSummary = $responseData['choices'][0]['message']['content'];
        }catch (\Throwable $e) {
            Log::error("Summary Chat: {$conversationId} | {$e->getMessage()}");
            return;
        }

        $this->repository->updateConversation([
            'rolling_summary' => $rollingSummary,
            'summary_updated_at' => now(),
        ], $conversationId);
    }

    public function upsert(array $params): ?Conversation{
        return $this->repository->createConversation($params);
    }

    public function getConversationsByChatbotId(string $chatbotId): ?Collection{
        return $this->repository->getChatConversationByChatbot($chatbotId);
    }
}
