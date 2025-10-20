<?php

namespace App\Repository\Conversation;

use App\Enums\ChannelEnum;
use App\Enums\SenderTypeEnum;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ConversationRepository implements ConversationRepositoryInterface {

    public function __construct(
        protected Conversation $conversation,
        protected Message $message,
    ){}

    public function findConversationByMember(string $memberId): ?Conversation{
        return $this->conversation->query()
            ->where('member_id', $memberId)
            ->with('messages')
            ->first();
    }

    public function getChatConversationById(string $conversationId): ?Collection{
        return $this->message->query()
            ->where('conversation_id', $conversationId)
            ->orderBy('created_at')
            ->get();
    }

    public function create(array $params): ?Message{
        return $this->message->query()->create($params)->fresh();
    }

    public function incTurn(string $conversationId): ?bool{
        $data = $this->conversation->query()->findOrFail($conversationId);

        $data->update([
            'turns_count' => DB::raw('COALESCE(turns_count, 0) + 1'),
        ]);

        return true;
    }

    public function getContext(string $conversationId, int $lastN = 10, int $maxSummaryChars = 2000): ?array{
        $conversation = $this->conversation->query()->findOrFail($conversationId);
        $messages = $this->message->query()->where('conversation_id', $conversationId)
            ->orderByDesc('created_at')
            ->limit($lastN)
            ->get()
            ->reverse()
            ->values();

        $summary = (string) ($conversation->rolling_summary ?? '');
        if (mb_strlen($summary, 'UTF-8') > $maxSummaryChars) {
            $summary = mb_substr($summary, 0, $maxSummaryChars, 'UTF-8');
        }

        return [
            'summary' => $summary,
            'recent'  => $messages->map(fn($m) => [
                'role' => $m->sender === SenderTypeEnum::USER ? 'user' : 'assistant',
                'text' => $m->text,
                'ts'   => $m->created_at?->toIso8601String(),
            ])->all(),
        ];
    }

    public function findConversation(string $conversationId): ?Conversation{
        return $this->conversation->query()->findOrFail($conversationId);
    }

    public function updateConversation(array $params, string $conversationId): bool{
        $data = $this->findConversation($conversationId);
        $data->update($params);

        return true;
    }

    public function createConversation(array $params): ?Conversation{
        $params['start_time'] = now();

        return $this->conversation->query()->updateOrCreate([
            'team_id' => $params['team_id'],
            'chatbot_id' => $params['chatbot_id'],
            'member_id' => $params['member_id'],
        ], $params);
    }

    public function getChatConversationByChatbot(string $chatbotId): ?Collection{
        return $this->conversation->query()
            ->where('chatbot_id', $chatbotId)
//            ->whereHas('member', function ($query) {
//                $query->where('channel', '!=', ChannelEnum::TESTING->value);
//            })
            ->with('member')
            ->withCount('messages')
            ->orderByDesc('updated_at')
            ->get();
    }
}
