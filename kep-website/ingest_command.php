#!/usr/bin/env php
<?php

// Bootstrap Laravel
chdir('C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website');

$app = require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$signature = artisan::call(function() {
    // Make the DocumentIngestionService with proper dependencies
    $service = app(App\Services\DocumentIngestionService::class);
    
    // Get verified documents (IDs 3, 4, 5)
    $docs = App\Models\KnowledgeDocument::whereIn('id', [3, 4, 5])->get();
    
    foreach ($docs as $doc) {
        echo "=== Processing: " . $doc->title . " (ID: " . $doc->id . ") ===\n";
        echo "Status: " . $doc->ingestion_status . "\n";
        
        try {
            $chunks = $service->ingest($doc);
            echo "Result: {$chunks} chunks generated\n";
            echo "New status: " . $doc->fresh()->ingestion_status . "\n";
        } catch (Exception $e) {
            echo "ERROR: " . $e->getMessage() . "\n";
            $doc->ingestion_status = 'failed';
            $doc->save();
        }
        echo "\n";
    }
    
    // Final verification
    $totalDocs = App\Models\KnowledgeDocument::whereIn('id', [3, 4, 5])->count();
    $totalChunks = App\Models\KnowledgeChunk::whereIn('knowledge_document_id', [3, 4, 5])->count();
    $totalEmbeddings = App\Models\KnowledgeEmbedding::whereHas('chunk', function($q) {
        $q->whereIn('knowledge_document_id', [3, 4, 5]);
    })->count();
    
    echo "\n=== FINAL VERIFICATION ===\n";
    echo "Documents processed: {$totalDocs}\n";
    echo "Chunks created: {$totalChunks}\n";
    echo "Embeddings stored: {$totalEmbeddings}\n";
    
    return 0;
});

echo "Command completed with signature: {$signature}\n";