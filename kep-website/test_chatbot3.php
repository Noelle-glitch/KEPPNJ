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

echo "=== PHASE 6 — LIVE DOCUMENT KNOWLEDGE TEST ===\n\n";

$embeddingService = app(EmbeddingService::class);

// Helper: get doc title from ID
$pdo = new PDO("sqlite:C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website\database\database.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function getDocTitle($pdo, $docId) {
    $stmt = $pdo->query("SELECT title FROM knowledge_documents WHERE id = $docId");
    return $stmt->fetchColumn() ?? "Unknown";
}

$testQuestions = [
    ["Apa latar belakang penelitian?", "doc3"],
    ["Manfaat penelitian untuk apa?", "doc3"],
    ["Siapa yang menjalankan penelitian?", "doc3"],
    ["Bagaimana cara calon partisipan?", "doc4"],
    ["Apa hak calon partisipan?", "doc4"],
    ["Kewajiban apa yang harus ditaati calon partisipan?", "doc4"],
    ["Apa yang disebutkan dalam informed consent?", "doc5"],
    ["Bolehkah partisipan menarik diri kapan saja?", "doc5"],
    ["Apa saja persyaratan penelitian?", "cross"],
    ["Bagaimana prosedur kaji etik?", "cross"],
    ["Berapa harga obat per bulan?", "unsupported"],
];

$passed = 0;
$failed = 0;
$allResults = [];

foreach ($testQuestions as [$question, $type]) {
    echo "==================================================\n";
    echo "TEST: \"{$question}\" [{$type}]\n";
    
    try {
        // 1. Generate embedding
        $emb = $embeddingService->generate($question);
        
        // 2. Search similar with threshold 0.5
        $vectorStore = app(VectorStore::class);
        $results = $vectorStore->searchSimilar($emb, 5, 0.5);
        
        // 3. Build context (for metadata)
        $contextBuilder = app(ContextBuilder::class);
        $context = $contextBuilder->build($question);
        
        // 4. Analyze retrieval results
        $retrievedCount = count($results);
        $distances = [];
        $chunkIds = [];
        $docIds = [];
        
        foreach ($results as $r) {
            $distances[] = number_format($r['distance'], 4);
            $chunkIds[] = $r['chunk_id'];
            $stmt = $pdo->query("SELECT knowledge_document_id FROM knowledge_chunks WHERE id = " . $r['chunk_id']);
            $did = $stmt->fetchColumn();
            $docIds[] = $did;
        }
        
        $uniqueDocIds = array_unique($docIds);
        
        // Determine pass/fail
        $pass = true;
        $failReason = null;
        $expectedDoc = null;
        
        if ($type === "unsupported") {
            // Expect no relevant chunks
            $pass = ($retrievedCount === 0);
            $expectedDoc = "Tidak ada dalam basis pengetahuan (0 chunks retrieved)";
            $failReason = $pass ? null : "Expected 0 chunks but got $retrievedCount";
        } elseif ($type === "cross") {
            // Expect chunks from multiple docs
            $pass = (count($uniqueDocIds) >= 2);
            $expectedDoc = "Multi-document: " . implode(', ', $uniqueDocIds);
            $failReason = $pass ? null : "Expected >=2 docs but got " . count($uniqueDocIds) . ": " . implode(', ', $uniqueDocIds);
        } else {
            // Expect chunks from specific doc (doc3=3, doc4=4, doc5=5)
            $expectedDocId = match($type) {
                "doc3" => 3,
                "doc4" => 4,
                "doc5" => 5,
                default => null
            };
            $hasExpectedDoc = in_array($expectedDocId, $uniqueDocIds);
            $pass = $hasExpectedDoc;
            $expectedDoc = $hasExpectedDoc
                ? "Doc $type: " . getDocTitle($pdo, $expectedDocId)
                : "Doc $type expected but found: " . implode(', ', $uniqueDocIds);
            $failReason = $pass ? null : "Expected doc $type but found: " . implode(', ', $uniqueDocIds);
        }
        
        $result = [
            'question' => $question,
            'type' => $type,
            'retrieved_chunks' => $retrievedCount,
            'distances' => $distances,
            'chunk_ids' => $chunkIds,
            'doc_ids' => $uniqueDocIds,
            'is_pass' => $pass,
            'expected' => $expectedDoc,
            'fail_reason' => $failReason,
        ];
        
        $allResults[] = $result;
        
        // Display
        echo "  📊 Retrieved: $retrievedCount chunk(s)\n";
        echo "  📏 Distances: " . implode(', ', $distances) . "\n";
        echo "  🏷️  Doc IDs: " . implode(', ', $uniqueDocIds) . "\n";
        echo "  " . ($pass ? "✅ PASS" : "❌ FAIL");
        if (!$pass && $failReason) {
            echo " — $failReason";
        }
        echo "\n";
        echo "  📎 Expected: $expectedDoc\n\n";
        
        if ($pass) $passed++; else $failed++;
        
    } catch (Throwable $e) {
        echo "  ❌ ERROR: " . $e->getMessage() . "\n\n";
        $allResults[] = [
            'question' => $question,
            'type' => $type,
            'error' => $e->getMessage(),
            'is_pass' => false,
        ];
        $failed++;
    }
}

echo "==================================================\n";
echo "PHASE 6 LIVE TEST SUMMARY REPORT\n";
echo "==================================================\n";

echo "Total tests: " . count($allResults) . "\n";
echo "Passed: $passed\n";
echo "Failed: $failed\n\n";

echo "Per-test detail:\n";
foreach ($allResults as $r) {
    $status = isset($r['is_pass']) ? ($r['is_pass'] ? "PASS" : "FAIL") : "ERROR";
    $reason = isset($r['fail_reason']) ? " — " . $r['fail_reason'] : (isset($r['error']) ? " — " . $r['error'] : "");
    echo "{$r['question']} [{$r['type']}]: {$status}{$reason}\n";
}