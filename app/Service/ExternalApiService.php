<?php

namespace App\Service;

use App\Models\ExternalApiConfig;
use App\Repository\ExternalApi\ExternalApiRepositoryInterface;
use Illuminate\Support\Str;

class ExternalApiService {

    public function __construct(
        protected ExternalApiRepositoryInterface $repository,
    ){}

    public function pagination(array $param, string $chatbotId): ?\Illuminate\Pagination\LengthAwarePaginator{
        return $this->repository->pagination($param, $chatbotId);
    }

    public function find(string $id): ?ExternalApiConfig{
        return $this->repository->find($id);
    }

    public function create(array $param): ?ExternalApiConfig{
        $param = $this->getParamEndPoint($param);

        return $this->repository->create($param);
    }

    public function update(string $id, array $param): ?ExternalApiConfig{
        $param = $this->getParamEndPoint($param);

        return $this->repository->update($id, $param);
    }

    public function delete(string $id): bool{
        return $this->repository->delete($id);
    }

    /**
     * @param array $param
     * @return array
     */
    private function getParamEndPoint(array $param): array
    {
        for ($i = 0; $i < count($param['endpoints_config']); $i++) {
            $prefix = Str::slug(Str::lower($param['endpoints_config'][$i]['name']), '_');

            $param['endpoints_config'][$i]['code'] = $prefix;
        }

        $param['code'] = Str::slug(Str::lower($param['api_name']), '_');
        return $param;
    }
}
