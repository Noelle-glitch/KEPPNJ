<?php
require __DIR__ . '/vendor/autoload.php';

$basePath = 'C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website';
chdir($basePath);

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== EMBEDDING FORMAT VERIFICATION ===\n\n";

$pdo = new PDO("sqlite:C:\\Users\\Lenovo\\OneDrive\\Dokumen\\POLITEKNOLOGI-PNJ\\Keppnj\\kep-website\\database\\database.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check embedding storage format and "dimension"
// The embeddings are stored as JSON/text. BGE-M3 produces 1024-dim vectors.
// Let's check the actual stored data
$stmt = $pdo->query("SELECT id, embedding FROM knowledge_embeddings LIMIT 5");
$rows = $stmt->fetchAll();

foreach ($rows as $i => $row) {
    $id = $row['id'];
    $emb = $row['embedding'];
    
    // Check if it's JSON
    $isJson = false;
    $decoded = null;
    try {
        $decoded = json_decode($emb, true);
        $isJson = true;
    } catch (Exception $e) {
        // Not JSON
    }
    
    if ($isJson && $decoded !== null) {
        $dim = count($decoded);
        echo "Embedding ID $id: JSON array, length = $dim dimensions\n";
        if ($dim === 1024) {
            echo "  ✅ BGE-M3 1024-dim confirmed\n";
        } else {
            echo "  ⚠️ Unexpected dimension: $dim\n";
        }
        
        // Show first 5 values
        echo "  First 5 values: " . implode(', ', array_slice($decoded, 0, 5)) . "\n";
    } else {
        // Maybe it's a binary blob or different format
        $embLength = strlen($emb);
        echo "Embedding ID $id: non-JSON format, length=$embLength bytes\n";
        // Try to see if first chars look like numbers
        $firstChars = substr($emb, 0, 50);
        echo "  First 50 chars: $firstChars\n";
    }
}

// Total count
$stmt2 = $pdo->query("SELECT COUNT(*) as total FROM knowledge_embeddings");
$total = $stmt2->fetch()['total'];
echo "\nTotal embeddings in DB: $total\n";

// Total chunks
$stmt3 = $pdo->query("SELECT COUNT(*) as total FROM knowledge_chunks");
$chunks = $stmt3->fetch()['total'];
echo "Total chunks in DB: $chunks\n";

// Ratio
echo "Embedding coverage: $total / $chunks chunks = " . round($total/$chunks*100) . "%\n";

echo "\n=== EMBEDDING FORMAT VERIFICATION COMPLETE ===\n";