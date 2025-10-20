<?php

namespace App\Repository\Chatbot;

use App\Models\Chatbot;
use Illuminate\Database\Eloquent\Collection;

interface ChatbotRepositoryInterface{
    public function pagination(array $param): ?\Illuminate\Pagination\LengthAwarePaginator;
    public function find(string $id): ?Chatbot;
    public function create(array $param): ?Chatbot;
    public function update(string $id, array $param): ?Chatbot;
    public function delete(string $id): bool;
}
