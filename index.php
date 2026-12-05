<?php

// ======================================
// ROLE USER (SEMENTARA UNTUK TESTING)
// ======================================

$userRole = $_GET['role'] ?? 'mahasiswa';

$allowedRoles = ['mahasiswa', 'dosen', 'admin'];

if (!in_array($userRole, $allowedRoles)) {
    $userRole = 'mahasiswa';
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
        'file' => 'pages/dashboard.php',
        'roles' => ['dosen', 'mahasiswa']
    ],
    'akademik_role' => [
        'title' => 'Akademik',
        'file' => 'pages/akademik_role.php',
        'roles' => ['admin', 'dosen', 'mahasiswa']
    ],
    'sesi_detail' => [
        'title' => 'Informasi Sesi',
        'file' => 'pages/mahasiswa/sesi_detail.php',
        'role' => 'mahasiswa'
    ],

    'jadwal_mahasiswa' => [
        'title' => 'Jadwal Kuliah',
        'file' => 'pages/mahasiswa/jadwal.php',
        'role' => 'mahasiswa'
    ],

    'krs_mahasiswa' => [
        'title' => 'Kartu Rencana Studi (KRS)',
        'file' => 'pages/mahasiswa/krs.php',
        'role' => 'mahasiswa'
    ],

    'learning_progress' => [
        'title' => 'Learning Progress',
        'file' => 'pages/mahasiswa/learning_progress.php',
        'role' => 'mahasiswa'
    ],

    'mengulang' => [
        'title' => 'Mengulang',
        'file' => 'pages/mahasiswa/mengulang.php',
        'role' => 'mahasiswa'
    ],

    'jadwal_dosen' => [
        'title' => 'Jadwal Mengajar',
        'file' => 'pages/dosen/jadwal.php',
        'role' => 'dosen'
    ],
    'materi_dosen' => [
        'title' => 'Materi Mata Kuliah',
        'file' => 'pages/dosen/materi.php',
        'role' => 'dosen'
    ],
    'presensi_manual_dosen' => [
        'title' => 'Absen Manual',
        'file' => 'pages/dosen/presensi_manual.php',
        'role' => 'dosen'
    ],
    'presensi_qr_dosen' => [
        'title' => 'QR Absen',
        'file' => 'pages/dosen/presensi_qr.php',
        'role' => 'dosen'
    ],
    'rekap_presensi_dosen' => [
        'title' => 'Rekap Presensi',
        'file' => 'pages/dosen/rekap_presensi.php',
        'role' => 'dosen'
    ],

    'pengelolaan_kelas' => [
        'title' => 'Pengelolaan Kelas',
        'file' => 'pages/admin/pengelolaan_kelas.php',
        'role' => 'admin'
    ],

    'tambah_kelas' => [
        'title' => 'Tambah Kelas',
        'file' => 'pages/admin/tambah_kelas.php',
        'role' => 'admin'
    ],

    'pengaturan_jadwal' => [
        'title' => 'Pengaturan Hari, Jam, dan Ruang',
        'file' => 'pages/admin/pengaturan_jadwal.php',
        'role' => 'admin'
    ],

    'penetapan_dosen' => [
        'title' => 'Penetapan Dosen Pengajar',
        'file' => 'pages/admin/penetapan_dosen.php',
        'role' => 'admin'
    ],

    'ubah_jadwal' => [
        'title' => 'Ubah Jadwal',
        'file' => 'pages/admin/ubah_jadwal.php',
        'role' => 'admin'
    ],

    'akademik' => [
        'title' => 'Akademik',
        'file' => 'pages/akademik.php',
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


// ======================================
// TAMPILKAN LAYOUT
// ======================================

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="app-content">
<main class="main-content">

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
include 'includes/footer.php';
?>