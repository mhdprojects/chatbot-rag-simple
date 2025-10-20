<?php

namespace App\Models;

use App\Enums\SenderTypeEnum;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected $fillable = [
        'conversation_id',
        'sender',
        'text',
        'source_document_chunks',
        'prompt_tokens',
        'completion_tokens',
        'total_tokens',
        'parent_id',
    ];

    protected $hidden = [
        'deleted_at',
        'source_document_chunks',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'sender' => SenderTypeEnum::class,
        'source_document_chunks' => 'array', // Asumsi ini adalah array ID chunk Pinecone yang dirujuk
    ];

    public function conversation(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(Conversation::class);
    }
}
