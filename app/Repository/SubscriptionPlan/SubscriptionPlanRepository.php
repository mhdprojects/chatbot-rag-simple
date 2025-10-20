<?php

namespace App\Repository\SubscriptionPlan;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Collection;

class SubscriptionPlanRepository implements SubscriptionPlanRepositoryInterface{

    public function __construct(
        protected SubscriptionPlan $model,
    ){}

    public function show(): ?Collection{
        return $this->model->query()->orderBy('price')
            ->where('is_active', true)
            ->get();
    }

    public function find($id): SubscriptionPlan{
        return $this->model->query()->find($id);
    }
}
