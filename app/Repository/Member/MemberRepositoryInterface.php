<?php

namespace App\Repository\Member;

use App\Models\Member;

interface MemberRepositoryInterface{
    public function pagination(array $param, string $chatbotId): ?\Illuminate\Pagination\LengthAwarePaginator;
    public function find(string $id): ?Member;
    public function findByClientIdChannel(string $chatbotId, string $clientId, $channel): ?Member;
    public function findMemberTesting(string $chatbotId): ?Member;
    public function create(array $param): ?Member;
    public function update(string $id, array $param): ?Member;
    public function delete(string $id): bool;
}
