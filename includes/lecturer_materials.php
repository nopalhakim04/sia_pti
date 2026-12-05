<?php

function lecturerMaterialStoragePath()
{
    return __DIR__ . '/../storage/dosen_materi';
}

function lecturerMaterialRecords()
{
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

    return $records;
}

