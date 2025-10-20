<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KnowledgeChunk extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected $fillable = [
        'knowledge_id',
        'text',
        'token_count',
        'vector',
        'chunk_index',
        'status_pinecone',
        'pinecone_updated',
        'pinecone_error',
        'meta',
    ];

    protected $casts = [
        'vector' => 'array',
        'token_count' => 'array',
        'meta' => 'array',
    ];

    public function knowledge(): BelongsTo{
        return $this->belongsTo(Knowledge::class);
    }
}
