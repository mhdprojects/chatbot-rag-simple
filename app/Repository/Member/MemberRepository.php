<?php

namespace App\Repository\Member;

use App\Enums\ChannelEnum;
use App\Helper\Constant;
use App\Models\Member;

class MemberRepository implements MemberRepositoryInterface {

    public function __construct(
        protected Member $model,
    ){}

    public function pagination(array $param, string $chatbotId): ?\Illuminate\Pagination\LengthAwarePaginator{
        $query = $this->model->query()
            ->where('channel', ChannelEnum::TESTING->value)
            ->with('subscriptionPlan')
            ->orderBy('name');

        if (!empty($param['keyword'])) {
            $query->where('name', 'ilike', '%' . $param['keyword'] . '%');
        }

        return $query->paginate(Constant::LIMIT);
    }

    public function find(string $id): ?Member{
        return $this->model->query()->find($id);
    }

    public function create(array $param): ?Member{
        return $this->model->query()->updateOrCreate([
            'client_id' => $param['client_id'],
            'chatbot_id' => $param['chatbot_id'],
            'team_id' => $param['team_id'],
        ], $param);
    }

    public function update(string $id, array $param): ?Member{
        $data = $this->model->query()->find($id);
        if (!$data) {
            return null; // or throw an exception
        }
        $data->update($param);

        return $data;
    }

    public function delete(string $id): bool{
        $data = $this->model->query()->find($id);
        if (!$data) {
            return false; // or throw an exception
        }
        $data->delete();

        return true;
    }

    public function findMemberTesting(string $chatbotId): ?Member{
        return $this->model->query()
            ->where('chatbot_id', $chatbotId)
            ->where('channel', ChannelEnum::TESTING->value)
            ->first();
    }

    public function findByClientIdChannel(string $chatbotId, string $clientId, $channel): ?Member{
        return $this->model->query()
            ->where('chatbot_id', $chatbotId)
            ->where('client_id', $clientId)
            ->where('channel', $channel)
            ->first();
    }
}
