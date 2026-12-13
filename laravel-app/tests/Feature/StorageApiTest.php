<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StorageApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_it_saves_a_storage_value(): void
    {
        $this->postJson('/api/storage', [
            'action' => 'set',
            'key' => 'sia-example',
            'value' => '{"enabled":true}',
        ])->assertOk()->assertExactJson(['ok' => true]);

        $record = DB::table('sia_app_storage')->where('storage_key', 'sia-example')->first();

        $this->assertSame('{"enabled":true}', json_decode($record->payload, true, 512, JSON_THROW_ON_ERROR));
    }

    public function test_seed_does_not_replace_an_existing_value(): void
    {
        $this->postJson('/api/storage', [
            'action' => 'seed',
            'key' => 'sia-example',
            'value' => 'original',
        ])->assertOk();

        $this->postJson('/api/storage', [
            'action' => 'seed',
            'key' => 'sia-example',
            'value' => 'replacement',
        ])->assertOk();

        $record = DB::table('sia_app_storage')->where('storage_key', 'sia-example')->first();

        $this->assertSame('original', json_decode($record->payload, true, 512, JSON_THROW_ON_ERROR));
    }

    public function test_set_replaces_an_existing_value(): void
    {
        $this->postJson('/api/storage', [
            'action' => 'set',
            'key' => 'sia-example',
            'value' => 'before',
        ])->assertOk();

        $this->postJson('/api/storage', [
            'action' => 'set',
            'key' => 'sia-example',
            'value' => 'after',
        ])->assertOk();

        $record = DB::table('sia_app_storage')->where('storage_key', 'sia-example')->first();

        $this->assertSame('after', json_decode($record->payload, true, 512, JSON_THROW_ON_ERROR));
    }

    public function test_it_rejects_invalid_keys_and_deletes_existing_values(): void
    {
        $this->postJson('/api/storage', [
            'action' => 'set',
            'key' => 'not-a-sia-key',
            'value' => 'value',
        ])->assertBadRequest();

        $this->postJson('/api/storage', [
            'action' => 'set',
            'key' => 'sia-example',
            'value' => 'value',
        ])->assertOk();

        $this->postJson('/api/storage', [
            'action' => 'delete',
            'key' => 'sia-example',
        ])->assertOk();

        $this->assertDatabaseMissing('sia_app_storage', ['storage_key' => 'sia-example']);
    }

    public function test_non_admin_users_cannot_write_shared_storage(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
            ->postJson('/api/storage', [
                'action' => 'set',
                'key' => 'sia-example',
                'value' => 'value',
            ])
            ->assertForbidden();
    }

    public function test_guests_cannot_write_shared_storage(): void
    {
        auth()->logout();

        $this->postJson('/api/storage', [
            'action' => 'set',
            'key' => 'sia-example',
            'value' => 'value',
        ])->assertUnauthorized();
    }

    public function test_legacy_storage_endpoint_enforces_role_specific_keys(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($student)
            ->postJson('/backend/api/storage.php', [
                'action' => 'set',
                'key' => 'sia-student-krs',
                'value' => 'student data',
            ])
            ->assertOk();

        $this->assertDatabaseHas('sia_app_storage', [
            'storage_key' => 'sia-student-krs-user-'.$student->id,
        ]);

        $this->postJson('/backend/api/storage.php', [
            'action' => 'set',
            'key' => 'sia-admin-classes',
            'value' => 'admin data',
        ])->assertForbidden();
    }

    public function test_student_krs_data_is_not_visible_to_another_student(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $otherStudent = User::factory()->create(['role' => 'mahasiswa']);
        $privateData = '{"courseCodes":["IF201"],"privateMarker":"student-one-only"}';

        $this->actingAs($student)
            ->postJson('/backend/api/storage.php', [
                'action' => 'set',
                'key' => 'sia-student-krs',
                'value' => $privateData,
            ])
            ->assertOk();

        $this->actingAs($otherStudent)
            ->get('/index.php?page=krs_mahasiswa')
            ->assertOk()
            ->assertDontSee('student-one-only');

        $this->actingAs($student)
            ->get('/index.php?page=krs_mahasiswa')
            ->assertOk()
            ->assertSee('student-one-only');
    }
}
