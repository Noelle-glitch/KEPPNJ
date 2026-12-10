<?php
require __DIR__ . '/vendor/autoload.php';

$basePath = 'C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website';
chdir($basePath);

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\EmbeddingService;
use App\Services\VectorStore;
use App\Services\ContextBuilder;

echo "=== PHASE 5 — RAG Pipeline Integration Test ===\n\n";

// Test 1: Embedding generation
echo "--- Test 1: Question → Embedding ---\n";
$embeddingService = app(EmbeddingService::class);
try {
    $emb = $embeddingService->generate("Apa itu protokol etik penelitian?");
    echo "Embedding generated: " . count($emb) . " dimensions ✅\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 2: VectorStore search with threshold
echo "\n--- Test 2: VectorStore searchSimilar with threshold ---\n";
$vectorStore = app(VectorStore::class);
try {
    $emb = $embeddingService->generate("Apa itu protokol etik penelitian?");
    $results = $vectorStore->searchSimilar($emb, 5, 0.5);
    echo "Search results (threshold=0.5): " . count($results) . " matches\n";
    foreach ($results as $i => $result) {
        echo "  " . ($i+1) . ". Chunk ID: {$result['chunk_id']}, Distance: " . number_format($result['distance'], 4) . "\n";
    }
    
    // Test with higher threshold (stricter)
    echo "\n--- With threshold=0.3 (stricter) ---\n";
    $resultsStrict = $vectorStore->searchSimilar($emb, 5, 0.3);
    echo "Search results (threshold=0.3): " . count($resultsStrict) . " matches\n";
    foreach ($resultsStrict as $i => $result) {
        echo "  " . ($i+1) . ". Chunk ID: {$result['chunk_id']}, Distance: " . number_format($result['distance'], 4) . "\n";
    }
    
    // Test with lower threshold (more lenient)
    echo "\n--- With threshold=0.7 (lenient) ---\n";
    $resultsLenient = $vectorStore->searchSimilar($emb, 5, 0.7);
    echo "Search results (threshold=0.7): " . count($resultsLenient) . " matches\n";
    foreach ($resultsLenient as $i => $result) {
        echo "  " . ($i+1) . ". Chunk ID: {$result['chunk_id']}, Distance: " . number_format($result['distance'], 4) . "\n";
    }
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

// Test 3: ContextBuilder with threshold-aware retrieval
echo "\n--- Test 3: ContextBuilder.build() ---\n";
$contextBuilder = app(ContextBuilder::class);
try {
    $context = $contextBuilder->build("Apa itu protokol etik penelitian?");
    echo "Context length: " . strlen($context) . " chars\n";
    if ($context !== '') {
        echo "Context preview:\n";
        echo $context . "\n";
    } else {
        echo "No relevant context found (empty string) ✅\n";
    }
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

// Test 4: ContextBuilder with unrelated question (should return empty)
echo "\n--- Test 4: Unrelated question ---\n";
try {
    $context = $contextBuilder->build("Harga lembar aneka di pasar tradisional?");
    echo "Context length: " . strlen($context) . " chars\n";
    if ($context === '') {
        echo "No relevant context (correct behavior) ✅\n";
    } else {
        echo "Context: " . substr($context, 0, 100) . "...\n";
    }
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\n=== PHASE 5 TEST COMPLETE ===\n";