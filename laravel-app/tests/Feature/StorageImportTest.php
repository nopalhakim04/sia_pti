<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StorageImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_imports_browser_data_without_overwriting_existing_values(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        DB::table('sia_app_storage')->insert([
            'storage_key' => 'sia-admin-classes',
            'payload' => json_encode('database value', JSON_THROW_ON_ERROR),
            'updated_at' => now(),
        ]);

        $file = UploadedFile::fake()->createWithContent('sia-export.json', json_encode([
            'sia-admin-classes' => 'browser value',
            'sia-student-krs' => '{"courses":["IF207"]}',
        ], JSON_THROW_ON_ERROR));

        $this->post('/admin/storage-import', ['storage_file' => $file])
            ->assertRedirect('/index.php')
            ->assertSessionHas('status', '1 kunci data baru berhasil diimpor.');

        $existing = DB::table('sia_app_storage')->where('storage_key', 'sia-admin-classes')->value('payload');
        $imported = DB::table('sia_app_storage')->where('storage_key', 'sia-student-krs')->value('payload');

        $this->assertSame('database value', json_decode($existing, true, 512, JSON_THROW_ON_ERROR));
        $this->assertSame('{"courses":["IF207"]}', json_decode($imported, true, 512, JSON_THROW_ON_ERROR));
    }

    public function test_non_admins_cannot_import_browser_data(): void
    {
        $file = UploadedFile::fake()->createWithContent('sia-export.json', '{"sia-student-krs":"data"}');

        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
            ->post('/admin/storage-import', ['storage_file' => $file])
            ->assertForbidden();
    }
}
