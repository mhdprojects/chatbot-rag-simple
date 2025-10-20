<?php

namespace App\Models;

use App\Enums\WalletTransactionStatusEnum;
use App\Enums\WalletTransactionTypeEnum;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WalletTransaction extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected $fillable = [
        'team_id',
        'wallet_id',
        'type', // ['top-up', 'subscription']
        'amount',
        'chatbot_id',
        'subscription_plan_id',
        'user_id',
        'status', // ['pending', 'paid', 'failed']
        'meta', // JSON field for additional data
        'error_message', // For storing error messages if any
    ];

    protected $casts = [
        'type' => WalletTransactionTypeEnum::class,
        'status' => WalletTransactionStatusEnum::class,
        'meta' => 'array', // Cast meta to array for JSON handling
        'error_message' => 'string', // Ensure error_message is treated as a string
    ];

    public function team(): BelongsTo{
        return $this->belongsTo(Team::class);
    }

    public function wallet(): BelongsTo{
        return $this->belongsTo(Wallet::class);
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function chatbot(): BelongsTo{
        return $this->belongsTo(Chatbot::class);
    }

    public function subscriptionPlan(): BelongsTo{
        return $this->belongsTo(SubscriptionPlan::class);
    }
}
