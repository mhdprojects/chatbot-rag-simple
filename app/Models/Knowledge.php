<?php

namespace App\Models;

use App\Enums\ChunkMethodEnum;
use App\Enums\KnowledgeStatusEnum;
use App\Enums\KnowledgeTypeEnum;
use App\Helper\DefaultTeam;
use App\Helper\TeamScope;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Knowledge extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected static function booted(): void{
//        static::addGlobalScope(new TeamScope());

        static::creating(function (Knowledge $model) {
            $model->team_id = DefaultTeam::check();
        });
    }

    protected $fillable = [
        'team_id',
        'user_id',
        'chatbot_id',
        'title',
        'type',
        'media_id',
        'content',
        'status',
        'total_chunks',
        'error_message',
        'chunk_method',
    ];

    protected $casts = [
        'type' => KnowledgeTypeEnum::class,
        'status' => KnowledgeStatusEnum::class,
        'chunk_method' => ChunkMethodEnum::class,
    ];

    public function chatbot(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(Chatbot::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function media(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(Media::class);
    }

    public function chunks(): \Illuminate\Database\Eloquent\Relations\HasMany{
        return $this->hasMany(KnowledgeChunk::class);
    }
}
