<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }

    public function test_login_page_uses_the_campus_photo_and_keeps_the_authentication_form(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('class="login-shell"', false)
            ->assertSee('src="'.e(asset('frontend/assets/iti-campus-login.png')).'"', false)
            ->assertSee('action="'.e(route('login.store')).'"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('class="password-visibility"', false);

        $this->assertFileExists(public_path('frontend/assets/iti-campus-login.png'));
    }

    public function test_guests_opening_a_student_feature_are_sent_to_the_canonical_login_url(): void
    {
        $this->get('/index.php?page=jadwal_mahasiswa&role=mahasiswa')
            ->assertRedirect('/login');
    }

    public function test_a_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'student@example.test',
            'password' => 'long-enough-password',
            'role' => 'mahasiswa',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'long-enough-password',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_lecturer_pages_show_the_account_profile_and_logout_form(): void
    {
        $user = User::factory()->create([
            'name' => 'Dosen Uji',
            'email' => 'dosen@example.test',
            'role' => 'dosen',
        ]);

        $this->actingAs($user)
            ->get('/index.php?page=dashboard')
            ->assertOk()
            ->assertSee('Dosen Uji')
            ->assertSee('Profil Dosen')
            ->assertSee('dosen@example.test')
            ->assertSee('action="'.e(route('logout')).'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('Keluar');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_pages_show_the_account_profile_and_logout_form(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Uji',
            'email' => 'admin@example.test',
            'role' => 'admin',
        ]);

        $this->actingAs($user)
            ->get(route('legacy.home', ['page' => 'pengelolaan_kelas']))
            ->assertOk()
            ->assertSee('aria-label="Menu profil admin"', false)
            ->assertSee('Admin Uji')
            ->assertSee('Profil Admin')
            ->assertSee('admin@example.test')
            ->assertSee('action="'.e(route('logout')).'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('Keluar');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_an_invalid_password_does_not_authenticate(): void
    {
        User::factory()->create([
            'email' => 'student@example.test',
            'password' => 'long-enough-password',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'student@example.test',
            'password' => 'incorrect-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_only_admins_can_open_the_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_legacy_pages_use_the_authenticated_role_not_the_query_string(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
            ->get('/index.php?page=jadwal_mahasiswa&role=admin')
            ->assertOk()
            ->assertSee('role-mahasiswa');
    }

    public function test_each_role_can_render_its_legacy_home_page(): void
    {
        foreach ([
            ['admin', 'pengelolaan_kelas'],
            ['dosen', 'jadwal_dosen'],
            ['mahasiswa', 'jadwal_mahasiswa'],
        ] as [$role, $page]) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get('/index.php?page='.$page)
                ->assertOk()
                ->assertSee('role-'.$role);
        }
    }
}
