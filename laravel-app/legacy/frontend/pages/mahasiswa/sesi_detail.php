<?php

$sessionId = $_GET['session'] ?? '11';
$session = $sessionId === '11' ? [
    'topic' => 'Belum ada topik',
    'plan' => 'Belum ada rencana',
    'realization' => 'Belum ada realisasi',
    'time' => 'Rab, 23 Des 2026, 10:40 - 13:10 WIB',
    'method' => 'Offline - D2',
    'category' => 'Kuliah',
    'lecturer' => 'Dr. Rina Kartika, M.Kom.',
    'material' => 'Materi - Sesi #11 (1)',
    'materialType' => 'Materi',
    'materialAge' => '12 jam yang lalu',
    'materialViews' => 11,
] : null;

?>

<section class="student-session-detail">
    <nav class="student-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php?page=dashboard&role=mahasiswa">Dashboard</a>
        <span>/</span>
        <strong>Informasi Sesi</strong>
    </nav>

    <?php if (!$session): ?>
        <section class="student-session-card student-session-not-found" role="status">
            <h1>Sesi tidak ditemukan</h1>
            <p>Informasi sesi yang dipilih tidak tersedia.</p>
            <a href="index.php?page=dashboard&role=mahasiswa">Kembali ke Dashboard</a>
        </section>
    <?php else: ?>
        <section class="student-session-card" aria-labelledby="studentSessionTitle">
            <header class="student-session-card-heading">
                <h1 id="studentSessionTitle">Informasi Sesi <?= htmlspecialchars($sessionId) ?></h1>
            </header>
            <div class="student-session-information">
                <div class="student-session-summary">
                    <div class="student-session-field">
                        <strong>Topik</strong>
                        <span><?= htmlspecialchars($session['topic']) ?></span>
                    </div>
                    <div class="student-session-field">
                        <strong>Rencana</strong>
                        <span><?= htmlspecialchars($session['plan']) ?></span>
                    </div>
                    <div class="student-session-field">
                        <strong>Realisasi</strong>
                        <span><?= htmlspecialchars($session['realization']) ?></span>
                    </div>
                </div>
                <div class="student-session-metadata">
                    <div class="student-session-field">
                        <strong>Waktu</strong>
                        <span><?= htmlspecialchars($session['time']) ?></span>
                    </div>
                    <div class="student-session-field">
                        <strong>Metode Pembelajaran</strong>
                        <span class="student-session-method"><?= htmlspecialchars($session['method']) ?></span>
                    </div>
                    <div class="student-session-field">
                        <strong>Kategori</strong>
                        <span><?= htmlspecialchars($session['category']) ?></span>
                    </div>
                    <div class="student-session-field">
                        <strong>Pengajar</strong>
                        <span><?= htmlspecialchars($session['lecturer']) ?></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="student-session-card student-session-materials" aria-labelledby="studentMaterialsTitle">
            <header class="student-session-card-heading">
                <h2 id="studentMaterialsTitle">Bahan Pembelajaran</h2>
            </header>
            <article class="student-session-material">
                <span class="student-session-material-icon" aria-hidden="true">▤</span>
                <div class="student-session-material-copy">
                    <strong><?= htmlspecialchars($session['material']) ?></strong>
                    <span><?= htmlspecialchars($session['materialType']) ?></span>
                    <small><?= htmlspecialchars($session['materialAge']) ?></small>
                </div>
                <span class="student-session-material-views"><?= (int) $session['materialViews'] ?> kali dilihat</span>
            </article>
        </section>
    <?php endif; ?>
</section>
