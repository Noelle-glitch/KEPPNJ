<?php
require 'vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$result = $kernel->call(function() {
    $docs = \App\Models\KnowledgeDocument::all();
    foreach ($docs as $doc) {
        echo "ID: " . $doc->id . " | Title: " . $doc->title . " | Filename: " . $doc->original_filename . " | Status: " . $doc->status . " | Ingestion: " . $doc->ingestion_status . " | File: " . $doc->file_path . "\n";
        echo "  Chunks: " . $doc->chunks->count() . "\n";
    }
    return true;
});
echo "Done. Exit code: " . $result . "\n";