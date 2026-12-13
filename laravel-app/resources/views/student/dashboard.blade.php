<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="/">
    <title>Dashboard Mahasiswa - SIA ITI</title>
    <link rel="stylesheet" href="{{ asset('frontend/assets/style.css') }}?v=35">
</head>
<body class="role-mahasiswa">
    <div class="app-shell">
        <script>
            window.SiaDatabaseBootstrap = {
                values: @json($databaseStorageValues),
                csrf: @json(csrf_token()),
                role: "mahasiswa",
                userId: @json($user->getAuthIdentifier()),
                endpoint: "/backend/api/storage.php",
                error: @json($databaseStorageError)
            };
        </script>
        @php
            $role = 'mahasiswa';
            $currentPage = 'dashboard';
            include base_path('legacy/frontend/includes/sidebar.php');
        @endphp

        <div class="app-content">
            <main class="main-content">
                <div class="content-header student-dashboard-header">
                    <div>
                        <h1>Dashboard Mahasiswa</h1>
                        <p>Ringkasan aktivitas akademik Anda.</p>
                    </div>
                    <details class="navbar-user profile-menu">
                        <summary class="profile-summary">
                            <span class="user-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            <span class="user-info">
                                <strong>{{ $user->name }}</strong>
                                <small>Profil Mahasiswa</small>
                            </span>
                            <span class="profile-chevron" aria-hidden="true">⌄</span>
                        </summary>
                        <div class="profile-menu-content">
                            <p>{{ $user->email }}</p>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">Keluar</button>
                            </form>
                        </div>
                    </details>
                </div>

                <div class="dashboard">
                    <section class="welcome-card">
                        <h2>Selamat datang, {{ $user->name }}!</h2>
                        <p>Berikut jadwal perkuliahan dan informasi akademik Anda.</p>
                    </section>

                    <section class="student-today-schedule" aria-labelledby="todayScheduleTitle">
                        <header class="student-today-heading">
                            <div>
                                <span>Jadwal Hari Ini</span>
                                <strong id="todayScheduleTitle">{{ $todayLabel }}</strong>
                            </div>
                            <a href="{{ route('legacy.home', ['page' => 'jadwal_mahasiswa']) }}">Lihat Semua Jadwal</a>
                        </header>
                        <div class="student-today-list">
                            @forelse ($todaySchedule as $class)
                                <article class="student-today-class" data-course-code="{{ $class['code'] }}">
                                    <div class="student-today-class-heading">
                                        <h3>{{ $class['course'] }}</h3>
                                        <span>{{ $class['room'] }}</span>
                                    </div>
                                    <p class="student-today-meta">
                                        <span>{{ $class['code'] }}</span>
                                        <span>{{ $class['time'] }}</span>
                                    </p>
                                    <div class="student-today-footer">
                                        <span>Jadwal perkuliahan</span>
                                        <a href="{{ route('legacy.home', ['page' => 'sesi_detail', 'session' => '11']) }}">Lihat Detail</a>
                                    </div>
                                </article>
                            @empty
                                <p class="student-today-empty">
                                    Tidak ada jadwal kuliah pada hari ini.
                                </p>
                            @endforelse
                            @if ($todaySchedule)
                                <p class="student-today-empty hidden" id="todayScheduleEmpty">
                                    Tidak ada jadwal hari ini dari mata kuliah KRS Anda.
                                </p>
                            @endif
                        </div>
                    </section>

                    <div class="content-grid">
                        <section class="card">
                            <div class="card-header">
                                <h3>Informasi Akademik</h3>
                            </div>
                            <div class="information-list">
                                <div class="information-item">
                                    <span>Semester Aktif</span>
                                    <strong>Ganjil</strong>
                                </div>
                                <div class="information-item">
                                    <span>Tahun Akademik</span>
                                    <strong>2026/2027</strong>
                                </div>
                                <div class="information-item">
                                    <span>Status Perkuliahan</span>
                                    <span class="badge success">Aktif</span>
                                </div>
                                <div class="information-item">
                                    <span>Institusi</span>
                                    <strong>Institut Teknologi Indonesia</strong>
                                </div>
                            </div>
                        </section>

                        <section class="card">
                            <div class="card-header">
                                <h3>Tagihan Kuliah</h3>
                            </div>
                            <p class="muted">Data tagihan belum tersedia di sistem.</p>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="{{ asset('frontend/assets/database-storage.js') }}?v=2"></script>
    <script src="{{ asset('frontend/assets/app.js') }}?v=19"></script>
</body>
</html>
