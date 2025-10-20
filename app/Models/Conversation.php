<?php

namespace App\Models;

use App\Helper\TeamScope;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conversation extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected static function booted(): void{
//        static::addGlobalScope(new TeamScope());
    }

    protected $fillable = [
        'team_id',
        'chatbot_id',
        'member_id',
        'start_time',
        'end_time',
        'rolling_summary',
        'summary_updated_at',
        'turns_count',
    ];

    protected $casts = [
        'updated_at' => 'datetime'
    ];

    public function chatbot(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(Chatbot::class);
    }

    public function member(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(Member::class);
    }

    public function messages(): \Illuminate\Database\Eloquent\Relations\HasMany{
        return $this->hasMany(Message::class)->orderBy('created_at');
    }
}
