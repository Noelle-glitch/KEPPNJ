<?php

namespace App\Services;

use App\Models\KnowledgeEmbedding;


class VectorStore
{
    public function initialize(): void
    {
        // Tidak perlu membuat virtual table lagi.
        // Embedding disimpan di knowledge_embeddings.
    }

    public function storeEmbedding(int $chunkId, array $embedding): void
    {
        if (count($embedding) !== 1024) {
            throw new \InvalidArgumentException(
                'Embedding must contain exactly 1024 dimensions.'
            );
        }

        KnowledgeEmbedding::updateOrCreate(
            ['knowledge_chunk_id' => $chunkId],
            ['embedding' => $embedding]
        );
    }

    public function searchSimilar(array $embedding, int $limit = 5, float $threshold = 0.5): array
    {
        if (count($embedding) !== 1024) {
            throw new \InvalidArgumentException(
                'Embedding must contain exactly 1024 dimensions.'
            );
        }

        $matches = [];

        $queryMagnitude = $this->magnitude($embedding);

        if ($queryMagnitude == 0.0) {
            return [];
        }

        // Ambil embedding hanya dari dokumen yang sudah diverifikasi.
        $storedEmbeddings = KnowledgeEmbedding::query()
            ->whereHas('chunk.document', function ($query) {
                $query->where('status', 'verified');
            })
            ->get(['knowledge_chunk_id', 'embedding']);

        foreach ($storedEmbeddings as $stored) {
            $storedVector = $stored->embedding;

            if (!is_array($storedVector) || count($storedVector) !== 1024) {
                continue;
            }

            $storedMagnitude = $this->magnitude($storedVector);

            if ($storedMagnitude == 0.0) {
                continue;
            }

            $similarity = $this->dotProduct(
                $embedding,
                $storedVector
            ) / ($queryMagnitude * $storedMagnitude);

            $distance = 1 - $similarity;

            // Terapkan threshold similariti — abaikan jika terl jauh
            if ($distance > $threshold) {
                continue;
            }

            $matches[] = [
                'chunk_id' => $stored->knowledge_chunk_id,
                'distance' => $distance,
            ];
        }

        usort(
            $matches,
            fn($a, $b) => $a['distance'] <=> $b['distance']
        );

        return array_slice($matches, 0, max(0, $limit));
    }

    private function dotProduct(array $a, array $b): float
    {
        $sum = 0.0;

        foreach ($a as $index => $value) {
            $sum += $value * $b[$index];
        }

        return $sum;
    }

    private function magnitude(array $vector): float
    {
        $sum = 0.0;

        foreach ($vector as $value) {
            $sum += $value * $value;
        }

        return sqrt($sum);
    }
}
