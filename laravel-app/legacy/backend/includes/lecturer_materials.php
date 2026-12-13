<?php

require_once __DIR__ . '/database_storage.php';

function lecturerMaterialStoragePath()
{
    return storage_path('app/private/dosen_materi');
}

function lecturerMaterialRecords()
{
    $storedRecords = appStorageGet('sia-lecturer-materials');
    if ($storedRecords !== null) {
        if (!is_string($storedRecords)) {
            throw new RuntimeException('Format metadata materi dalam PostgreSQL tidak valid.');
        }
        $records = json_decode($storedRecords, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($records)) {
            throw new RuntimeException('Format metadata materi tidak valid.');
        }
        return $records;
    }

    $metadataPath = lecturerMaterialStoragePath() . '/metadata.json';
    if (!is_file($metadataPath)) {
        return [];
    }

    if (!is_readable($metadataPath)) {
        throw new RuntimeException('Data materi tidak dapat dibaca.');
    }

    $contents = file_get_contents($metadataPath);
    if ($contents === false) {
        throw new RuntimeException('Data materi gagal dimuat.');
    }

    $records = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($records)) {
        throw new RuntimeException('Format data materi tidak valid.');
    }

    appStorageSet(
        'sia-lecturer-materials',
        json_encode($records, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR)
    );

    return $records;
}

function lecturerMaterialSaveRecords(array $records)
{
    appStorageSet(
        'sia-lecturer-materials',
        json_encode($records, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR)
    );
}
