<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LegacyPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_pages_use_root_relative_assets_and_api_urls(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)
            ->get('/index.php?page=akademik_role')
            ->assertOk()
            ->assertSee('<base href="/">', false)
            ->assertSee('href="/frontend/assets/style.css?v=36"', false)
            ->assertSee('src="/frontend/assets/database-storage.js?v=2"', false)
            ->assertSee('endpoint: "/backend/api/storage.php"', false)
            ->assertSee('src="/frontend/assets/app.js?v=19"', false)
            ->assertSee('src="/frontend/assets/student-schedule.js?v=1"', false);
    }

    public function test_student_dashboard_shows_the_current_day_schedule_and_links(): void
    {
        Carbon::setTestNow('2026-12-10 09:00:00');

        try {
            $this->actingAs(User::factory()->create([
                'name' => 'Mahasiswa Uji',
                'role' => 'mahasiswa',
            ]))
                ->get(route('student.dashboard'))
                ->assertOk()
                ->assertSee('Selamat datang, Mahasiswa Uji!')
                ->assertSee('Kamis, 10 Desember 2026')
                ->assertSee('Rekayasa Perangkat Lunak')
                ->assertSee('Data tagihan belum tersedia di sistem.')
                ->assertSee(route('legacy.home', ['page' => 'jadwal_mahasiswa']))
                ->assertSee(route('legacy.home', ['page' => 'sesi_detail', 'session' => '11']))
                ->assertSee('<aside class="app-sidebar">', false)
                ->assertSeeInOrder([
                    '<details class="navbar-user profile-menu">',
                    'Keluar',
                    '</details>',
                ], false)
                ->assertDontSee('Menu Mahasiswa')
                ->assertDontSee('<nav class="navbar-menu"', false);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_lecturer_dashboard_shows_current_classes_and_working_module_links(): void
    {
        Carbon::setTestNow('2026-12-14 08:00:00');
        $dashboardUrl = route('legacy.home', ['page' => 'dashboard']);
        $user = User::factory()->create([
            'name' => 'Dosen Uji',
            'role' => 'dosen',
        ]);

        try {
            $response = $this->actingAs($user)
                ->get($dashboardUrl)
                ->assertOk()
                ->assertSee('Selamat datang, Dosen Uji!')
                ->assertSee('Jadwal Mengajar Hari Ini')
                ->assertSee('Senin, 14 Desember 2026')
                ->assertSee('Pemrograman Web')
                ->assertSee('Total Kelas Diampu')
                ->assertSee('<h2>4</h2>', false)
                ->assertSee('data-lecturer-session', false)
                ->assertSee('Mulai Sesi')
                ->assertSee('Akhiri Sesi')
                ->assertDontSee('Menu Cepat')
                ->assertDontSee('quick-menu-item', false);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_lecturer_sidebar_items_open_their_features(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'dosen']));
        $dashboard = $this->get(route('legacy.home', ['page' => 'dashboard']))
            ->assertOk();

        $sidebarLinks = [
            route('legacy.home', ['page' => 'dashboard', 'role' => 'dosen']),
            route('legacy.home', ['page' => 'jadwal_dosen', 'role' => 'dosen']),
            route('legacy.home', ['page' => 'rekap_presensi_dosen', 'role' => 'dosen']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'dosen', 'module' => 'krs-approval']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'dosen', 'module' => 'calendar']),
        ];

        foreach ($sidebarLinks as $link) {
            $dashboard->assertSee('href="'.e($link).'"', false);
            $this->get($link)->assertOk();
        }

        $this->get(route('legacy.home', ['page' => 'jadwal_dosen']))
            ->assertOk()
            ->assertSee('id="lecturerScheduleSearch"', false)
            ->assertSee('id="lecturerClassFilter"', false)
            ->assertSee('id="lecturerPrintButton"', false);

        $this->get(route('legacy.home', ['page' => 'rekap_presensi_dosen']))
            ->assertOk()
            ->assertSee('id="lecturerAttendanceRecapFilter"', false)
            ->assertSee('id="lecturerAttendanceRecapRows"', false);

        $this->get(route('legacy.home', ['page' => 'akademik_role', 'module' => 'krs-approval']))
            ->assertOk()
            ->assertSee('id="krsApprovalRows"', false)
            ->assertSee('module=attendance')
            ->assertSee('module=grades');

        $this->get(route('legacy.home', ['page' => 'akademik_role', 'module' => 'attendance']))
            ->assertOk()
            ->assertSee('id="attendanceForm"', false)
            ->assertSee('id="attendanceRoster"', false);

        $this->get(route('legacy.home', ['page' => 'akademik_role', 'module' => 'grades']))
            ->assertOk()
            ->assertSee('id="gradeForm"', false)
            ->assertSee('id="lecturerGradeRows"', false);

        $this->get(route('legacy.home', ['page' => 'akademik_role', 'module' => 'calendar']))
            ->assertOk()
            ->assertSee('id="calendarRows"', false);
    }

    public function test_admin_sidebar_items_open_their_features(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $dashboard = $this->get(route('legacy.home', ['page' => 'pengelolaan_kelas']))
            ->assertOk();

        $sidebarLinks = [
            route('legacy.home', ['page' => 'pengelolaan_kelas', 'role' => 'admin']),
            route('legacy.home', ['page' => 'pengaturan_jadwal', 'role' => 'admin']),
            route('legacy.home', ['page' => 'penetapan_dosen', 'role' => 'admin']),
            route('legacy.home', ['page' => 'ubah_jadwal', 'role' => 'admin']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'admin', 'module' => 'master']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'admin', 'module' => 'attendance-report']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'admin', 'module' => 'grade-review']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'admin', 'module' => 'calendar']),
            route('legacy.storage-import'),
        ];

        foreach ($sidebarLinks as $link) {
            $dashboard->assertSee('href="'.e($link).'"', false);
            $this->get($link)->assertOk();
        }

        $this->get(route('legacy.home', ['page' => 'pengelolaan_kelas']))
            ->assertOk()
            ->assertSee('id="classSearch"', false)
            ->assertSee('id="classTable"', false)
            ->assertSee('page=tambah_kelas');

        $this->get(route('legacy.home', ['page' => 'tambah_kelas']))
            ->assertOk()
            ->assertSee('id="formTambahKelas"', false)
            ->assertSee('id="saveClassButton"', false);

        $this->get(route('legacy.home', ['page' => 'pengaturan_jadwal']))
            ->assertOk()
            ->assertSee('id="scheduleSettingsForm"', false)
            ->assertSee('id="configuredScheduleCard"', false);

        $this->get(route('legacy.home', ['page' => 'penetapan_dosen']))
            ->assertOk()
            ->assertSee('id="lecturerTable"', false)
            ->assertSee('id="assignLecturerForm"', false)
            ->assertSee('id="lecturerHistoryModal"', false)
            ->assertSee('Riwayat Perubahan Dosen');

        $this->get(route('legacy.home', ['page' => 'ubah_jadwal']))
            ->assertOk()
            ->assertSee('id="formUbahJadwal"', false)
            ->assertSee('id="scheduleConflictModal"', false);

        $this->get(route('legacy.home', ['page' => 'akademik_role', 'module' => 'master']))
            ->assertOk()
            ->assertSee('data-master-form="users"', false)
            ->assertSee('id="masterCourses"', false);

        $this->get(route('legacy.home', ['page' => 'akademik_role', 'module' => 'curriculum']))
            ->assertOk()
            ->assertSee('id="curriculumForm"', false)
            ->assertSee('id="curriculumRows"', false);

        $this->get(route('legacy.home', ['page' => 'akademik_role', 'module' => 'attendance-report']))
            ->assertOk()
            ->assertSee('id="adminAttendanceRows"', false);

        $this->get(route('legacy.home', ['page' => 'akademik_role', 'module' => 'grade-review']))
            ->assertOk()
            ->assertSee('id="adminGradeRows"', false);

        $this->get(route('legacy.home', ['page' => 'akademik_role', 'module' => 'calendar']))
            ->assertOk()
            ->assertSee('id="calendarForm"', false)
            ->assertSee('id="calendarRows"', false);

        $this->get(route('legacy.storage-import'))
            ->assertOk()
            ->assertSee('id="storageFile"', false)
            ->assertSee(route('legacy.storage-import.store'));
    }

    public function test_each_lecturer_schedule_course_opens_its_matching_detail_page(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'dosen']));
        $schedule = $this->get(route('legacy.home', ['page' => 'jadwal_dosen']))
            ->assertOk();
        $courses = [
            ['1', 'Pemrograman Web', 'IF201', 'TI-5A', 'Senin', '08:00 - 10:30', 'Ruang 301', 35],
            ['2', 'Basis Data', 'IF203', 'TI-5B', 'Selasa', '10:30 - 12:00', 'Ruang 204', 32],
            ['3', 'Rekayasa Perangkat Lunak', 'IF207', 'TI-5A', 'Rabu', '13:00 - 15:30', 'Ruang 302', 35],
            ['4', 'Kecerdasan Buatan', 'IF211', 'TI-5C', 'Kamis', '08:00 - 10:00', 'Lab Komputer', 30],
        ];

        foreach ($courses as [$classId, $name, $code, $className, $day, $time, $room, $students]) {
            $detailUrl = route('legacy.home', [
                'page' => 'materi_dosen',
                'role' => 'dosen',
                'kelas' => $classId,
            ]);
            $schedule->assertSee('href="'.e($detailUrl).'"', false);

            $this->get($detailUrl)
                ->assertOk()
                ->assertSee('Detail Mata Kuliah')
                ->assertSee($name)
                ->assertSee($code)
                ->assertSee($className)
                ->assertSee($day)
                ->assertSee($time)
                ->assertSee($room)
                ->assertSee((string) $students)
                ->assertSee('id="materialTitle"', false)
                ->assertSee('page=presensi_manual_dosen')
                ->assertSee('page=presensi_qr_dosen');
        }
    }

    public function test_student_sidebar_links_open_each_page_for_an_authenticated_student(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $links = [
            route('legacy.home', ['page' => 'jadwal_mahasiswa', 'role' => 'mahasiswa']),
            route('legacy.home', ['page' => 'krs_mahasiswa', 'role' => 'mahasiswa']),
            route('legacy.home', ['page' => 'learning_progress', 'role' => 'mahasiswa']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'attendance']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'khs']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'transcript']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'calendar']),
            route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'billing']),
        ];

        $dashboard = $this->actingAs($user)
            ->get(route('student.dashboard'))
            ->assertOk();

        foreach ($links as $link) {
            $dashboard->assertSee('href="'.e($link).'"', false);
            $this->get($link)
                ->assertOk()
                ->assertSee('<aside class="app-sidebar">', false);
        }
    }

    public function test_student_billing_page_shows_a_clearly_labeled_prototype_summary(): void
    {
        $billingUrl = route('legacy.home', [
            'page' => 'akademik_role',
            'role' => 'mahasiswa',
            'module' => 'billing',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
            ->get($billingUrl)
            ->assertOk()
            ->assertSee('Tagihan & Pembayaran')
            ->assertSee('Ringkasan Tagihan Kuliah')
            ->assertSee('Rp 63.713.200')
            ->assertSee('Rp 61.313.200')
            ->assertSee('Rp 2.400.000')
            ->assertSee('Data di halaman ini masih berupa simulasi prototipe')
            ->assertSee('Instruksi transfer, nomor rekening, dan riwayat transaksi belum terhubung ke sistem ini.')
            ->assertSee('aria-valuenow="96.2"', false);
    }

    public function test_student_academic_pages_hide_the_top_tabs_and_heading(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']));

        foreach (['attendance', 'khs', 'transcript', 'calendar', 'billing'] as $module) {
            $this->get(route('legacy.home', [
                'page' => 'akademik_role',
                'role' => 'mahasiswa',
                'module' => $module,
            ]))
                ->assertOk()
                ->assertDontSee('<nav class="role-academic-tabs"', false)
                ->assertDontSee('<header class="role-academic-heading"', false)
                ->assertSee('<aside class="app-sidebar">', false);
        }
    }

    public function test_student_schedule_navigation_accepts_future_weeks(): void
    {
        Carbon::setTestNow('2026-12-10 09:00:00');

        try {
            $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
                ->get('/index.php?page=jadwal_mahasiswa&week=2026-12-14&view=list')
                ->assertOk()
                ->assertSee('14–20 Des 2026')
                ->assertSee('week=2026-12-21');

            $this->get('/index.php?page=jadwal_mahasiswa&week=2026-12-21&view=list')
                ->assertOk()
                ->assertSee('21–27 Des 2026');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_student_schedule_list_uses_the_selected_week_year_and_actual_today(): void
    {
        Carbon::setTestNow('2026-12-10 09:00:00');

        try {
            $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
                ->get('/index.php?page=jadwal_mahasiswa&week=2026-12-07&view=list')
                ->assertOk()
                ->assertSee('Kamis, 10 Des 2026')
                ->assertSee('• Hari ini')
                ->assertSee('data-course-code="IF201"', false);

            $this->get('/index.php?page=jadwal_mahasiswa&week=2027-01-04&view=list')
                ->assertOk()
                ->assertSee('Senin, 4 Jan 2027')
                ->assertDontSee('• Hari ini');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_student_schedule_tabs_open_the_requested_list_and_announcement_views(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $listUrl = route('legacy.home', [
            'page' => 'jadwal_mahasiswa',
            'role' => 'mahasiswa',
            'week' => '2026-12-07',
            'view' => 'list',
        ]);
        $announcementsUrl = route('legacy.home', [
            'page' => 'jadwal_mahasiswa',
            'role' => 'mahasiswa',
            'week' => '2026-12-07',
            'view' => 'announcements',
        ]);

        $this->actingAs($user)
            ->get($listUrl)
            ->assertOk()
            ->assertSee('<div class="student-schedule-list">', false)
            ->assertSee('href="'.e($announcementsUrl).'"', false);

        $this->get($announcementsUrl)
            ->assertOk()
            ->assertSee('<table class="student-announcements-table" id="studentAnnouncementsTable">', false)
            ->assertSee('id="studentAnnouncementSearch"', false)
            ->assertSee('id="studentAnnouncementCategory"', false)
            ->assertSee('id="studentAnnouncementsPagination"', false)
            ->assertSee('id="studentAnnouncementModal"', false)
            ->assertSee('Informasi Pelaksanaan Ujian Tengah Semester');
    }

    public function test_student_dashboard_loads_saved_krs_and_legacy_interaction_scripts(): void
    {
        $krs = json_encode(['courseCodes' => ['IF207'], 'status' => 'Disetujui'], JSON_THROW_ON_ERROR);
        $user = User::factory()->create(['role' => 'mahasiswa']);
        DB::table('sia_app_storage')->insert([
            'storage_key' => 'sia-student-krs-user-'.$user->id,
            'payload' => json_encode($krs, JSON_THROW_ON_ERROR),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('sia-student-krs')
            ->assertSee('courseCodes')
            ->assertSee('assets/database-storage.js?v=2')
            ->assertSee('assets/app.js?v=19');
    }

    public function test_student_learning_progress_and_repeat_pages_render_their_features(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa', 'name' => 'Mahasiswa Uji']);

        $this->actingAs($user)
            ->get('/index.php?page=learning_progress')
            ->assertOk()
            ->assertSee('Mahasiswa Uji')
            ->assertSee('id="learningProgressHelp"', false)
            ->assertSee('id="learningGpaType"', false)
            ->assertSee('id="learningGradeModal"', false)
            ->assertSee('href="'.e(route('legacy.home', ['page' => 'mengulang', 'role' => 'mahasiswa'])).'"', false);

        $this->get('/index.php?page=mengulang')
            ->assertOk()
            ->assertSee('Riwayat perbaikan mata kuliah')
            ->assertSee('<table class="learning-repeat-table">', false)
            ->assertSee('IF232104')
            ->assertSee('href="'.e(route('legacy.home', ['page' => 'learning_progress', 'role' => 'mahasiswa'])).'"', false);
    }

    public function test_student_attendance_khs_transcript_and_calendar_pages_render_controls(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
            ->get('/index.php?page=akademik_role&module=attendance')
            ->assertOk()
            ->assertSee('id="studentAttendanceRows"', false)
            ->assertSee('id="studentAttendanceEmpty"', false)
            ->assertSee('src="/frontend/assets/app.js?v=19"', false);

        $this->get('/index.php?page=akademik_role&module=khs')
            ->assertOk()
            ->assertSee('id="khsPeriod"', false)
            ->assertSee('id="khsRows"', false)
            ->assertSee('id="khsSummary"', false);

        $this->get('/index.php?page=akademik_role&module=transcript')
            ->assertOk()
            ->assertSee('id="transcriptRows"', false)
            ->assertSee('id="transcriptSummary"', false);

        $this->get('/index.php?page=akademik_role&module=calendar')
            ->assertOk()
            ->assertSee('id="calendarRows"', false)
            ->assertSee('id="calendarEmpty"', false);
    }

    public function test_non_students_cannot_open_the_student_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'dosen']))
            ->get(route('student.dashboard'))
            ->assertForbidden();
    }

    public function test_student_dashboard_shows_an_empty_state_when_there_are_no_classes_today(): void
    {
        Carbon::setTestNow('2026-12-13 09:00:00');

        try {
            $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
                ->get(route('student.dashboard'))
                ->assertOk()
                ->assertSee('Minggu, 13 Desember 2026')
                ->assertSee('Tidak ada jadwal kuliah pada hari ini.');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_legacy_student_dashboard_link_redirects_to_the_laravel_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
            ->get('/index.php?page=dashboard')
            ->assertRedirect(route('student.dashboard'));
    }

    public function test_all_legacy_routes_render_for_an_authenticated_user(): void
    {
        $pagesByRole = [
            'admin' => [
                'dashboard',
                'akademik_role',
                'pengelolaan_kelas',
                'tambah_kelas',
                'pengaturan_jadwal',
                'penetapan_dosen',
                'ubah_jadwal',
            ],
            'dosen' => [
                'dashboard',
                'akademik_role',
                'jadwal_dosen',
                'materi_dosen',
                'presensi_manual_dosen',
                'presensi_qr_dosen',
                'rekap_presensi_dosen',
                'akademik',
            ],
            'mahasiswa' => [
                'dashboard',
                'akademik_role',
                'sesi_detail',
                'jadwal_mahasiswa',
                'krs_mahasiswa',
                'learning_progress',
                'mengulang',
            ],
        ];

        foreach ($pagesByRole as $role => $pages) {
            $this->actingAs(User::factory()->create(['role' => $role]));

            foreach ($pages as $page) {
                $response = $this->get('/index.php?page='.$page);

                if ($role === 'mahasiswa' && $page === 'dashboard') {
                    $response->assertRedirect(route('student.dashboard'));
                } else {
                    $response->assertOk();
                }
            }
        }
    }
}
