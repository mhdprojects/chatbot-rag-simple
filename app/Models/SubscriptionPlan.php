<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlan extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected $fillable = [
        'name',
        'price',
        'features',
        'is_active',
        'is_free',
        'description',
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'float',
    ];
}
