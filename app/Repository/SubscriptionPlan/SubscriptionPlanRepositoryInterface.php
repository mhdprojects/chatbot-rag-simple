<?php

namespace App\Repository\SubscriptionPlan;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Collection;

interface SubscriptionPlanRepositoryInterface{
    public function show(): ?Collection;
    public function find($id): SubscriptionPlan;
}
