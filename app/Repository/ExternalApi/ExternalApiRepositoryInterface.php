<?php

namespace App\Repository\ExternalApi;

use App\Models\ExternalApiConfig;
use Illuminate\Database\Eloquent\Collection;

interface ExternalApiRepositoryInterface{
    public function pagination(array $param, string $chatbotId): ?\Illuminate\Pagination\LengthAwarePaginator;
    public function get($chatbotId): ?Collection;
    public function find(string $id): ?ExternalApiConfig;
    public function create(array $param): ?ExternalApiConfig;
    public function update(string $id, array $param): ?ExternalApiConfig;
    public function delete(string $id): bool;
    public function findByCode(string $chatbotId, string $code): ?ExternalApiConfig;
}
