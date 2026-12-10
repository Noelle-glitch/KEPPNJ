<?php

namespace App\Services;

use App\Models\KnowledgeChunk;

class ContextBuilder
{
    public function __construct(
        protected EmbeddingService $embeddingService,
        protected VectorStore $vectorStore
    ) {
    }

    public function build(string $question): string
    {
        $embedding = $this->embeddingService->generate($question);

        // Terapkan threshold similariti 0.5 ke retrieval
        $results = $this->vectorStore->searchSimilar(
            $embedding,
            5,
            0.5
        );

        if (empty($results)) {
            return '';
        }

        $chunkIds = array_column($results, 'chunk_id');

        $chunks = KnowledgeChunk::query()
            ->with('document:id,title')
            ->whereIn('id', $chunkIds)
            ->whereHas('document', function ($query) {
                $query->where('status', 'verified');
            })
            ->get([
                'id',
                'knowledge_document_id',
                'content',
                'section_title',
            ]);

        $context = '';

        foreach ($results as $result) {
            $chunk = $chunks->firstWhere('id', $result['chunk_id']);

            if (!$chunk) {
                continue;
            }

            $documentTitle = $chunk->document?->title ?? 'Dokumen KEP PNJ';

            // Tambahkan metadata sumber untuk tracing
            $sourceInfo = "Dokumen: {$documentTitle}";
            if (!empty($chunk->section_title)) {
                $sourceInfo .= " (Bagian: {$chunk->section_title})";
            }

            $context .= $sourceInfo . "\n";
            $context .= "Isi: {$chunk->content}\n\n";
        }

        return trim($context);
    }
}