<?php

namespace App\Repository\Knowledge;

use App\Helper\Constant;
use App\Models\Knowledge;
use App\Models\KnowledgeChunk;

class KnowledgeRepository implements KnowledgeRepositoryInterface {

    public function __construct(
        protected Knowledge $model,
    ){}

    public function pagination(array $param, string $chatbotId): ?\Illuminate\Pagination\LengthAwarePaginator{
        $query = $this->model->query()
            ->where('chatbot_id', $chatbotId)
            ->with('media')
            ->orderBy('title');

        if (!empty($param['keyword'])) {
            $query->where('title', 'ilike', '%' . $param['keyword'] . '%');
        }

        return $query->paginate(Constant::LIMIT);
    }

    public function find(string $id): ?Knowledge{
        return $this->model->query()
            ->with('media')
            ->where('id', $id)
            ->firstOrFail();
    }

    public function create(array $param): ?Knowledge{

        return $this->model->query()->create($param);
    }

    public function update(string $id, array $param): ?Knowledge{
        $data = $this->model->query()->find($id);
        $data->update($param);

        return $data;
    }

    public function delete(string $id): bool{
        $data = $this->model->query()->find($id);
        $data->chunks()->delete();
        $data->delete();

        return true;
    }

    public function clearChunks(string $knowledgeId): bool{
        KnowledgeChunk::query()->where('knowledge_id', $knowledgeId)
            ->delete();

        return true;
    }

    public function createChunk(array $param): ?KnowledgeChunk{
        return KnowledgeChunk::query()->create($param);
    }
}
