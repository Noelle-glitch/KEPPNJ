<?php
$pdo = new PDO('sqlite:C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website\database\database.sqlite');
$stmt = $pdo->query("SELECT * FROM knowledge_chunks WHERE knowledge_document_id = 2");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Chunk ID: " . $row['id'] . " | Chunk Index: " . $row['chunk_index'] . " | Content: " . substr($row['content'], 0, 100) . "...\n";
    echo "Section Title: " . ($row['section_title'] ?? 'null') . "\n";
}
$stmt = $pdo->query("SELECT * FROM knowledge_embeddings WHERE knowledge_chunk_id IN (SELECT id FROM knowledge_chunks WHERE knowledge_document_id = 2)");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $emb = json_decode($row['embedding'], true);
    echo "Embedding ID: " . $row['id'] . " | Chunk ID: " . $row['knowledge_chunk_id'] . " | Dims: " . count($emb) . "\n";
}