<?php

namespace App\Models;

use App\Helper\TeamScope;
use App\Observers\ChatbotObserve;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy(ChatbotObserve::class)]
class Chatbot extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected static function booted(): void{
//        static::addGlobalScope(new TeamScope());
    }

    protected $fillable = [
        'team_id',
        'name',
        'assistant_name',
        'subscription_plan_id',
        'channel_list',
        'greeting_message',
        'persona_prompt',
        'is_active',
        'active_from_at',
        'active_until_at',
        'roles_and_objectives',
        'language_style',
        'response_rules',
        'example_output',
    ];

    protected $casts = [
        'channel_list' => 'array',
        'active_from_at' => 'datetime',
        'active_until_at' => 'datetime',
    ];

    public function subscriptionPlan(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(SubscriptionPlan::class);
    }
}
