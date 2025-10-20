<?php

namespace App\Service;

use App\Models\SubscriptionPlan;
use App\Repository\SubscriptionPlan\SubscriptionPlanRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SubscriptionPlanService{

    public function __construct(
        protected SubscriptionPlanRepositoryInterface $repository,
    ){}

    public function show(): ?Collection{
        return $this->repository->show();
    }

    public function find($id): SubscriptionPlan{
        return $this->repository->find($id);
    }
}
