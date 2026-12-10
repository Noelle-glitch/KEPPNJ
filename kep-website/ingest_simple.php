<?php
// Simple Laravel bootstrap for running ingestion
chdir('C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website');

$app = require 'vendor/autoload.php';
$app = new class {
    public function make($abstract, $parameters = []) {
        // Simple container
        static $container = [];
        if (!isset($container[$abstract])) {
            // Bootstrap Laravel
            $realApp = require 'bootstrap/app.php';
            $kernel = $realApp->make(Illuminate\Contracts\Console\Kernel::class);
            $container[$abstract] = $kernel->make($abstract);
        }
        return $container[$abstract];
    }
};

// Make the DocumentIngestionService
$service = $app->make(App\Services\DocumentIngestionService::class);

// Get all verified documents
$docs = App\Models\KnowledgeDocument::whereIn('id', [3, 4, 5])->get();

foreach ($docs as $doc) {
    echo "=== Processing Document: " . $doc->title . " (ID: " . $doc->id . ") ===\n";
    echo "Current status: " . $doc->ingestion_status . "\n";
    
    try {
        $chunks = $service->ingest($doc);
        echo "SUCCESS: Generated {$chunks} chunks\n";
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

echo "=== INGESTION COMPLETE ===\n";

// Verify state
$totalDocs = App\Models\KnowledgeDocument::whereIn('id', [3, 4, 5])->count();
$totalChunks = App\Models\KnowledgeChunk::whereIn('knowledge_document_id', [3, 4, 5])->count();
$totalEmbeddings = App\Models\KnowledgeEmbedding::whereHas('chunk', function($q) {
    $q->whereIn('knowledge_document_id', [3, 4, 5]);
})->count();

echo "Total docs processed: {$totalDocs}\n";
echo "Total chunks: {$totalChunks}\n";
echo "Total embeddings: {$totalEmbeddings}\n";