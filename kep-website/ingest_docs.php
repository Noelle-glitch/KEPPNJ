<?php
// Run document ingestion for all 3 documents
require 'vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$result = $kernel->call(function() {
    // Document 3: RINGKASAN PROTOKOL PENELITAN
    echo "=== Processing Document 3: RINGKASAN PROTOKOL PENELITAN ===\n";
    $doc3 = App\Models\KnowledgeDocument::find(3);
    $service3 = App::make(App\Services\DocumentIngestionService::class);
    $chunks3 = $service3->ingest($doc3);
    echo "Generated {$chunks3} chunks for Document 3\n";
    
    // Document 4: LEMBAR PENJELASAN KEPADA CALON PARTISIPAN
    echo "\n=== Processing Document 4: LEMBAR PENJELASAN KEPADA CALON PARTISIPAN ===\n";
    $doc4 = App\Models\KnowledgeDocument::find(4);
    $service4 = App::make(App\Services\DocumentIngestionService::class);
    $chunks4 = $service4->ingest($doc4);
    echo "Generated {$chunks4} chunks for Document 4\n";
    
    // Document 5: LEMBAR PERSETUJUAN PARTISIPAN
    echo "\n=== Processing Document 5: LEMBAR PERSETUJUAN PARTISIPAN ===\n";
    $doc5 = App\Models\KnowledgeDocument::find(5);
    $service5 = App::make(App\Services\DocumentIngestionService::class);
    $chunks5 = $service5->ingest($doc5);
    echo "Generated {$chunks5} chunks for Document 5\n";
    
    echo "\n=== ALL DOCUMENTS PROCESSED ===\n";
    
    // Verify final state
    $totalDocs = App\Models\KnowledgeDocument::count();
    $totalChunks = App\Models\KnowledgeChunk::count();
    $totalEmbeddings = App\Models\KnowledgeEmbedding::count();
    
    echo "Total Documents: {$totalDocs}\n";
    echo "Total Chunks: {$totalChunks}\n";
    echo "Total Embeddings: {$totalEmbeddings}\n";
    
    // Show document status
    $docs = App\Models\KnowledgeDocument::all();
    foreach ($docs as $doc) {
        $chunkCount = $doc->chunks->count();
        echo "Doc {$doc->id}: {$doc->title} - Status: {$doc->ingestion_status} - Chunks: {$chunkCount}\n";
    }
    
    return true;
});

echo "Exit code: {$result}\n";