<?php

namespace App\Service;

use App\Models\Member;
use App\Repository\Member\MemberRepositoryInterface;

class MemberService {

    public function __construct(
        protected MemberRepositoryInterface $repository,
    ){}

    public function pagination(array $param, string $chatbotId): ?\Illuminate\Pagination\LengthAwarePaginator{
        return $this->repository->pagination($param, $chatbotId);
    }

    public function find(string $id): ?Member{
        return $this->repository->find($id);
    }

    public function findMemberTesting(string $chatbotId): ?Member{
        return $this->repository->findMemberTesting($chatbotId);
    }

    public function findByClientIdChannel(string $chatbotId, string $clientId, $channel): ?Member{
        return $this->repository->findByClientIdChannel($chatbotId, $clientId, $channel);
    }

    public function create(array $param): ?Member{
        return $this->repository->create($param);
    }

    public function update(string $id, array $param): ?Member{
        return $this->repository->update($id, $param);
    }

    public function delete(string $id): bool{
        return $this->repository->delete($id);
    }
}
