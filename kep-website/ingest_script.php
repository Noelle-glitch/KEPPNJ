<?php

// Ingest Knowledge Base Documents
// Usage: php ingest_script.php

require __DIR__ . '/vendor/autoload.php';

$basePath = 'C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website';
chdir($basePath);

// Bootstrap Laravel
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Now app() helper works
use App\Models\KnowledgeDocument;
use App\Models\KnowledgeChunk;
use App\Models\KnowledgeEmbedding;
use App\Services\DocumentIngestionService;

echo "====================================================\n";
echo "  Knowledge Base Document Ingestion Script\n";
echo "====================================================\n\n";

// Get the 3 documents to ingest
$docIds = [3, 4, 5];
$documents = KnowledgeDocument::whereIn('id', $docIds)->get();

if ($documents->count() !== 3) {
    echo "ERROR: Expected 3 documents, found {$documents->count()}.\n";
    exit(1);
}

$service = app(DocumentIngestionService::class);
$success = 0;
$failed = 0;

foreach ($documents as $doc) {
    echo "----------------------------------------------------\n";
    echo "Document ID: {$doc->id}\n";
    echo "Title: {$doc->title}\n";
    echo "File: {$doc->original_filename}\n";
    echo "Path: {$doc->file_path}\n";
    echo "Current Status: {$doc->ingestion_status}\n";
    echo "----------------------------------------------------\n";

    // Check if file exists
    $filePath = storage_path('app/private/' . $doc->file_path);
    if (!file_exists($filePath)) {
        echo "ERROR: File not found at {$filePath}\n";
        $failed++;
        continue;
    }

    echo "File exists: YES (size: " . filesize($filePath) . " bytes)\n\n";

    try {
        echo "Starting ingestion...\n";
        $chunks = $service->ingest($doc);
        echo "SUCCESS: Generated {$chunks} chunks\n";
        
        // Refresh to get updated status
        $doc = $doc->fresh();
        echo "Updated Status: {$doc->ingestion_status}\n";
        
        // Show chunks
        $chunksList = $doc->chunks;
        echo "Chunks created: {$chunksList->count()}\n";
        foreach ($chunksList as $chunk) {
            echo "  Chunk {$chunk->chunk_index}: " . mb_substr($chunk->content, 0, 80) . "...\n";
        }
        
        // Check embeddings
        $embeddings = KnowledgeEmbedding::whereIn('knowledge_chunk_id', $chunksList->pluck('id'))->count();
        echo "Embeddings created: {$embeddings}\n";
        
        // Verify embedding dimensions
        $allValid = true;
        foreach ($chunksList as $chunk) {
            $emb = KnowledgeEmbedding::where('knowledge_chunk_id', $chunk->id)->first();
            if ($emb && is_array($emb->embedding) && count($emb->embedding) === 1024) {
                // valid
            } else {
                $allValid = false;
                echo "  WARNING: Chunk {$chunk->id} has invalid embedding dimensions\n";
            }
        }
        echo "Embedding dimensions verified: " . ($allValid ? "ALL 1024-dim" : "SOME INVALID") . "\n";
        
        $success++;
    } catch (Throwable $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
        $failed++;
    }

    echo "\n";
}

echo "====================================================\n";
echo "  FINAL SUMMARY\n";
echo "====================================================\n";
echo "Successful: {$success}\n";
echo "Failed: {$failed}\n\n";

// Final database state
$totalDocs = KnowledgeDocument::whereIn('id', $docIds)->count();
$totalChunks = KnowledgeChunk::whereIn('knowledge_document_id', $docIds)->count();
$totalEmbeddings = KnowledgeEmbedding::whereHas('chunk', function($q) use ($docIds) {
    $q->whereIn('knowledge_document_id', $docIds);
})->count();

echo "Documents in scope: {$totalDocs}\n";
echo "Total chunks: {$totalChunks}\n";
echo "Total embeddings: {$totalEmbeddings}\n\n";

// Status of each document
foreach (KnowledgeDocument::whereIn('id', $docIds)->get() as $d) {
    echo "Doc {$d->id}: " . $d->title . " | " . $d->ingestion_status . " | " . $d->chunks->count() . " chunks\n";
}

echo "\n====================================================\n";
echo "  Ingestion Complete\n";
echo "====================================================\n";

exit($failed > 0 ? 1 : 0);