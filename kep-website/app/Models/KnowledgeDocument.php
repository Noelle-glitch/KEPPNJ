<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KnowledgeDocument extends Model
{
    protected $fillable = [
        'title',
        'description',
        'document_type',
        'original_filename',
        'file_path',
        'source_url',
        'version',
        'status',
        'ingestion_status',
        'ingestion_error',
    ];

    public function chunks(): HasMany
    {
        return $this->hasMany(
            KnowledgeChunk::class,
            'knowledge_document_id',
            'id'
        );
    }

    public function getEmbeddingStatusAttribute(): string
    {
        $chunks = $this->chunks()->exists();

        if (!$chunks) {
            return 'none';
        }

        $embeddingsCount = \App\Models\KnowledgeEmbedding::whereIn('knowledge_chunk_id', $this->chunks->pluck('id'))->count();

        if ($embeddingsCount === 0) {
            return 'no_embeddings';
        }

        $totalChunks = $this->chunks->count();

        if ($embeddingsCount === $totalChunks) {
            return 'completed';
        }

        return 'partial';
    }

    public function getEmbeddingStatusDescriptionAttribute(): ?string
    {
        return match ($this->embedding_status) {
            'none' => 'Belum ada chunk',
            'no_embeddings' => 'Chunk tanpa embedding',
            'partial' => 'Sebagian chunk memiliki embedding',
            'completed' => 'Semua chunk sudah di-embed',
            default => null,
        };
    }
}
