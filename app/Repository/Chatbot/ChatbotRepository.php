<?php

namespace App\Repository\Chatbot;

use App\Helper\Constant;
use App\Models\Chatbot;

class ChatbotRepository implements ChatbotRepositoryInterface {

    public function __construct(
        protected Chatbot $model,
    ){}

    public function pagination(array $param): ?\Illuminate\Pagination\LengthAwarePaginator{
        $query = $this->model->query()
            ->with('subscriptionPlan')
            ->orderBy('name');

        if (!empty($param['keyword'])) {
            $query->where('name', 'ilike', '%' . $param['keyword'] . '%');
        }

        return $query->paginate(Constant::LIMIT);
    }

    public function find(string $id): ?Chatbot{
        return $this->model->query()
            ->with('subscriptionPlan')
            ->where('id', $id)
            ->firstOrFail();
    }

    public function create(array $param): ?Chatbot{
        return $this->model->query()->create($param);
    }

    public function update(string $id, array $param): ?Chatbot{
        $data = $this->model->query()->find($id);
        $data->update($param);

        return $data;
    }

    public function delete(string $id): bool{
        $data = $this->model->query()->find($id);
        $data->delete();

        return true;
    }
}
