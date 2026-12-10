<?php

namespace App\Services;

use App\Models\KnowledgeDocument;
use App\Models\KnowledgeEmbedding;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class DocumentIngestionService
{
    public function __construct(
        protected DocumentReader $documentReader,
        protected TextChunker $textChunker,
        protected EmbeddingService $embeddingService
    ) {}

    public function ingest(KnowledgeDocument $document): int
    {
        $document->update([
            'ingestion_status' => 'processing',
        ]);

        try {
            if (!$document->file_path) {
                throw new RuntimeException(
                    'Document does not have a file path.'
                );
            }

            $path = storage_path(
                'app/private/' . $document->file_path
            );

            $text = $this->documentReader->readDocx($path);

            if (trim($text) === '') {
                throw new RuntimeException(
                    'No readable text found in the document.'
                );
            }

            $chunks = $this->textChunker->split($text);

            if (empty($chunks)) {
                throw new RuntimeException(
                    'Document produced no chunks.'
                );
            }

            // Generate embeddings before opening a transaction.
            $preparedChunks = [];

            foreach ($chunks as $index => $content) {
                $preparedChunks[] = [
                    'chunk_index' => $index,
                    'content' => $content,
                    'embedding' => $this->embeddingService->generate($content),
                ];
            }

            // Replace old chunks and embeddings atomically.
            DB::transaction(function () use (
                $document,
                $preparedChunks
            ) {
                $document->chunks()->delete();

                foreach ($preparedChunks as $prepared) {
                    $chunk = $document->chunks()->create([
                        'chunk_index' => $prepared['chunk_index'],
                        'content' => $prepared['content'],
                    ]);

                    KnowledgeEmbedding::create([
                        'knowledge_chunk_id' => $chunk->id,
                        'embedding' => $prepared['embedding'],
                    ]);
                }
            });

            $document->update([
                'ingestion_status' => 'completed',
            ]);

            return count($preparedChunks);

        } catch (Throwable $exception) {
            $document->update([
                'ingestion_status' => 'failed',
                'ingestion_error' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }
}
