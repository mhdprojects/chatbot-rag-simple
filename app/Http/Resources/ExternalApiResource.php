<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExternalApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array{
        return [
            'id' => $this->id,
            'api_name' => $this->api_name,
            'base_url' => $this->base_url,
            'auth_type' => $this->auth_type ? [
                'value' => $this->auth_type->value,
                'label' => $this->auth_type->label(),
            ] : null,
            'credentials' => $this->credentials,
            'endpoints_config' => $this->endpoints_config,
            'is_active' => $this->is_active,
        ];
    }
}
