<?php

namespace App\Repository\ExternalApi;

use App\Helper\Constant;
use App\Models\ExternalApiConfig;
use Illuminate\Database\Eloquent\Collection;

class ExternalApiRepository implements ExternalApiRepositoryInterface {

    public function __construct(
        protected ExternalApiConfig $model,
    ){}

    public function pagination(array $param, string $chatbotId): ?\Illuminate\Pagination\LengthAwarePaginator{
        $query = $this->model->query()
            ->where('chatbot_id', $chatbotId)
            ->orderBy('api_name');

        if (!empty($param['keyword'])) {
            $query->where('api_name', 'ilike', '%' . $param['keyword'] . '%');
        }

        return $query->paginate(Constant::LIMIT);
    }

    public function find(string $id): ?ExternalApiConfig{
        return $this->model->query()->find($id);
    }

    public function create(array $param): ?ExternalApiConfig{
        return $this->model->query()->create($param);
    }

    public function update(string $id, array $param): ?ExternalApiConfig{
        $data = $this->model->query()->find($id);
        $data->update($param);

        return $data;
    }

    public function delete(string $id): bool{
        $data = $this->model->query()->find($id);
        $data->delete();

        return $data;
    }

    public function get($chatbotId): ?Collection{
        return $this->model->query()->where('chatbot_id', $chatbotId)
            ->where('is_active', true)
            ->get();
    }

    public function findByCode(string $chatbotId, string $code): ?ExternalApiConfig{
        return $this->model->query()
            ->where('chatbot_id', $chatbotId)
            ->where('code', $code)
            ->where('is_active', true)
            ->firstOrFail();
    }
}
