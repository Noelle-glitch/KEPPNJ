<?php
require __DIR__ . '/vendor/autoload.php';

$basePath = 'C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website';
chdir($basePath);

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== 1. DOCUMENT REGISTRATION AUDIT ===\n\n";

$docs = \App\Models\KnowledgeDocument::all();
echo "Total documents in DB: " . $docs->count() . "\n\n";

foreach ($docs as $d) {
    echo "ID={$d->id} Title='{$d->title}' Type='{$d->document_type}' Filename='{$d->original_filename}' Status='{$d->status}' Ingestion='{$d->ingestion_status}' File='{$d->file_path}'\n";
}

// Check intended docs (3, 4, 5)
echo "\n--- Intended Documents (IDs 3, 4, 5) ---\n";
$pdo = new PDO("sqlite:C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website\\database\\database.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$intendedIds = [3, 4, 5];
foreach ($intendedIds as $id) {
    $stmt = $pdo->query("SELECT * FROM knowledge_documents WHERE id = $id");
    $row = $stmt->fetch();
    if ($row) {
        echo "Doc ID $id: EXISTS - title='{$row[1]}', status='{$row[8]}', ingestion='{$row[9]}', file_path='{$row[5]}'\n";
        
        // Check file exists
        $fpath = $row[5];
        $fullPath = "C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website\\storage\\app\\private\\knowledge-base\\$fpath";
        echo "  File path: $fullPath\n";
        echo "  File exists: " . (file_exists($fullPath) ? "YES" : "NO") . "\n";
        
        // Check DOCX is valid
        if (file_exists($fullPath)) {
            $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
            echo "  Extension: $extension\n";
        }
    } else {
        echo "Doc ID $id: MISSING from DB\n";
    }
}

// Check for duplicates or unexpected records
echo "\n--- All document count check ---\n";
$stmt2 = $pdo->query("SELECT COUNT(*) as total FROM knowledge_documents");
$total = $stmt2->fetch()['total'];
echo "Total records in knowledge_documents: $total\n";

$stmt3 = $pdo->query("SELECT id, COUNT(*) as cnt FROM knowledge_documents GROUP BY id HAVING cnt > 1");
$dupes = $stmt3->fetchAll();
echo "Duplicate IDs: " . count($dupes) . "\n";

// Check chunks per document
echo "\n--- Chunks per document ---\n";
$stmt4 = $pdo->query("SELECT knowledge_document_id, COUNT(*) as chunk_count FROM knowledge_chunks GROUP BY knowledge_document_id");
while ($row = $stmt4->fetch()) {
    echo "Doc ID {$row['knowledge_document_id']}: {$row['chunk_count']} chunks\n";
}

// Check embeddings per document
echo "\n--- Embeddings per document ---\n";
$stmt5 = $pdo->query("SELECT kc.knowledge_document_id, COUNT(ke.id) as embedding_count 
    FROM knowledge_chunks kc 
    LEFT JOIN knowledge_embeddings ke ON ke.knowledge_chunk_id = kc.id 
    GROUP BY kc.knowledge_document_id");
while ($row = $stmt5->fetch()) {
    echo "Doc ID {$row['knowledge_document_id']}: {$row['embedding_count']} embeddings\n";
}

echo "\n=== AUDIT SECTION 1 COMPLETE ===\n";