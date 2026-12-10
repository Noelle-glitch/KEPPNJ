<?php
require __DIR__ . '/vendor/autoload.php';

$basePath = 'C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website';
chdir($basePath);

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\EmbeddingService;
use App\Services\VectorStore;
use App\Services\ContextBuilder;

echo "====================================================\n";
echo "  RAG Pipeline Test\n";
echo "====================================================\n\n";

// Test 1: EmbeddingService
echo "--- Test 1: EmbeddingService ---\n";
$embeddingService = app(EmbeddingService::class);
try {
    $emb = $embeddingService->generate("Apa itu protokol penelitian?");
    echo "Embedding generated: " . count($emb) . " dimensions\n";
    echo "First 5 values: " . implode(", ", array_slice($emb, 0, 5)) . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

// Test 2: VectorStore search
echo "\n--- Test 2: VectorStore searchSimilar ---\n";
$vectorStore = app(VectorStore::class);
try {
    $results = $vectorStore->searchSimilar($emb, 5);
    echo "Search results: " . count($results) . " matches\n";
    foreach ($results as $i => $result) {
        $dist = number_format($result['distance'], 4);
        echo "  " . ($i+1) . ". Chunk ID: {$result['chunk_id']}, Distance: " . $dist . "\n";
    }
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

// Test 3: ContextBuilder
echo "\n--- Test 3: ContextBuilder ---\n";
$contextBuilder = app(ContextBuilder::class);
try {
    $context = $contextBuilder->build("Apa itu protokol penelitian?");
    echo "Context built (" . strlen($context) . " chars):\n";
    echo $context . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

// Test 4: Test with participant info question
echo "\n--- Test 4: ContextBuilder (Participant Info) ---\n";
try {
    $context = $contextBuilder->build("Apa hak calon partisipan penelitian?");
    echo "Context built (" . strlen($context) . " chars):\n";
    echo $context . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

// Test 5: Test with consent form question
echo "\n--- Test 5: ContextBuilder (Consent Form) ---\n";
try {
    $context = $contextBuilder->build("Bagaimana formulir persetujuan partisipan?");
    echo "Context built (" . strlen($context) . " chars):\n";
    echo $context . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\n====================================================\n";
echo "  RAG Pipeline Test Complete\n";
echo "====================================================\n";