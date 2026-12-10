<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class EmbeddingService
{
    public function generate(string $text): array
    {
        $response = Http::timeout(120)
            ->post('http://127.0.0.1:11434/api/embeddings', [
                'model' => 'bge-m3:latest',
                'prompt' => $text,
            ]);

        if ($response->failed()) {
            throw new RuntimeException(
                'Ollama embedding request failed: ' . $response->body()
            );
        }

        $embedding = $response->json('embedding');

        if (! is_array($embedding) || count($embedding) !== 1024) {
            throw new RuntimeException(
                'Invalid embedding response. Expected 1024 dimensions.'
            );
        }

        return $embedding;
    }

    public function embedAndStore(string $text, int $chunkId): void
{
    $embedding = $this->generate($text);

    app(VectorStore::class)->storeEmbedding(
        $chunkId,
        $embedding
    );
}
}