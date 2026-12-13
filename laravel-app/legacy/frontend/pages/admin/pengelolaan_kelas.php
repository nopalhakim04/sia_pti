<?php

$kelas = [
    [
        'matkul' => 'Basis Data',
        'program' => 'Teknik Informatika',
        'kode' => 'IF203',
        'kelas' => 'A',
        'dosen' => 'Dr. Andi Pratama, M.Kom.',
        'kapasitas' => 30,
        'status' => 'Belum dijadwalkan',
        'aksi' => 'Lihat',
    ],
    [
        'matkul' => 'Basis Data',
        'program' => 'Teknik Informatika',
        'kode' => 'IF203',
        'kelas' => 'B',
        'dosen' => 'Belum ditetapkan',
        'kapasitas' => 25,
        'status' => 'Belum ditetapkan',
        'aksi' => 'Ubah',
    ],
    [
        'matkul' => 'Pemrograman Web',
        'program' => 'Teknik Informatika',
        'kode' => 'IF201',
        'kelas' => 'A',
        'dosen' => 'Dr. Rina Kartika, M.Kom.',
        'kapasitas' => 30,
        'status' => 'Sudah dijadwalkan',
        'aksi' => 'Ubah',
    ],
    [
        'matkul' => 'Rekayasa Perangkat Lunak',
        'program' => 'Teknik Informatika',
        'kode' => 'IF207',
        'kelas' => 'A',
        'dosen' => 'Ir. Bambang Setiawan, M.Kom.',
        'kapasitas' => 28,
        'status' => 'Belum dijadwalkan',
        'aksi' => 'Ubah',
    ],
];

$berhasilDitambahkan = isset($_GET['added']) && $_GET['added'] === '1';

?>

<section class="admin-module class-management">
    <div class="admin-breadcrumb">
        <span>Beranda</span><span>/</span><span>Akademik</span><span>/</span><strong>Pengelolaan Kelas</strong>
    </div>

    <?php if ($berhasilDitambahkan): ?>
        <div class="admin-toast success-toast" role="status">
            <span class="toast-icon">✓</span>
            <div>
                <strong>Kelas berhasil ditambahkan</strong>
                <span>Kelas baru siap untuk proses penjadwalan.</span>
            </div>
        </div>
    <?php endif; ?>

    <div class="admin-stat-grid">
        <article class="admin-stat-card">
            <span class="stat-symbol blue-symbol">▤</span>
            <div><small>Total Kelas</small><strong id="classTotalCount">24</strong></div>
        </article>
        <article class="admin-stat-card">
            <span class="stat-symbol green-symbol">♙</span>
            <div><small>Sudah memiliki dosen</small><strong id="classAssignedCount">18</strong></div>
        </article>
        <article class="admin-stat-card">
            <span class="stat-symbol orange-symbol">◷</span>
            <div><small>Belum ditetapkan</small><strong>6</strong></div>
        </article>
    </div>

    <div class="admin-toolbar">
        <label class="admin-search">
            <span aria-hidden="true">⌕</span>
            <input id="classSearch" type="search" placeholder="Cari mata kuliah atau kode kelas...">
        </label>
        <select id="programFilter" aria-label="Filter program studi">
            <option value="">Semua Program Studi</option>
            <option>Teknik Informatika</option>
        </select>
        <select id="classStatusFilter" aria-label="Filter status kelas">
            <option value="">Semua Status</option>
            <option>Belum ditetapkan</option>
            <option>Belum dijadwalkan</option>
            <option>Sudah dijadwalkan</option>
        </select>
        <a class="admin-button primary-button add-class-button" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'tambah_kelas', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>">
            <span aria-hidden="true">+</span> Tambah Kelas
        </a>
    </div>

    <section class="admin-panel class-table-panel">
        <header class="admin-panel-heading">
            <div>
                <h2>Daftar Kelas</h2>
                <p>Daftar kelas yang dibuat dari mata kuliah yang ditawarkan.</p>
            </div>
            <span class="period-pill">Periode 2026/1</span>
        </header>

        <?php if ($berhasilDitambahkan): ?>
            <div class="inline-success">
                <span>✓</span>
                Kelas baru berhasil ditambahkan dan siap dikelola.
            </div>
        <?php endif; ?>

        <div class="admin-table-scroll">
            <table class="admin-table" id="classTable">
                <thead>
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>Kode MK</th>
                        <th>Kelas</th>
                        <th>Dosen Pengajar</th>
                        <th>Kapasitas</th>
                        <th>Periode Akademik</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kelas as $item): ?>
                        <?php
                        $statusClass = $item['status'] === 'Sudah dijadwalkan'
                            ? 'status-green'
                            : ($item['status'] === 'Belum ditetapkan' ? 'status-orange' : 'status-blue');
                        ?>
                        <tr data-program="<?= htmlspecialchars($item['program']) ?>" data-status="<?= htmlspecialchars($item['status']) ?>">
                            <td><strong><?= htmlspecialchars($item['matkul']) ?></strong><small><?= htmlspecialchars($item['program']) ?></small></td>
                            <td><?= htmlspecialchars($item['kode']) ?></td>
                            <td><?= htmlspecialchars($item['kelas']) ?></td>
                            <td><?= htmlspecialchars($item['dosen']) ?></td>
                            <td><?= (int) $item['kapasitas'] ?> mhs</td>
                            <td>2026/1</td>
                            <td><span class="status-pill <?= $statusClass ?>"><?= htmlspecialchars($item['status']) ?></span></td>
                            <td><a class="table-action" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'penetapan_dosen', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['aksi']) ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <footer class="admin-table-footer">
            <span id="classListCount" data-count-label="kelas">Menampilkan 4 kelas tersedia</span>
            <nav class="pagination" data-table-pagination="classTable" data-page-size="2" aria-label="Halaman daftar kelas"></nav>
        </footer>
    </section>

    <p class="admin-footnote">Status “Belum dijadwalkan” menunjukkan kelas tersedia untuk tahap pengaturan jadwal berikutnya.</p>
</section>
