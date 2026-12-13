
<?php
$role = $userRole ?? 'mahasiswa';
$currentPage = $currentPage ?? 'dashboard';
$roleLabel = [
    'mahasiswa' => 'Mahasiswa',
    'dosen' => 'Dosen Pengajar',
    'admin' => 'Administrator',
][$role] ?? 'Pengguna';
$homePage = [
    'mahasiswa' => 'jadwal_mahasiswa',
    'dosen' => 'dashboard',
    'admin' => 'pengelolaan_kelas',
][$role] ?? 'jadwal_mahasiswa';
$homeUrl = $role === 'mahasiswa'
    ? route('legacy.home', ['page' => $homePage, 'role' => $role])
    : route('legacy.home', ['page' => $homePage, 'role' => $role]);
?>

<aside class="app-sidebar">
    <a class="sidebar-brand" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>">
        <span class="sidebar-logo" aria-hidden="true">S</span>
        <span class="sidebar-brand-text">
            <strong>SIA ITI</strong>
            <small>Institut Teknologi Indonesia</small>
        </span>
    </a>

    <div class="sidebar-profile">
        <span class="sidebar-avatar"><?= htmlspecialchars(strtoupper(substr($roleLabel, 0, 1))) ?></span>
        <span>
            <strong><?= htmlspecialchars($roleLabel) ?></strong>
            <small>Periode 2026/2027 - Ganjil</small>
        </span>
    </div>

    <nav class="sidebar-navigation" aria-label="Menu utama">
        <p class="sidebar-section-label">MENU UTAMA</p>

        <?php if ($role === 'mahasiswa'): ?>
            <a class="sidebar-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('student.dashboard'), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'dashboard' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▦</span>
                <span>Dashboard</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'jadwal_mahasiswa' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'jadwal_mahasiswa', 'role' => 'mahasiswa']), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'jadwal_mahasiswa' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▣</span>
                <span>Jadwal Kuliah</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'krs_mahasiswa' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'krs_mahasiswa', 'role' => 'mahasiswa']), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'krs_mahasiswa' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▤</span>
                <span>Kartu Rencana Studi (KRS)</span>
            </a>
            <a class="sidebar-link <?= in_array($currentPage, ['learning_progress', 'mengulang'], true) ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'learning_progress', 'role' => 'mahasiswa']), ENT_QUOTES, 'UTF-8') ?>"
               <?= in_array($currentPage, ['learning_progress', 'mengulang'], true) ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▥</span>
                <span>Learning Progress</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'attendance' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'attendance']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">✓</span>
                <span>Presensi Saya</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'khs' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'khs']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">▤</span>
                <span>KHS</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'transcript' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'transcript']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">▥</span>
                <span>Transkrip</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'calendar' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'calendar']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">▦</span>
                <span>Kalender Akademik</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'billing' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'mahasiswa', 'module' => 'billing']), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'billing' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">Rp</span>
                <span>Tagihan &amp; Pembayaran</span>
            </a>
        <?php elseif ($role === 'dosen'): ?>
            <a class="sidebar-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'dashboard', 'role' => 'dosen']), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'dashboard' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▦</span>
                <span>Dashboard</span>
            </a>
            <a class="sidebar-link <?= in_array($currentPage, ['jadwal_dosen', 'materi_dosen'], true) ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'jadwal_dosen', 'role' => 'dosen']), ENT_QUOTES, 'UTF-8') ?>"
               <?= in_array($currentPage, ['jadwal_dosen', 'materi_dosen'], true) ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▣</span>
                <span>Jadwal Mengajar</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'rekap_presensi_dosen' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'rekap_presensi_dosen', 'role' => 'dosen']), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'rekap_presensi_dosen' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">✓</span>
                <span>Rekap Presensi</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && in_array($_GET['module'] ?? '', ['krs-approval', 'attendance', 'grades'], true) ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'dosen', 'module' => 'krs-approval']), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'akademik_role' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▤</span>
                <span>Akademik Kelas</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'calendar' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'dosen', 'module' => 'calendar']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">▦</span>
                <span>Kalender Akademik</span>
            </a>
        <?php elseif ($role === 'admin'): ?>
            <a class="sidebar-link <?= in_array($currentPage, ['pengelolaan_kelas', 'tambah_kelas'], true) ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'pengelolaan_kelas', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>"
               <?= in_array($currentPage, ['pengelolaan_kelas', 'tambah_kelas'], true) ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▦</span>
                <span>Pengelolaan Kelas</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'pengaturan_jadwal' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'pengaturan_jadwal', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'pengaturan_jadwal' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">◷</span>
                <span>Pengaturan Hari, Jam, dan Ruang</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'penetapan_dosen' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'penetapan_dosen', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'penetapan_dosen' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">♙</span>
                <span>Penetapan Dosen Pengajar</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'ubah_jadwal' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'ubah_jadwal', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>"
               <?= $currentPage === 'ubah_jadwal' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▤</span>
                <span>Ubah Jadwal</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && in_array($_GET['module'] ?? '', ['master', 'curriculum'], true) ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'admin', 'module' => 'master']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">▥</span>
                <span>Data Master &amp; Kurikulum</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'attendance-report' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'admin', 'module' => 'attendance-report']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">✓</span>
                <span>Rekap Presensi</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'grade-review' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'admin', 'module' => 'grade-review']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">▤</span>
                <span>Monitoring Nilai</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'calendar' ? 'active' : '' ?>"
               href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => 'admin', 'module' => 'calendar']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">▦</span>
                <span>Kalender Akademik</span>
            </a>
            <a class="sidebar-link" href="<?= htmlspecialchars(route('legacy.storage-import'), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">⇧</span>
                <span>Impor data lama</span>
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-bottom">
        <span class="sidebar-info-icon" aria-hidden="true">i</span>
        <span>
            <strong>SIA ITI</strong>
            <small>Sistem Informasi Akademik</small>
        </span>
    </div>
</aside>
