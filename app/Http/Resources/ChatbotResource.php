<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatbotResource extends JsonResource{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array{
        return [
            'id' => $this->id,
            'name' => $this->name,
            'assistant_name' => $this->assistant_name,
            'subscription_plan_id' => $this->subscription_plan_id,
            'subscription_plan' => $this->whenLoaded('subscriptionPlan') ? new SubscriptionPlanResource($this->whenLoaded('subscriptionPlan')) : null,
            'channel_list' => $this->channel_list,
            'greeting_message' => $this->greeting_message,
            'persona_prompt' => $this->persona_prompt,
            'roles_and_objectives' => $this->roles_and_objectives,
            'language_style' => $this->language_style,
            'response_rules' => $this->response_rules,
            'example_output' => $this->example_output,
            'is_active' => $this->is_active,
            'active_from_at' => $this->active_from_at?->toDateTimeString(),
            'active_until_at' => $this->active_until_at?->toDateTimeString(),
        ];
    }
}
