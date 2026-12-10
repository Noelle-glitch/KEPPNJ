<?php
// Simple script to check database state
$pdo = new PDO('sqlite:C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website\database\database.sqlite');
$stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'");
while ($row = $stmt->fetch()) {
    echo "Table: " . $row['name'] . "\n";
}
$stmt = $pdo->query("SELECT COUNT(*) FROM knowledge_documents");
echo "KnowledgeDocuments: " . $stmt->fetchColumn() . "\n";
$stmt = $pdo->query("SELECT COUNT(*) FROM knowledge_chunks");
echo "KnowledgeChunks: " . $stmt->fetchColumn() . "\n";
$stmt = $pdo->query("SELECT COUNT(*) FROM knowledge_embeddings");
echo "KnowledgeEmbeddings: " . $stmt->fetchColumn() . "\n";
$stmt = $pdo->query("SELECT * FROM knowledge_documents");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Doc: ID=" . $row['id'] . " Title=" . $row['title'] . " Filename=" . $row['original_filename'] . " Status=" . $row['status'] . "\n";
}