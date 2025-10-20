<?php

namespace App\Models;

use App\Enums\AuthTypeEnum;
use App\Helper\DefaultTeam;
use App\Helper\TeamScope;
use App\Traits\Encryptable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExternalApiConfig extends Model{
    use SoftDeletes, HasVersion4Uuids, Encryptable;

    protected static function booted(): void{
//        static::addGlobalScope(new TeamScope());
//
//        static::creating(function (ExternalApiConfig $model) {
//            $model->team_id = DefaultTeam::check();
//        });
    }

    protected $fillable = [
        'team_id',
        'chatbot_id',
        'api_name',
        'code',
        'base_url',
        'auth_type', // Contoh: 'bearer_token',
        'credentials', // Disimpan dalam bentuk terenkripsi
        'endpoints_config', // JSON untuk mapping endpoint (misal: "check_stock_path": "/api/v1/stock/{id}")
        'is_active',
    ];

    protected $casts = [
        'endpoints_config' => 'array',
    ];

    protected $encryptable = [
        'credentials',
    ];

    protected function authType(): Attribute{
        return Attribute::make(
            get: fn (?string $value) => $value ? AuthTypeEnum::from($value) : null,
            set: fn (AuthTypeEnum|string|null $value) => match (true) {
                $value instanceof AuthTypeEnum => $value->value,
                is_string($value) && AuthTypeEnum::tryFrom($value) !== null => $value,
                default => null
            },
        );
    }

    public function chatbot(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(Chatbot::class);
    }
}
