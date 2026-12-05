<?php

$role = $userRole ?? 'mahasiswa';
$lecturerTodaySchedule = [];

if ($role === 'mahasiswa') {
    $todaySchedule = [
        [
            'code' => 'IF207',
            'course' => 'Rekayasa Perangkat Lunak',
            'class' => 'TI-5A',
            'time' => '08:00 - 10:30',
            'room' => 'Offline - D2',
            'session' => 'Pertemuan ke-9 · UTS',
        ],
        [
            'code' => 'IF201',
            'course' => 'Pemrograman Web',
            'class' => 'TI-5A',
            'time' => '13:30 - 15:10',
            'room' => 'Offline - D6',
            'session' => 'Pertemuan ke-9 · UTS',
        ],
    ];
    $totalTuition = 63713200;
    $paidTuition = 61313200;
    $remainingTuition = $totalTuition - $paidTuition;
    $paymentProgress = round(($paidTuition / $totalTuition) * 100, 1);
}

if ($role === 'dosen') {
    require __DIR__ . '/../includes/dosen_jadwal_data.php';
    $today = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
    $weekdayNames = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    $monthNames = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $todayName = $weekdayNames[(int) $today->format('N')];
    $todayLabel = $todayName . ', ' . $today->format('j') . ' ' . $monthNames[(int) $today->format('n')] . ' ' . $today->format('Y');
    $lecturerTodaySchedule = array_values(array_filter($jadwal, function ($item) use ($todayName) {
        return $item['hari'] === $todayName;
    }));
}

?>

<section class="dashboard">

    <div class="welcome-card">

        <h2>
            Terus Terang <?= ucfirst($role) ?>!
        </h2>

        <p>
            Selamat datang di Sistem Informasi Akademik
            Institut Teknologi Indonesia.
        </p>

    </div>

    <?php if ($role === 'mahasiswa'): ?>
        <section class="student-today-schedule" aria-labelledby="todayScheduleTitle">
            <header class="student-today-heading">
                <div>
                    <span>Jadwal Hari Ini</span>
                    <strong id="todayScheduleTitle">Sabtu, 21 November 2026</strong>
                </div>
                <a href="index.php?page=jadwal_mahasiswa&role=mahasiswa">Jadwal</a>
            </header>
            <div class="student-today-list">
                <?php foreach ($todaySchedule as $class): ?>
                    <article class="student-today-class" data-course-code="<?= htmlspecialchars($class['code']) ?>">
                        <div class="student-today-class-heading">
                            <h3><?= htmlspecialchars($class['course']) ?></h3>
                            <span><?= htmlspecialchars($class['room']) ?></span>
                        </div>
                        <p class="student-today-meta">
                            <span><?= htmlspecialchars($class['class']) ?></span>
                            <span><?= htmlspecialchars($class['time']) ?></span>
                        </p>
                        <div class="student-today-footer">
                            <span><?= htmlspecialchars($class['session']) ?></span>
                            <a href="index.php?page=sesi_detail&role=mahasiswa&session=11">Lihat Detail</a>
                        </div>
                    </article>
                <?php endforeach; ?>
                <p class="student-today-empty hidden" id="todayScheduleEmpty">
                    Tidak ada jadwal hari ini dari mata kuliah KRS Anda.
                </p>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($role === 'dosen'): ?>
        <section class="lecturer-today-schedule" aria-labelledby="lecturerTodayTitle">
            <header class="lecturer-today-heading">
                <div>
                    <span>Jadwal Mengajar Hari Ini</span>
                    <strong id="lecturerTodayTitle"><?= htmlspecialchars($todayLabel) ?></strong>
                </div>
                <a href="index.php?page=jadwal_dosen&role=dosen">Semua Jadwal</a>
            </header>
            <?php if (!$lecturerTodaySchedule): ?>
                <p class="lecturer-today-empty">Tidak ada jadwal mengajar hari ini.</p>
            <?php else: ?>
                <div class="lecturer-today-list">
                    <?php foreach ($lecturerTodaySchedule as $class): ?>
                        <article class="lecturer-today-class">
                            <div class="lecturer-today-class-heading">
                                <a href="index.php?page=materi_dosen&role=dosen&kelas=<?= rawurlencode($class['id_kelas']) ?>">
                                    <?= htmlspecialchars($class['matkul']) ?>
                                </a>
                                <div
                                    class="lecturer-today-actions"
                                    data-lecturer-session
                                    data-session-key="<?= htmlspecialchars($today->format('Y-m-d') . '-' . $class['id_kelas'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-room="<?= htmlspecialchars($class['ruang'], ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="lecturer-today-action-row">
                                        <select class="lecturer-session-mode" id="lecturerMode<?= htmlspecialchars($class['id_kelas']) ?>" aria-label="Mode perkuliahan <?= htmlspecialchars($class['matkul']) ?>">
                                            <option value="offline">Offline</option>
                                            <option value="online">Online</option>
                                        </select>
                                        <span class="lecturer-session-room"><?= htmlspecialchars($class['ruang']) ?></span>
                                    </div>
                                    <div class="lecturer-session-action-row">
                                        <span class="lecturer-session-state" role="status">Belum dimulai</span>
                                        <button class="lecturer-session-button start-session" type="button">Mulai Sesi</button>
                                        <button class="lecturer-session-button end-session hidden" type="button">Akhiri Sesi</button>
                                    </div>
                                </div>
                            </div>
                            <p>
                                <span><?= htmlspecialchars($class['kelas']) ?></span>
                                <span><?= htmlspecialchars($class['waktu']) ?></span>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if ($role !== 'mahasiswa'): ?>
    <div class="stats-grid">

        <div class="stat-card">

            <div class="stat-icon blue">
                📚
            </div>

            <div>
                <p>Total Mata Kuliah</p>
                <h2>8</h2>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon green">
                📅
            </div>

            <div>
                <p>Jadwal Hari Ini</p>
                <h2><?= count($lecturerTodaySchedule ?? []) ?></h2>
            </div>

        </div>


<!--    <div class="stat-card">

            <div class="stat-icon orange">
                👨‍🏫
            </div>

            <div>
                <p>Total Dosen</p>
                <h2>85</h2>
            </div>

        </div>
    -->

        <div class="stat-card lecturer-participant-card">

            <div class="stat-icon purple">
                🎓
            </div>

            <div class="lecturer-participant-stat">
                <p>Peserta per Mata Kuliah Hari Ini</p>
                <?php if (!$lecturerTodaySchedule): ?>
                    <small>Tidak ada mata kuliah hari ini.</small>
                <?php else: ?>
                    <div class="lecturer-participant-list">
                        <?php foreach ($lecturerTodaySchedule as $class): ?>
                            <div>
                                <span><?= htmlspecialchars($class['matkul']) ?></span>
                                <strong><?= number_format((int) $class['mahasiswa']) ?> peserta</strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>
    <?php endif; ?>

    <div class="content-grid">

        <div class="card">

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

        </div>


        <?php if ($role === 'mahasiswa'): ?>
            <section class="card student-billing-card" aria-labelledby="studentBillingTitle">
                <div class="card-header">
                    <h3 id="studentBillingTitle">Total Tagihan</h3>
                </div>
                <div class="student-billing-amount">
                    <strong>Rp <?= number_format($remainingTuition, 0, ',', '.') ?></strong>
                    <details>
                        <summary>Lihat Rincian</summary>
                        <div class="student-billing-breakdown">
                            <p>Total biaya: <strong>Rp <?= number_format($totalTuition, 0, ',', '.') ?></strong></p>
                            <p>Sudah dibayar: <strong>Rp <?= number_format($paidTuition, 0, ',', '.') ?></strong></p>
                            <p>Sisa tagihan: <strong>Rp <?= number_format($remainingTuition, 0, ',', '.') ?></strong></p>
                        </div>
                    </details>
                </div>
                <div class="student-billing-progress" role="progressbar"
                     aria-label="Pembayaran biaya kuliah"
                     aria-valuenow="<?= $paymentProgress ?>"
                     aria-valuemin="0"
                     aria-valuemax="100">
                    <span style="width: <?= number_format($paymentProgress, 1, '.', '') ?>%"></span>
                </div>
                <p class="student-billing-caption">
                    Kamu sudah membayar Rp <?= number_format($paidTuition, 0, ',', '.') ?>
                    dari Rp <?= number_format($totalTuition, 0, ',', '.') ?>.
                </p>
            </section>
        <?php else: ?>
        <div class="card">
            <div class="card-header">
                <h3>Menu Cepat</h3>
            </div>
            <div class="quick-menu">
                <?php if ($role === 'dosen'): ?>
                    <a href="index.php?page=jadwal_dosen&role=dosen"
                       class="quick-menu-item">
                        <span>📚</span>
                        <div>
                            <strong>Jadwal Mengajar</strong>
                            <small>Lihat jadwal mengajar</small>
                        </div>
                    </a>
                    <a href="index.php?page=akademik&role=<?= $role ?>"
                       class="quick-menu-item">
                        <span>🎓</span>
                        <div>
                            <strong>Akademik</strong>
                            <small>Informasi akademik</small>
                        </div>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

</section>