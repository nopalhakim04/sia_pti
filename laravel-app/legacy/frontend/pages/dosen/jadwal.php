<?php

require __DIR__ . '/../../includes/dosen_jadwal_data.php';

$totalJadwal = count($jadwal);
$totalTerverifikasi = count(array_filter($jadwal, function ($item) {
    return $item['status'] === 'Sesuai pengampu';
}));

?>

<section class="lecturer-schedule-module">
    <nav class="lecturer-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php?page=dashboard&role=dosen">Beranda</a>
        <span>/</span>
        <a href="#">Akademik</a>
        <span>/</span>
        <strong>Jadwal Mengajar</strong>
    </nav>

    <header class="lecturer-page-heading">
        <h1>Jadwal Mengajar</h1>
        <p>Lihat kelas dan jadwal perkuliahan yang Anda ampu pada periode akademik aktif.</p>
    </header>

    <div class="lecturer-stat-grid">
        <article class="lecturer-stat-card">
            <span class="lecturer-stat-icon icon-blue">▣</span>
            <div>
                <span>Kelas Diampu</span>
                <strong><?= $totalJadwal ?></strong>
            </div>
        </article>
        <article class="lecturer-stat-card">
            <span class="lecturer-stat-icon icon-green">♙</span>
            <div>
                <span>Total Pertemuan</span>
                <strong><?= $totalJadwal ?></strong>
            </div>
        </article>
        <article class="lecturer-stat-card">
            <span class="lecturer-stat-icon icon-orange">◎</span>
            <div>
                <span>Data Terverifikasi</span>
                <strong><?= $totalTerverifikasi ?>/<?= $totalJadwal ?></strong>
            </div>
        </article>
    </div>

    <div class="lecturer-schedule-card">
        <div class="lecturer-card-heading">
            <div>
                <h2>Daftar Jadwal Mengajar</h2>
                <p>Jadwal kelas dan mata kuliah yang ditugaskan kepada Anda.</p>
            </div>
            <span class="lecturer-period">2026/2027 - Ganjil</span>
        </div>

        <div class="lecturer-toolbar">
            <label class="lecturer-search">
                <span aria-hidden="true">⌕</span>
                <input id="lecturerScheduleSearch" type="search" placeholder="Cari mata kuliah atau kelas...">
            </label>
            <select id="lecturerClassFilter" aria-label="Filter kelas">
                <option value="">Semua Kelas</option>
                <?php foreach ($jadwal as $item): ?>
                    <option value="<?= htmlspecialchars($item['id_kelas']) ?>">
                        <?= htmlspecialchars($item['kelas'] . ' — ' . $item['matkul']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select id="lecturerStatusFilter" aria-label="Filter status">
                <option value="">Semua Status</option>
                <option value="Sesuai pengampu">Sesuai Pengampu</option>
                <option value="Perlu verifikasi">Perlu Verifikasi</option>
            </select>
            <button type="button" class="lecturer-print-button" id="lecturerPrintButton" onclick="window.print()">▧&nbsp; Cetak Jadwal</button>
        </div>

        <div class="lecturer-table-wrapper" id="lecturerTableWrapper">
            <table class="lecturer-schedule-table" id="jadwalTable">
                <thead>
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Ruangan</th>
                        <th>Status Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jadwal as $item): ?>
                        <tr data-class="<?= htmlspecialchars($item['id_kelas']) ?>" data-status="<?= htmlspecialchars($item['status']) ?>">
                            <td>
                                <a class="lecturer-course-link"
                                   href="<?= htmlspecialchars(route('legacy.home', ['page' => 'materi_dosen', 'role' => 'dosen', 'kelas' => $item['id_kelas']]), ENT_QUOTES, 'UTF-8') ?>"
                                   aria-label="Lihat detail <?= htmlspecialchars($item['matkul'], ENT_QUOTES, 'UTF-8') ?> kelas <?= htmlspecialchars($item['kelas'], ENT_QUOTES, 'UTF-8') ?>">
                                    <strong><?= htmlspecialchars($item['matkul']) ?></strong>
                                </a>
                                <small>ID kelas: <?= htmlspecialchars($item['id_kelas']) ?></small>
                            </td>
                            <td><span class="lecturer-class-badge"><?= htmlspecialchars($item['kelas']) ?></span></td>
                            <td><strong><?= htmlspecialchars($item['hari']) ?></strong></td>
                            <td><?= htmlspecialchars($item['waktu']) ?></td>
                            <td><?= htmlspecialchars($item['ruang']) ?></td>
                            <td>
                                <span class="lecturer-status <?= $item['status'] === 'Perlu verifikasi' ? 'status-needs-verification' : '' ?>">
                                    <?= htmlspecialchars($item['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="lecturer-empty-state hidden" id="lecturerEmptyState" role="status">
                <strong>Jadwal Tidak Ditemukan</strong>
                <p>Ubah kata kunci atau filter untuk melihat jadwal lainnya.</p>
            </div>
        </div>
        <p class="lecturer-table-footer" id="lecturerTableFooter">
            Menampilkan <strong id="lecturerVisibleCount"><?= $totalJadwal ?></strong> dari
            <strong id="lecturerTotalCount"><?= $totalJadwal ?></strong> jadwal
        </p>
    </div>
</section>