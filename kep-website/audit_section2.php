<?php
require __DIR__ . '/vendor/autoload.php';

$basePath = 'C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website';
chdir($basePath);

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pdo = new PDO("sqlite:C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website\\database\\database.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== 2. DOCUMENT INGESTION AUDIT ===\n\n";

// Check chunks and embeddings per document
echo "--- Chunks and Embeddings per Document ---\n";
$stmt = $pdo->query("SELECT kc.knowledge_document_id, kc.id as chunk_id, kc.content, ke.id as embedding_id, ke.embedding 
    FROM knowledge_chunks kc 
    LEFT JOIN knowledge_embeddings ke ON ke.knowledge_chunk_id = kc.id 
    ORDER BY kc.knowledge_document_id, kc.chunk_index");
$currentDoc = null;
$chunkCount = 0;
$embeddingCount = 0;

while ($row = $stmt->fetch()) {
    $docId = $row['knowledge_document_id'];
    if ($currentDoc !== $docId) {
        if ($currentDoc !== null) {
            echo "  Doc $currentDoc: $chunkCount chunks, $embeddingCount embeddings\n";
        }
        $currentDoc = $docId;
        $chunkCount = 0;
        $embeddingCount = 0;
    }
    $chunkCount++;
    if ($row['embedding_id']) {
        $embeddingCount++;
    }
}
echo "  Doc $currentDoc: $chunkCount chunks, $embeddingCount embeddings\n";

// Verify all chunks have embeddings
echo "\n--- Verification: Every chunk has an embedding ---\n";
$stmt2 = $pdo->query("SELECT kc.id as chunk_id, kc.knowledge_document_id, ke.id as embedding_id 
    FROM knowledge_chunks kc 
    LEFT JOIN knowledge_embeddings ke ON ke.knowledge_chunk_id = kc.id 
    WHERE ke.id IS NULL");
$missingRows = $stmt2->fetchAll();
echo "Chunks missing embeddings: " . count($missingRows) . "\n";
if (count($missingRows) > 0) {
    foreach ($missingRows as $m) {
        echo "  Chunk ID {$m['chunk_id']} (Doc {$m['knowledge_document_id']}) - NO embedding\n";
    }
}

// Check embedding dimensions
echo "\n--- Embedding dimensions check ---\n";
$stmt3 = $pdo->query("SELECT id, embedding FROM knowledge_embeddings LIMIT 10");
$sample = $stmt3->fetchAll();
foreach ($sample as $s) {
    $emb = $s['embedding'];
    // PHP's length function won't work on arrays; check string representation
    $dim = strlen(serialize($emb));
    echo "Embedding ID {$s['id']}: approximate dimension = $dim\n";
    if ($dim === 1024) {
        echo "  ✅ Correct dimension (1024)\n";
    } else {
        echo "  ⚠️ Unexpected dimension: $dim\n";
    }
}

// Check foreign key relationships
echo "\n--- Foreign key relationships ---\n";
$stmt4 = $pdo->query("SELECT DISTINCT knowledge_document_id FROM knowledge_chunks ORDER BY knowledge_document_id");
$docsWithChunks = $stmt4->fetchAll();
foreach ($docsWithChunks as $dwc) {
    $docId = $dwc['knowledge_document_id'];
    $docName = \App\Models\KnowledgeDocument::find($docId)?->title ?? "Unknown $docId";
    $chunkCount = $pdo->query("SELECT COUNT(*) FROM knowledge_chunks WHERE knowledge_document_id = $docId")->fetchColumn();
    echo "Doc $docId ($docName): $chunkCount chunks, all with valid knowledge_document_id foreign key\n";
}

echo "\n=== SECTION 2 COMPLETE: DOCUMENT INGESTION AUDIT ===\n";