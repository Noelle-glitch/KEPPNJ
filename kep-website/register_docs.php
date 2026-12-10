<?php
$pdo = new PDO('sqlite:C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website\database\database.sqlite');
$pdo->beginTransaction();

// Document 1: Lampiran 1. RINGKASAN PROTOKOL PENELITIAN.docx
$stmt = $pdo->prepare("INSERT INTO knowledge_documents (title, description, document_type, original_filename, file_path, source_url, version, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute(['RINGKASAN PROTOKOL PENELITAN', 'Ringkasan protokol penelitian KEP PNJ', 'research_protocol', 'Lampiran 1. RINGKASAN PROTOKOL PENELITIAN.docx', 'knowledge-base/Lampiran 1. RINGKASAN PROTOKOL PENELITIAN.docx', null, '1.0', 'verified']);
echo "Inserted doc 1: " . $pdo->lastInsertId() . "\n";

// Document 2: LEMBAR PENJELASAN KEPADA CALON PARTISIPAN.docx
$stmt = $pdo->prepare("INSERT INTO knowledge_documents (title, description, document_type, original_filename, file_path, source_url, version, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute(['LEMBAR PENJELASAN KEPADA CALON PARTISIPAN', 'Lembar penjelasan untuk calon participant KEP PNJ', 'participant_info', 'LEMBAR PENJELASAN KEPADA CALON PARTISIPAN.docx', 'knowledge-base/LEMBAR PENJELASAN KEPADA CALON PARTISIPAN.docx', null, '1.0', 'verified']);
echo "Inserted doc 2: " . $pdo->lastInsertId() . "\n";

// Document 3: LEMBAR PERSETUJUAN PARTISIPAN.docx
$stmt = $pdo->prepare("INSERT INTO knowledge_documents (title, description, document_type, original_filename, file_path, source_url, version, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute(['LEMBAR PERSETUJUAN PARTISIPAN', 'Lembar persetujuan partisipan KEP PNJ', 'consent_form', 'LEMBAR PERSETUJUAN PARTISIPAN.docx', 'knowledge-base/LEMBAR PERSETUJUAN PARTISIPAN.docx', null, '1.0', 'verified']);
echo "Inserted doc 3: " . $pdo->lastInsertId() . "\n";

$pdo->commit();
echo "SUCCESS: All 3 documents registered\n";