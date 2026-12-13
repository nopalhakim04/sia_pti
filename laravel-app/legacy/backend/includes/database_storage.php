<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

function appDatabaseConnection()
{
    return DB::connection()->getPdo();
}

function appStorageEnsureTable(?PDO $connection = null)
{
    if (!Schema::hasTable('sia_app_storage')) {
        throw new RuntimeException('Tabel sia_app_storage belum tersedia. Jalankan php artisan migrate.');
    }
}

function appStorageLoadAll(?int $studentId = null)
{
    appStorageEnsureTable();

    $values = [];
    foreach (DB::table('sia_app_storage')->get(['storage_key', 'payload']) as $row) {
        $storageKey = $row->storage_key;
        if (in_array($storageKey, ['sia-student-krs', 'sia-student-krs-history'], true) && $studentId !== null) {
            continue;
        }

        if (preg_match('/\A(sia-student-krs(?:-history)?)-user-(\d+)\z/', $storageKey, $matches)) {
            if ($studentId === null || (int) $matches[2] !== $studentId) {
                continue;
            }

            $storageKey = $matches[1];
        }

        $value = json_decode((string) $row->payload, true, 512, JSON_THROW_ON_ERROR);
        if (is_string($value)) {
            $values[$storageKey] = $value;
        }
    }

    return $values;
}

function appStorageGet($key)
{
    appStorageEnsureTable();
    $payload = DB::table('sia_app_storage')->where('storage_key', $key)->value('payload');

    if ($payload === null) {
        return null;
    }

    return json_decode((string) $payload, true, 512, JSON_THROW_ON_ERROR);
}

function appStorageSet($key, $value, $insertOnly = false)
{
    appStorageEnsureTable();
    $record = [
        'storage_key' => $key,
        'payload' => json_encode(
            $value,
            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
        ),
        'updated_at' => now(),
    ];

    if ($insertOnly) {
        DB::table('sia_app_storage')->insertOrIgnore($record);

        return;
    }

    DB::table('sia_app_storage')->upsert([$record], ['storage_key'], ['payload', 'updated_at']);
}

function appStorageDelete($key)
{
    appStorageEnsureTable();
    DB::table('sia_app_storage')->where('storage_key', $key)->delete();
}
