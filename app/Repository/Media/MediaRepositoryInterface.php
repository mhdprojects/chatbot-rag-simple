<?php

namespace App\Repository\Media;

use App\Models\Media;

interface MediaRepositoryInterface{
    public function create(array $data): ?Media;
    public function find(string $id): ?Media;
    public function delete(string $id): bool;
}
