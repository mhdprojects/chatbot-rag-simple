<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Team extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected $fillable = [
        'name',
        'is_active',
    ];

    public function users(): \Illuminate\Database\Eloquent\Relations\BelongsToMany{
        return $this->belongsToMany(User::class, 'user_team');
    }

    public function wallet(): \Illuminate\Database\Eloquent\Relations\HasOne{
        return $this->hasOne(Wallet::class);
    }
}
