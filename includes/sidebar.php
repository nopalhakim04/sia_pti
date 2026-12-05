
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
?>

<aside class="app-sidebar">
    <a class="sidebar-brand" href="index.php?page=<?= rawurlencode($homePage) ?>&role=<?= rawurlencode($role) ?>">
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
               href="index.php?page=dashboard&role=mahasiswa"
               <?= $currentPage === 'dashboard' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▦</span>
                <span>Dashboard</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'jadwal_mahasiswa' ? 'active' : '' ?>"
               href="index.php?page=jadwal_mahasiswa&role=mahasiswa"
               <?= $currentPage === 'jadwal_mahasiswa' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▣</span>
                <span>Jadwal Kuliah</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'krs_mahasiswa' ? 'active' : '' ?>"
               href="index.php?page=krs_mahasiswa&role=mahasiswa"
               <?= $currentPage === 'krs_mahasiswa' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▤</span>
                <span>Kartu Rencana Studi (KRS)</span>
            </a>
            <a class="sidebar-link <?= in_array($currentPage, ['learning_progress', 'mengulang'], true) ? 'active' : '' ?>"
               href="index.php?page=learning_progress&role=mahasiswa"
               <?= in_array($currentPage, ['learning_progress', 'mengulang'], true) ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▥</span>
                <span>Learning Progress</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'attendance' ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=mahasiswa&module=attendance">
                <span aria-hidden="true">✓</span>
                <span>Presensi Saya</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'khs' ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=mahasiswa&module=khs">
                <span aria-hidden="true">▤</span>
                <span>KHS</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'transcript' ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=mahasiswa&module=transcript">
                <span aria-hidden="true">▥</span>
                <span>Transkrip</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'calendar' ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=mahasiswa&module=calendar">
                <span aria-hidden="true">▦</span>
                <span>Kalender Akademik</span>
            </a>
        <?php elseif ($role === 'dosen'): ?>
            <a class="sidebar-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>"
               href="index.php?page=dashboard&role=dosen"
               <?= $currentPage === 'dashboard' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▦</span>
                <span>Dashboard</span>
            </a>
            <a class="sidebar-link <?= in_array($currentPage, ['jadwal_dosen', 'materi_dosen'], true) ? 'active' : '' ?>"
               href="index.php?page=jadwal_dosen&role=dosen"
               <?= in_array($currentPage, ['jadwal_dosen', 'materi_dosen'], true) ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▣</span>
                <span>Jadwal Mengajar</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'rekap_presensi_dosen' ? 'active' : '' ?>"
               href="index.php?page=rekap_presensi_dosen&role=dosen"
               <?= $currentPage === 'rekap_presensi_dosen' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">✓</span>
                <span>Rekap Presensi</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && in_array($_GET['module'] ?? '', ['krs-approval', 'attendance', 'grades'], true) ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=dosen&module=krs-approval"
               <?= $currentPage === 'akademik_role' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▤</span>
                <span>Akademik Kelas</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'calendar' ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=dosen&module=calendar">
                <span aria-hidden="true">▦</span>
                <span>Kalender Akademik</span>
            </a>
        <?php elseif ($role === 'admin'): ?>
            <a class="sidebar-link <?= in_array($currentPage, ['pengelolaan_kelas', 'tambah_kelas'], true) ? 'active' : '' ?>"
               href="index.php?page=pengelolaan_kelas&role=admin"
               <?= in_array($currentPage, ['pengelolaan_kelas', 'tambah_kelas'], true) ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▦</span>
                <span>Pengelolaan Kelas</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'pengaturan_jadwal' ? 'active' : '' ?>"
               href="index.php?page=pengaturan_jadwal&role=admin"
               <?= $currentPage === 'pengaturan_jadwal' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">◷</span>
                <span>Pengaturan Hari, Jam, dan Ruang</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'penetapan_dosen' ? 'active' : '' ?>"
               href="index.php?page=penetapan_dosen&role=admin"
               <?= $currentPage === 'penetapan_dosen' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">♙</span>
                <span>Penetapan Dosen Pengajar</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'ubah_jadwal' ? 'active' : '' ?>"
               href="index.php?page=ubah_jadwal&role=admin"
               <?= $currentPage === 'ubah_jadwal' ? 'aria-current="page"' : '' ?>>
                <span aria-hidden="true">▤</span>
                <span>Ubah Jadwal</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && in_array($_GET['module'] ?? '', ['master', 'curriculum'], true) ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=admin&module=master">
                <span aria-hidden="true">▥</span>
                <span>Data Master &amp; Kurikulum</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'attendance-report' ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=admin&module=attendance-report">
                <span aria-hidden="true">✓</span>
                <span>Rekap Presensi</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'grade-review' ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=admin&module=grade-review">
                <span aria-hidden="true">▤</span>
                <span>Monitoring Nilai</span>
            </a>
            <a class="sidebar-link <?= $currentPage === 'akademik_role' && ($_GET['module'] ?? '') === 'calendar' ? 'active' : '' ?>"
               href="index.php?page=akademik_role&role=admin&module=calendar">
                <span aria-hidden="true">▦</span>
                <span>Kalender Akademik</span>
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
