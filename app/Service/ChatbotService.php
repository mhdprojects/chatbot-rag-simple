<?php

namespace App\Service;

use App\Enums\ChannelEnum;
use App\Helper\Constant;
use App\Models\Chatbot;
use App\Repository\Chatbot\ChatbotRepositoryInterface;

class ChatbotService {

    public function __construct(
        protected ChatbotRepositoryInterface $repository,
    ){}

    public function pagination(array $param): ?\Illuminate\Pagination\LengthAwarePaginator{
        return $this->repository->pagination($param);
    }

    public function find(string $id): ?Chatbot{
        return $this->repository->find($id);
    }

    public function create(array $param): ?Chatbot{
        $param['roles_and_objectives'] = Constant::DEFAULT_ROLE_OBJECTIVES;
        $param['language_style'] = Constant::DEFAULT_LANGUAGE_STYLE;
        $param['response_rules'] = Constant::DEFAULT_RESPONSE_RULES;
        $param['example_output'] = Constant::DEFAULT_EXAMPLE_OUTPUT;
        $param['greeting_message'] = Constant::DEFAULT_GREETING;
        $param['assistant_name'] = $param['name'];
        $param['is_active'] = true;
        $param['channel_list'] = [
            [
                'channel' => ChannelEnum::TELEGRAM->value,
                'config' => [
                    'api_key' => '',
                    'is_active' => false,
                ]
            ],
        ];

        return $this->repository->create($param);
    }

    public function update(string $id, array $param): ?Chatbot{
        return $this->repository->update($id, $param);
    }

    public function delete(string $id): bool{
        return $this->repository->delete($id);
    }
}
