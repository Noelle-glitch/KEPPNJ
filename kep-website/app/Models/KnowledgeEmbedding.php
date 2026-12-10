<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KnowledgeEmbedding extends Model
{
    protected $fillable = [
        'knowledge_chunk_id',
        'embedding',
    ];

    protected function casts(): array
    {
        return [
            'embedding' => 'array',
        ];
    }

    public function chunk(): BelongsTo
    {
        return $this->belongsTo(
            KnowledgeChunk::class,
            'knowledge_chunk_id'
        );
    }
}