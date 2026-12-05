<?php

$userRole = $_GET['role'] ?? '';

if (($userRole ?? '') !== 'dosen') {
    http_response_code(403);
    exit('Akses ditolak.');
}

require_once __DIR__ . '/../../includes/lecturer_materials.php';

$materialId = $_GET['id'] ?? '';
if (!preg_match('/\A[a-f0-9]{32}\z/', $materialId)) {
    http_response_code(404);
    exit('Materi tidak ditemukan.');
}

$materials = lecturerMaterialRecords();
$material = null;
foreach ($materials as $record) {
    if (isset($record['id']) && hash_equals($record['id'], $materialId)) {
        $material = $record;
        break;
    }
}

if (!$material || empty($material['stored_name']) || empty($material['file_name'])) {
    http_response_code(404);
    exit('Materi tidak ditemukan.');
}

$storedName = $material['stored_name'];
if (!preg_match('/\A[a-f0-9]{32}\.(pdf|doc|docx|ppt|pptx|xls|xlsx|png|jpg|jpeg)\z/', $storedName)) {
    http_response_code(404);
    exit('Materi tidak ditemukan.');
}

$filePath = lecturerMaterialStoragePath() . '/' . $storedName;
if (!is_file($filePath) || !is_readable($filePath)) {
    http_response_code(404);
    exit('Berkas materi tidak ditemukan.');
}

$mimeTypes = [
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'ppt' => 'application/vnd.ms-powerpoint',
    'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'xls' => 'application/vnd.ms-excel',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
];
$extension = strtolower(pathinfo($storedName, PATHINFO_EXTENSION));

header('Content-Type: ' . $mimeTypes[$extension]);
header('Content-Length: ' . filesize($filePath));
header('Content-Disposition: attachment; filename="' . str_replace(['"', "\r", "\n"], '', basename($material['file_name'])) . '"');
header('X-Content-Type-Options: nosniff');
readfile($filePath);
exit;
