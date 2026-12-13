<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use JsonException;

class StorageImportController extends Controller
{
    public function create(): View
    {
        return view('admin.storage-import');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'storage_file' => ['required', 'file', 'extensions:json', 'max:20480'],
        ]);

        try {
            $values = json_decode(
                $request->file('storage_file')->getContent(),
                true,
                32,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException) {
            return back()->withErrors(['storage_file' => 'Isi file bukan JSON yang valid.']);
        }

        if (! is_array($values) || $values === []) {
            return back()->withErrors(['storage_file' => 'File tidak berisi data SIA yang dapat diimpor.']);
        }

        foreach ($values as $key => $value) {
            if (
                ! is_string($key)
                || ! preg_match('/\Asia-[A-Za-z0-9._-]{1,155}\z/', $key)
                || ! is_string($value)
                || strlen($value) > 2 * 1024 * 1024
            ) {
                return back()->withErrors(['storage_file' => 'File berisi kunci atau nilai data yang tidak valid.']);
            }
        }

        $imported = DB::transaction(function () use ($values): int {
            $count = 0;
            foreach ($values as $key => $value) {
                $count += DB::table('sia_app_storage')->insertOrIgnore([
                    'storage_key' => $key,
                    'payload' => json_encode(
                        $value,
                        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
                    ),
                    'updated_at' => now(),
                ]);
            }

            return $count;
        });

        return redirect()->route('legacy.home')->with('status', $imported.' kunci data baru berhasil diimpor.');
    }
}
