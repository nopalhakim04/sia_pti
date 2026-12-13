<?php

$userRole = auth()->user()->role;

$allowedRoles = ['mahasiswa', 'dosen', 'admin'];

if (!in_array($userRole, $allowedRoles)) {
    abort(403);
}


// ======================================
// ROUTING HALAMAN
// ======================================

$defaultPage = $userRole === 'admin'
    ? 'pengelolaan_kelas'
    : ($userRole === 'mahasiswa' ? 'jadwal_mahasiswa' : 'dashboard');
$page = $_GET['page'] ?? $defaultPage;

$routes = [

    'dashboard' => [
        'title' => 'Dashboard',
        'file' => __DIR__ . '/pages/dashboard.php',
        'roles' => ['dosen', 'mahasiswa']
    ],
    'akademik_role' => [
        'title' => 'Akademik',
        'file' => __DIR__ . '/pages/akademik_role.php',
        'roles' => ['admin', 'dosen', 'mahasiswa']
    ],
    'sesi_detail' => [
        'title' => 'Informasi Sesi',
        'file' => __DIR__ . '/pages/mahasiswa/sesi_detail.php',
        'role' => 'mahasiswa'
    ],

    'jadwal_mahasiswa' => [
        'title' => 'Jadwal Kuliah',
        'file' => __DIR__ . '/pages/mahasiswa/jadwal.php',
        'role' => 'mahasiswa'
    ],

    'krs_mahasiswa' => [
        'title' => 'Kartu Rencana Studi (KRS)',
        'file' => __DIR__ . '/pages/mahasiswa/krs.php',
        'role' => 'mahasiswa'
    ],

    'learning_progress' => [
        'title' => 'Learning Progress',
        'file' => __DIR__ . '/pages/mahasiswa/learning_progress.php',
        'role' => 'mahasiswa'
    ],

    'mengulang' => [
        'title' => 'Mengulang',
        'file' => __DIR__ . '/pages/mahasiswa/mengulang.php',
        'role' => 'mahasiswa'
    ],

    'jadwal_dosen' => [
        'title' => 'Jadwal Mengajar',
        'file' => __DIR__ . '/pages/dosen/jadwal.php',
        'role' => 'dosen'
    ],
    'materi_dosen' => [
        'title' => 'Detail Mata Kuliah',
        'file' => __DIR__ . '/pages/dosen/materi.php',
        'role' => 'dosen'
    ],
    'presensi_manual_dosen' => [
        'title' => 'Absen Manual',
        'file' => __DIR__ . '/pages/dosen/presensi_manual.php',
        'role' => 'dosen'
    ],
    'presensi_qr_dosen' => [
        'title' => 'QR Absen',
        'file' => __DIR__ . '/pages/dosen/presensi_qr.php',
        'role' => 'dosen'
    ],
    'rekap_presensi_dosen' => [
        'title' => 'Rekap Presensi',
        'file' => __DIR__ . '/pages/dosen/rekap_presensi.php',
        'role' => 'dosen'
    ],

    'pengelolaan_kelas' => [
        'title' => 'Pengelolaan Kelas',
        'file' => __DIR__ . '/pages/admin/pengelolaan_kelas.php',
        'role' => 'admin'
    ],

    'tambah_kelas' => [
        'title' => 'Tambah Kelas',
        'file' => __DIR__ . '/pages/admin/tambah_kelas.php',
        'role' => 'admin'
    ],

    'pengaturan_jadwal' => [
        'title' => 'Pengaturan Hari, Jam, dan Ruang',
        'file' => __DIR__ . '/pages/admin/pengaturan_jadwal.php',
        'role' => 'admin'
    ],

    'penetapan_dosen' => [
        'title' => 'Penetapan Dosen Pengajar',
        'file' => __DIR__ . '/pages/admin/penetapan_dosen.php',
        'role' => 'admin'
    ],

    'ubah_jadwal' => [
        'title' => 'Ubah Jadwal',
        'file' => __DIR__ . '/pages/admin/ubah_jadwal.php',
        'role' => 'admin'
    ],

    'akademik' => [
        'title' => 'Akademik',
        'file' => __DIR__ . '/pages/akademik.php',
        'roles' => ['dosen']
    ]

];


// ======================================
// VALIDASI ROUTE
// ======================================

if (!isset($routes[$page])) {
    $page = $defaultPage;
}


// ======================================
// VALIDASI ROLE HALAMAN
// ======================================

if (isset($routes[$page]['role']) && $routes[$page]['role'] !== $userRole) {
    $page = $defaultPage;
}

if (isset($routes[$page]['roles']) && !in_array($userRole, $routes[$page]['roles'], true)) {
    $page = $defaultPage;
}


// ======================================
// DATA HALAMAN
// ======================================

$pageTitle = $routes[$page]['title'];
$pageDescriptions = [
    'pengelolaan_kelas' => 'Kelola kelas berdasarkan mata kuliah yang ditawarkan pada periode akademik aktif.',
    'tambah_kelas' => 'Tambahkan kelas baru berdasarkan mata kuliah yang ditawarkan pada periode akademik aktif.',
    'pengaturan_jadwal' => 'Atur waktu perkuliahan dan ruang kelas untuk membentuk jadwal pada periode akademik aktif.',
    'penetapan_dosen' => 'Kelola dosen pengajar untuk setiap kelas pada periode akademik aktif.',
    'ubah_jadwal' => 'Lakukan perubahan jadwal dan sertakan alasan agar perubahan akademik terdokumentasi.',
    'jadwal_mahasiswa' => 'Periode 2026/1 · 6 mata kuliah · 18 SKS · sesuai KRS yang disetujui 14 Agu 2026.',
    'krs_mahasiswa' => 'Pilih mata kuliah yang akan Anda ambil pada periode akademik aktif.',
    'learning_progress' => 'Pantau perkembangan akademik, kredit, dan capaian nilai Anda.',
    'mengulang' => 'Riwayat perbaikan mata kuliah yang pernah Anda ulang.',
    'jadwal_dosen' => 'Lihat kelas dan jadwal perkuliahan yang Anda ampu pada periode akademik aktif.',
];
$contentTitle = $page === 'ubah_jadwal' ? 'Ubah Jadwal Perkuliahan' : $pageTitle;
$contentDescription = $pageDescriptions[$page] ?? 'Sistem Informasi Akademik Institut Teknologi Indonesia';

$currentPage = $page;

$databaseStorageValues = [];
$databaseStorageError = null;
require_once __DIR__ . '/../backend/includes/database_storage.php';
try {
    $databaseStorageValues = appStorageLoadAll(
        $userRole === 'mahasiswa' ? (int) auth()->id() : null
    );
} catch (Throwable $error) {
    error_log('PostgreSQL connection failed: ' . $error->getMessage());
    $databaseStorageError = 'Koneksi PostgreSQL belum aktif. Data yang belum tersimpan di database masih berada di browser.';
}

// ======================================
// TAMPILKAN LAYOUT
// ======================================

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<div class="app-content">
<main class="main-content">

    <?php if (in_array($userRole, ['dosen', 'admin'], true)): ?>
        <div class="account-header">
            <details class="navbar-user profile-menu" aria-label="Menu profil <?= $userRole === 'admin' ? 'admin' : 'dosen' ?>">
                <summary class="profile-summary">
                    <span class="user-avatar" aria-hidden="true"><?= htmlspecialchars(strtoupper(substr(auth()->user()->name, 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="user-info">
                        <strong><?= htmlspecialchars(auth()->user()->name, ENT_QUOTES, 'UTF-8') ?></strong>
                        <small>Profil <?= $userRole === 'admin' ? 'Admin' : 'Dosen' ?></small>
                    </span>
                    <span class="profile-chevron" aria-hidden="true">⌄</span>
                </summary>
                <div class="profile-menu-content">
                    <p><?= htmlspecialchars(auth()->user()->email, ENT_QUOTES, 'UTF-8') ?></p>
                    <form method="POST" action="<?= htmlspecialchars(route('logout'), ENT_QUOTES, 'UTF-8') ?>">
                        <?= csrf_field() ?>
                        <button type="submit">Keluar</button>
                    </form>
                </div>
            </details>
        </div>
    <?php endif; ?>

    <?php if (!in_array($page, ['jadwal_mahasiswa', 'sesi_detail', 'jadwal_dosen', 'materi_dosen', 'presensi_manual_dosen', 'presensi_qr_dosen', 'rekap_presensi_dosen', 'krs_mahasiswa', 'learning_progress', 'mengulang', 'akademik_role'], true)): ?>
        <div class="content-header">
            <div>
                <h1><?= htmlspecialchars($contentTitle) ?></h1>
                <p><?= htmlspecialchars($contentDescription) ?></p>
            </div>
        </div>
    <?php endif; ?>

    <div class="page-container">

        <?php include $routes[$page]['file']; ?>

    </div>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>