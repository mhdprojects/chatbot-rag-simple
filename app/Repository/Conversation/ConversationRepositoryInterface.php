<?php

namespace App\Repository\Conversation;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Eloquent\Collection;

interface ConversationRepositoryInterface{
    public function findConversation(string $conversationId): ?Conversation;
    public function updateConversation(array $params, string $conversationId): bool;
    public function findConversationByMember(string $memberId): ?Conversation;
    public function getChatConversationById(string $conversationId): ?Collection;
    public function getChatConversationByChatbot(string $chatbotId): ?Collection;
    public function create(array $params): ?Message;
    public function incTurn(string $conversationId): ?bool;
    public function getContext(string $conversationId, int $lastN = 10, int $maxSummaryChars = 2000): ?array;
    public function createConversation(array $params): ?Conversation;
}
