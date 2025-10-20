<?php

namespace App\Service;

use App\Models\Knowledge;
use App\Models\KnowledgeChunk;
use App\Repository\Knowledge\KnowledgeRepositoryInterface;

class KnowledgeService{

    public function __construct(
        protected KnowledgeRepositoryInterface $repository,
    ){}

    public function pagination(array $param, string $chatbotId): ?\Illuminate\Pagination\LengthAwarePaginator{
        return $this->repository->pagination($param, $chatbotId);
    }

    public function find(string $id): ?Knowledge{
        return $this->repository->find($id);
    }

    public function create(array $param): ?Knowledge{
        return $this->repository->create($param);
    }

    public function update(string $id, array $param): ?Knowledge{
        return $this->repository->update($id, $param);
    }

    public function delete(string $id): bool{
        return $this->repository->delete($id);
    }

    public function clearChunks(string $knowledgeId): bool{
        return $this->repository->clearChunks($knowledgeId);
    }

    public function createChunk(array $param): ?KnowledgeChunk{
        return $this->repository->createChunk($param);
    }
}
