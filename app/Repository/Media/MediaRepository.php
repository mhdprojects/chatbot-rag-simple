<?php

namespace App\Repository\Media;

use App\Models\Media;

class MediaRepository implements MediaRepositoryInterface {

    public function create(array $data): ?Media{
        return Media::query()->create($data);
    }

    public function find(string $id): ?Media{
        return Media::query()->find($id);
    }

    public function delete(string $id): bool{
        $media = $this->find($id);
        if (!$media) {
            return false;
        }

        return $media->delete();
    }
}
