<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use JsonException;

class StorageController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        if (strlen($request->getContent()) > 2 * 1024 * 1024) {
            return response()->json(['error' => 'Ukuran data terlalu besar.'], 413);
        }

        $data = $request->json()->all();
        $key = $data['key'] ?? null;
        $action = $data['action'] ?? null;

        if (
            ! is_string($key)
            || ! preg_match('/\Asia-[A-Za-z0-9._-]{1,155}\z/', $key)
            || ! in_array($action, ['seed', 'set', 'delete'], true)
        ) {
            return response()->json(['error' => 'Kunci atau aksi penyimpanan tidak valid.'], 400);
        }

        if (! $this->canWriteKey($request->user()->role, $key)) {
            return response()->json(['error' => 'Akun ini tidak memiliki izin untuk mengubah data tersebut.'], 403);
        }

        $storageKey = $this->storageKeyForUser($request, $key);

        if ($action !== 'delete' && (! array_key_exists('value', $data) || ! is_string($data['value']))) {
            return response()->json(['error' => 'Nilai penyimpanan harus berupa teks.'], 400);
        }

        try {
            if ($action === 'delete') {
                DB::table('sia_app_storage')->where('storage_key', $storageKey)->delete();
            } else {
                $payload = json_encode(
                    $data['value'],
                    JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
                );
                $record = [
                    'storage_key' => $storageKey,
                    'payload' => $payload,
                    'updated_at' => now(),
                ];

                if ($action === 'seed') {
                    DB::table('sia_app_storage')->insertOrIgnore($record);
                } else {
                    DB::table('sia_app_storage')->upsert([$record], ['storage_key'], ['payload', 'updated_at']);
                }
            }
        } catch (QueryException|JsonException $error) {
            Log::error('Laravel storage request failed.', ['exception' => $error]);

            return response()->json([
                'error' => 'Data belum dapat disimpan ke PostgreSQL. Periksa konfigurasi dan driver PHP.',
            ], 503);
        }

        return response()->json(['ok' => true]);
    }

    private function storageKeyForUser(Request $request, string $key): string
    {
        if (
            $request->user()->role === 'mahasiswa'
            && in_array($key, ['sia-student-krs', 'sia-student-krs-history'], true)
        ) {
            return $key.'-user-'.$request->user()->getAuthIdentifier();
        }

        return $key;
    }

    private function canWriteKey(string $role, string $key): bool
    {
        if ($role === 'admin') {
            return true;
        }

        if ($key === 'sia-academic-prototype-v1') {
            return in_array($role, ['dosen', 'mahasiswa'], true);
        }

        if (in_array($key, ['sia-student-krs', 'sia-student-krs-history'], true)) {
            return $role === 'mahasiswa';
        }

        if ($key === 'sia-lecturer-materials' || str_starts_with($key, 'sia-lecturer-session-')) {
            return $role === 'dosen';
        }

        return false;
    }
}
