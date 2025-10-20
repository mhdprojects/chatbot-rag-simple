<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wallet extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected $fillable = [
        'team_id',
        'balance',
    ];

    public function team(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(Team::class);
    }

    public function transactions(): \Illuminate\Database\Eloquent\Relations\HasMany{
        return $this->hasMany(WalletTransaction::class);
    }
}
