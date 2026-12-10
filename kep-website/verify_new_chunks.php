<?php
$pdo = new PDO('sqlite:C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website\database\database.sqlite');
$stmt = $pdo->query("SELECT * FROM knowledge_chunks WHERE knowledge_document_id IN (3, 4, 5)");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Chunk ID: " . $row['id'] . " | Doc ID: " . $row['knowledge_document_id'] . " | Chunk Index: " . $row['chunk_index'] . " | Content: " . substr($row['content'], 0, 100) . "...\n";
}
$stmt = $pdo->query("SELECT ke.id, ke.knowledge_chunk_id, json_array_length(ke.embedding) as dims FROM knowledge_embeddings ke JOIN knowledge_chunks kc ON ke.knowledge_chunk_id = kc.id WHERE kc.knowledge_document_id IN (3, 4, 5)");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Embedding ID: " . $row['id'] . " | Chunk ID: " . $row['knowledge_chunk_id'] . " | Dims: " . $row['dims'] . "\n";
}