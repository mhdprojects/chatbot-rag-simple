<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array{
        $result = [
            'id' => $this->id,
            'member_id' => $this->member_id,
            'updated_at' => $this->updated_at->diffForHumans(),
            'member' => $this->whenLoaded('member') ? new MemberResource($this->member) : null,
        ];

        $result['messages_count'] = 0;
        if ($this->messages_count){
            $result['messages_count'] = $this->messages_count;
        }

        return $result;
    }
}
