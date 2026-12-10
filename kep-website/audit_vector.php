<?php
require __DIR__ . '/vendor/autoload.php';

$basePath = 'C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website';
chdir($basePath);

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$embeddingService = app(\App\Services\EmbeddingService::class);
$vectorStore = app(\App\Services\VectorStore::class);
$pdo = new PDO("sqlite:C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website\\database\\database.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== 3. VECTOR SEARCH AUDIT ===\n\n";

// Test queries derived from actual document content
$testQueries = [
    // Doc 3 questions
    "Apa latar belakang penelitian?" => ["doc" => 3, "expected" => "relevant"],
    "Manfaat penelitian untuk apa?" => ["doc" => 3, "expected" => "relevant"],
    "Siapa yang menjalankan penelitian?" => ["doc" => 3, "expected" => "relevant"],
    
    // Doc 4 questions
    "Apa hak calon partisipan?" => ["doc" => 4, "expected" => "relevant"],
    "Kewajiban apa yang harus ditaati calon partisipan?" => ["doc" => 4, "expected" => "relevant"],
    
    // Doc 5 questions
    "Apa yang disebutkan dalam informed consent?" => ["doc" => 5, "expected" => "relevant"],
    "Bolehkah partisipan menarik diri kapan saja?" => ["doc" => 5, "expected" => "relevant"],
    
    // Unsupported question
    "Berapa harga obat per bulan?" => ["doc" => "unsupported", "expected" => "no_chunks"],
];

$passed = 0;
$failed = 0;

foreach ($testQueries as $question => $meta) {
    echo "Q: \"{$question}\" -> ";
    
    // Generate embedding
    $emb = $embeddingService->generate($question);
    
    // Search similar
    $results = $vectorStore->searchSimilar($emb, 5, 0.5);
    
    $resultCount = count($results);
    
    if (empty($results)) {
        echo "No chunks retrieved";
        if ($meta['expected'] === "no_chunks") {
            echo " ✅ (unsupported question)";
            $passed++;
        } else {
            echo " ❌ (expected relevant chunks from doc {$meta['doc']})";
            $failed++;
        }
        echo "\n";
        continue;
    }
    
    // Analyze results
    $chunkIds = array_keys($results);
    
    // Look up which docs these chunks belong to
    $placeholders = implode(',', array_map(function($id) use ($pdo) {
        return "$id";
    }, $chunkIds));
    
    $stmt = $pdo->query("SELECT knowledge_document_id FROM knowledge_chunks WHERE id IN ($placeholders)");
    $docsFound = [];
    while ($row = $stmt->fetch()) {
        $docsFound[] = $row['knowledge_document_id'];
    }
    $uniqueDocs = array_unique($docsFound);
    $foundExpected = in_array($meta['doc'], $uniqueDocs);
    
    $status = $foundExpected ? "✅" : "❌";
    if ($foundExpected) $passed++; else $failed++;
    
    echo "{$resultCount} chunks from docs: " . implode(', ', $uniqueDocs) . " (expected doc {$meta['doc']}: $status)";
    
    // Show distances if available
    $distances = [];
    foreach ($results as $cid => $result) {
        $distances[$cid] = $result['distance'] ?? 'N/A';
    }
    if (!empty($distances)) {
        $distStr = array_map(function($d) { return number_format($d, 4); }, $distances);
        echo "  Distances: " . implode(', ', $distStr);
    }
    echo "\n";
    
    // Show which doc the first chunk belongs to
    if (count($chunkIds) > 0) {
        $firstDocStmt = $pdo->query("SELECT knowledge_document_id FROM knowledge_chunks WHERE id = {$chunkIds[0]}");
        $firstDoc = $firstDocStmt->fetchColumn();
        echo "  First chunk from Doc $firstDoc\n";
    }
    echo "\n";
}

echo "\n=== VECTOR SEARCH RESULTS ===\n";
echo "Passed: $passed\n";
echo "Failed: $failed\n";
echo "Total: " . (($passed + $failed)) . "\n";

echo "\n=== SECTION 3 COMPLETE: VECTOR SEARCH AUDIT ===\n";