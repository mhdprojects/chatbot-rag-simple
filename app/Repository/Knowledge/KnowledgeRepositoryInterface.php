<?php

namespace App\Repository\Knowledge;

use App\Models\Knowledge;
use App\Models\KnowledgeChunk;

interface KnowledgeRepositoryInterface{
    public function pagination(array $param, string $chatbotId): ?\Illuminate\Pagination\LengthAwarePaginator;
    public function find(string $id): ?Knowledge;
    public function create(array $param): ?Knowledge;
    public function update(string $id, array $param): ?Knowledge;
    public function delete(string $id): bool;
    public function clearChunks(string $knowledgeId): bool;
    public function createChunk(array $param): ?KnowledgeChunk;
}
