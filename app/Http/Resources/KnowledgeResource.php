<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KnowledgeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array{
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => [
                'value' => $this->type->value,
                'label' => $this->type->label(),
                'color' => $this->type->color(),
            ],
            'media_id' => $this->media_id,
            'content' => $this->content,
            'status' => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
                'color' => $this->status->color(),
            ],
            'total_chunks' => $this->total_chunks,
            'error_message' => $this->error_message,
            'media' => $this->whenLoaded('media') ? new MediaResource($this->media) : null,
            'user_id' => $this->user_id,
            'user' => $this->whenLoaded('user') ? new UserResource($this->user) : null,
            'created_at' => $this->created_at,
        ];
    }
}
