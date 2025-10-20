<?php

namespace App\Models;

use App\Enums\ChannelEnum;
use App\Helper\TeamScope;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected static function booted(): void{
//        static::addGlobalScope(new TeamScope());
    }

    protected $fillable = [
        'team_id',
        'chatbot_id',
        'name',
        'channel',
        'client_id',
        'info', // array of additional information
    ];

    protected $casts = [
        'info' => 'array',
        'channel' => ChannelEnum::class,
    ];

    public function chatbot(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(Chatbot::class);
    }
}
