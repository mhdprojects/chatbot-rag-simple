<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionPlanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array{
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => (float) $this->price,
            'features' => $this->features,
            'is_free' => $this->is_free,
            'is_active' => $this->is_active,
            'description' => $this->description,
        ];
    }
}
