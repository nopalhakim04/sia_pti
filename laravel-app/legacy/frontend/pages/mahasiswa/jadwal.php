<?php

$allowedStates = ['default', 'changed', 'loading', 'unpublished', 'pending'];
$state = $_GET['state'] ?? 'default';

if (!in_array($state, $allowedStates, true)) {
    $state = 'default';
}

$requestedView = $_GET['view'] ?? 'week';
$view = in_array($requestedView, ['week', 'list', 'announcements'], true) ? $requestedView : 'week';
$today = \Carbon\Carbon::today('Asia/Jakarta');
$currentWeek = $today->modify('monday this week');
$requestedWeek = isset($_GET['week']) && is_string($_GET['week']) ? $_GET['week'] : '';
$week = $state === 'changed' ? '2026-11-09' : $requestedWeek;
$requestedWeekStart = DateTime::createFromFormat('!Y-m-d', $week);
$weekErrors = DateTime::getLastErrors();

if (
    !$requestedWeekStart
    || ($weekErrors && ($weekErrors['warning_count'] > 0 || $weekErrors['error_count'] > 0))
    || $requestedWeekStart->format('Y-m-d') !== $week
    || $requestedWeekStart->format('N') !== '1'
) {
    $week = $currentWeek->format('Y-m-d');
}

$isChangedWeek = $week === '2026-11-09';
$weekStart = DateTime::createFromFormat('!Y-m-d', $week, new DateTimeZone('Asia/Jakarta'));
$weekEnd = clone $weekStart;
$weekEnd->modify('+6 days');
$monthNames = [
    'Jan' => 'Jan',
    'Feb' => 'Feb',
    'Mar' => 'Mar',
    'Apr' => 'Apr',
    'May' => 'Mei',
    'Jun' => 'Jun',
    'Jul' => 'Jul',
    'Aug' => 'Agu',
    'Sep' => 'Sep',
    'Oct' => 'Okt',
    'Nov' => 'Nov',
    'Dec' => 'Des',
];
$weekLabel = $weekStart->format('n') === $weekEnd->format('n')
    ? $weekStart->format('j') . '–' . $weekEnd->format('j') . ' ' . ($monthNames[$weekEnd->format('M')] ?? $weekEnd->format('M')) . ' ' . $weekEnd->format('Y')
    : $weekStart->format('j') . ' ' . ($monthNames[$weekStart->format('M')] ?? $weekStart->format('M')) . '–' . $weekEnd->format('j') . ' ' . ($monthNames[$weekEnd->format('M')] ?? $weekEnd->format('M')) . ' ' . $weekEnd->format('Y');
$weekDates = [];

for ($dayOffset = 0; $dayOffset < 7; $dayOffset++) {
    $date = clone $weekStart;
    $date->modify('+' . $dayOffset . ' days');
    $weekDates[] = [
        'day' => $date->format('j'),
        'month' => $monthNames[$date->format('M')] ?? $date->format('M'),
        'year' => $date->format('Y'),
        'iso' => $date->format('Y-m-d'),
    ];
}

$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
$schedule = [
    [
        'day' => 0,
        'start' => '07:30',
        'end' => '10:00',
        'code' => 'IF201',
        'course' => 'Pemrograman Web',
        'room' => 'R. 204',
        'lecturer' => 'Dr. Rina Kartika, M.Kom.',
        'tone' => 'blue',
        'changed' => false,
        'changeType' => '',
    ],
    [
        'day' => 0,
        'start' => '13:00',
        'end' => '15:00',
        'code' => 'IF203',
        'course' => 'Basis Data',
        'room' => 'Lab. Komputer 2',
        'lecturer' => 'Agus Prasetyo, S.T., M.T.',
        'tone' => 'green',
        'changed' => false,
        'changeType' => '',
    ],
    [
        'day' => 1,
        'start' => '08:00',
        'end' => '10:00',
        'code' => 'IF204',
        'course' => 'Jaringan Komputer',
        'room' => 'R. 206',
        'lecturer' => 'Yusuf Maulana, S.T., M.Kom.',
        'tone' => 'teal',
        'changed' => false,
        'changeType' => '',
    ],
    [
        'day' => 2,
        'start' => '10:20',
        'end' => '12:00',
        'code' => 'IF205',
        'course' => 'Interaksi Manusia dan Komputer',
        'room' => 'R. 301',
        'lecturer' => 'Nur Aini Lubis, S.Kom., M.Sc.',
        'tone' => 'pink',
        'changed' => false,
        'changeType' => '',
    ],
    [
        'day' => 3,
        'start' => '08:00',
        'end' => '10:30',
        'code' => 'IF207',
        'course' => 'Rekayasa Perangkat Lunak',
        'room' => 'R. 206',
        'lecturer' => 'Ir. Bambang Setiawan, M.Kom.',
        'tone' => 'orange',
        'changed' => false,
        'changeType' => '',
    ],
    [
        'day' => 4,
        'start' => '08:00',
        'end' => '10:00',
        'code' => 'IF211',
        'course' => 'Statistika',
        'room' => 'R. 103',
        'lecturer' => 'Dwi Kurniasari, S.Si., M.Stat.',
        'tone' => 'purple',
        'changed' => false,
        'changeType' => '',
    ],
];

$announcements = [
    [
        'date' => '10 Nov 2026, 09:15',
        'author' => 'jungpoho, M.Kom.',
        'category' => 'Akademik',
        'title' => 'Informasi Pelaksanaan Ujian Tengah Semester',
        'content' => 'Mahasiswa diharapkan memeriksa jadwal dan ruang ujian melalui halaman Jadwal Kuliah. Pastikan telah menyelesaikan persyaratan administrasi sebelum mengikuti ujian.',
    ],
    [
        'date' => '6 Nov 2026, 13:30',
        'author' => 'Dr. Rina Kemerdekaan, M.Kom.',
        'category' => 'Perkuliahan',
        'title' => 'Perubahan Ruang Kuliah Pemrograman Web',
        'content' => 'Pertemuan Pemrograman Web pekan ini dilaksanakan di ruang R. 302. Waktu perkuliahan tetap sesuai jadwal.',
    ],
    [
        'date' => '2 Nov 2026, 08:00',
        'author' => 'Putri Tanjoeng',
        'category' => 'Administrasi',
        'title' => 'Pengingat Pengisian Kartu Rencana Studi',
        'content' => 'Silakan memastikan mata kuliah yang tercantum pada KRS sesuai dengan rencana studi dan jadwal perkuliahan Anda.',
    ],
];

if ($isChangedWeek) {
    $schedule[0]['start'] = '07:30';
    $schedule[0]['end'] = '10:30';
    $schedule[0]['room'] = 'R. 302';
    $schedule[0]['changed'] = true;
    $schedule[0]['changeType'] = 'Ruang berubah';
    $schedule[5]['start'] = '13:00';
    $schedule[5]['end'] = '15:00';
    $schedule[5]['changed'] = true;
    $schedule[5]['changeType'] = 'Waktu berubah';
}

$classesByDay = array_fill(0, count($days), []);

foreach ($schedule as $class) {
    $startParts = explode(':', $class['start']);
    $endParts = explode(':', $class['end']);
    $startMinutes = ((int) $startParts[0] - 7) * 60 + (int) $startParts[1];
    $endMinutes = ((int) $endParts[0] - 7) * 60 + (int) $endParts[1];
    $class['top'] = ($startMinutes / 60) * 48;
    $class['height'] = (($endMinutes - $startMinutes) / 60) * 48;
    $classesByDay[$class['day']][] = $class;
}

$baseQuery = route('legacy.home', ['page' => 'jadwal_mahasiswa', 'role' => 'mahasiswa']);
$previousWeek = clone $weekStart;
$previousWeek->modify('-7 days');
$nextWeek = clone $weekStart;
$nextWeek->modify('+7 days');
$previousWeekUrl = $baseQuery . '&week=' . $previousWeek->format('Y-m-d') . '&view=' . $view;
$nextWeekUrl = $baseQuery . '&week=' . $nextWeek->format('Y-m-d') . '&view=' . $view;
$thisWeekUrl = $baseQuery . '&week=' . $currentWeek->format('Y-m-d') . '&view=' . $view;
$weekViewUrl = $baseQuery . '&week=' . $week . '&view=week';
$listViewUrl = $baseQuery . '&week=' . $week . '&view=list';
$announcementsViewUrl = $baseQuery . '&week=' . $week . '&view=announcements';

?>

<section class="student-schedule-module state-<?= htmlspecialchars($state) ?>">
    <div class="student-breadcrumb"><span>Beranda</span><span>/</span><strong>Jadwal</strong></div>
    <header class="student-page-heading">
        <h1>Jadwal Kuliah</h1>
        <p>
            <?php if ($view === 'announcements'): ?>
                Informasi akademik dan perkuliahan terbaru
            <?php elseif ($state === 'pending'): ?>
                Periode 2026/1 · Teknik Informatika
            <?php else: ?>
                Periode 2026/1 · 6 mata kuliah · 18 SKS · sesuai KRS yang disetujui 14 Agu 2026
            <?php endif; ?>
        </p>
    </header>

    <?php if ($view !== 'announcements' && ($state === 'changed' || ($state === 'default' && $isChangedWeek))): ?>
        <aside class="student-changes-notice" role="status">
            <span class="student-notice-icon">!</span>
            <div>
                <strong>Ada 2 perubahan jadwal pekan ini</strong>
                <p>Senin, 9 Nov: Pemrograman Web pindah dari R. 204 ke R. 302 (ruang dipakai kelas susulan).</p>
                <p>Statistika pindah dari Sabtu, 14 Nov 08.00 ke Jumat, 13 Nov 13.00 (dosen bertugas di luar kampus).</p>
            </div>
        </aside>
    <?php endif; ?>

    <div class="student-schedule-toolbar <?= $view === 'announcements' ? 'is-announcements' : '' ?>">
        <nav class="student-view-tabs" aria-label="Tampilan jadwal">
            <a class="<?= $view === 'week' ? 'active' : '' ?>" href="<?= htmlspecialchars($weekViewUrl) ?>" <?= $view === 'week' ? 'aria-current="page"' : '' ?>>Pekan</a>
            <a class="<?= $view === 'list' ? 'active' : '' ?>" href="<?= htmlspecialchars($listViewUrl) ?>" <?= $view === 'list' ? 'aria-current="page"' : '' ?>>Daftar</a>
            <a class="<?= $view === 'announcements' ? 'active' : '' ?>" href="<?= htmlspecialchars($announcementsViewUrl) ?>" <?= $view === 'announcements' ? 'aria-current="page"' : '' ?>>Pengumuman</a>
        </nav>
        <?php if ($view !== 'announcements'): ?>
            <div class="student-week-navigation">
            <a href="<?= htmlspecialchars($previousWeekUrl) ?>" aria-label="Pekan sebelumnya">‹</a>
            <strong><?= htmlspecialchars($weekLabel) ?></strong>
            <a href="<?= htmlspecialchars($nextWeekUrl) ?>" aria-label="Pekan berikutnya">›</a>
            <a class="this-week-button" href="<?= htmlspecialchars($thisWeekUrl) ?>">Pekan ini</a>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($view === 'announcements'): ?>
        <section class="student-announcements" aria-labelledby="studentAnnouncementsHeading">
            <header class="student-announcements-heading">
                <div>
                    <h2 id="studentAnnouncementsHeading">Daftar Pengumuman</h2>
                    <p>Informasi akademik dan perkuliahan untuk mahasiswa.</p>
                </div>
            </header>
            <div class="student-announcements-tools">
                <label class="student-announcements-filter">
                    <span class="sr-only">Filter kategori pengumuman</span>
                    <select id="studentAnnouncementCategory">
                        <option value="">-- Semua --</option>
                        <option value="Akademik">Akademik</option>
                        <option value="Perkuliahan">Perkuliahan</option>
                        <option value="Administrasi">Administrasi</option>
                    </select>
                </label>
                <label class="student-announcements-search">
                    <span class="sr-only">Cari pengumuman</span>
                    <input type="search" id="studentAnnouncementSearch" placeholder="Cari Pengumuman">
                </label>
                <button class="student-announcements-reset" id="studentAnnouncementReset" type="button" aria-label="Reset pencarian dan filter">↻</button>
            </div>
            <div class="student-announcements-table-wrap">
                <table class="student-announcements-table" id="studentAnnouncementsTable">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($announcements as $index => $announcement): ?>
                            <tr data-category="<?= htmlspecialchars($announcement['category']) ?>">
                                <td><?= htmlspecialchars($announcement['date']) ?></td>
                                <td><?= htmlspecialchars($announcement['author']) ?></td>
                                <td><?= htmlspecialchars($announcement['title']) ?></td>
                                <td><span class="student-announcement-category"><?= htmlspecialchars($announcement['category']) ?></span></td>
                                <td>
                                    <button
                                        type="button"
                                        class="student-announcement-view"
                                        data-announcement-index="<?= $index ?>"
                                        aria-label="Lihat pengumuman: <?= htmlspecialchars($announcement['title']) ?>">Lihat</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="student-announcements-empty hidden" id="studentAnnouncementsEmpty">
                            <td colspan="5">Tidak ada pengumuman yang sesuai dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <footer class="student-announcements-footer">
                <p class="student-announcements-count" id="studentAnnouncementsCount" aria-live="polite"></p>
                <nav class="student-announcements-pagination" id="studentAnnouncementsPagination" aria-label="Halaman daftar pengumuman"></nav>
            </footer>
        </section>
        <div class="student-announcement-modal hidden" id="studentAnnouncementModal" role="dialog" aria-modal="true" aria-labelledby="studentAnnouncementModalTitle">
            <div class="student-announcement-modal-panel">
                <button class="student-announcement-modal-close" id="studentAnnouncementModalClose" type="button" aria-label="Tutup pengumuman">×</button>
                <span class="student-announcement-category" id="studentAnnouncementModalCategory"></span>
                <h2 id="studentAnnouncementModalTitle"></h2>
                <p class="student-announcement-modal-meta" id="studentAnnouncementModalMeta"></p>
                <p class="student-announcement-modal-content" id="studentAnnouncementModalContent"></p>
            </div>
        </div>
        <script type="application/json" id="studentAnnouncementData"><?= json_encode($announcements, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <?php elseif ($state === 'loading'): ?>
        <div class="student-skeleton" aria-label="Memuat jadwal">
            <?php for ($row = 0; $row < 6; $row++): ?>
                <div class="student-skeleton-row">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>
            <?php endfor; ?>
        </div>
    <?php elseif ($state === 'unpublished'): ?>
        <section class="student-empty-state">
            <span class="empty-state-icon">⌛</span>
            <strong>Jadwal periode 2026/1 belum dipublikasikan</strong>
            <p>KRS Anda sudah disetujui. Jadwal resmi (hari, jam, ruang, dan dosen) tampil di sini setelah BAAK mempublikasikannya.</p>
        </section>
    <?php elseif ($state === 'pending'): ?>
        <section class="student-empty-state pending-state">
            <span class="empty-state-icon">▣</span>
            <strong>Jadwal belum tersedia</strong>
            <p>Jadwal muncul setelah KRS periode 2026/1 disetujui Dosen PA. KRS Anda diajukan 13 Agu 2026 dan masih menunggu keputusan.</p>
            <button type="button" class="student-status-link" id="statusKrsLink" aria-expanded="false">Lihat status KRS</button>
            <p class="student-krs-detail hidden" id="statusKrsDetails">Status pengajuan: Menunggu keputusan Dosen PA · Diajukan 13 Agu 2026.</p>
        </section>
    <?php elseif ($view === 'week'): ?>
        <div class="student-calendar" role="grid" aria-label="Jadwal kuliah pekan <?= htmlspecialchars($weekLabel) ?>">
            <div class="student-calendar-header">
                <div class="student-calendar-corner"></div>
                <?php foreach ($days as $index => $day): ?>
                    <div class="student-day-heading">
                        <span><?= htmlspecialchars(substr($day, 0, 3)) ?>, <?= $weekDates[$index]['day'] ?> <?= htmlspecialchars($weekDates[$index]['month']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="student-calendar-body">
                <div class="student-hour-column">
                    <?php for ($hour = 7; $hour <= 17; $hour++): ?>
                        <div><?= sprintf('%02d', $hour) ?>:00</div>
                    <?php endfor; ?>
                </div>
                <?php foreach ($days as $index => $day): ?>
                    <div class="student-day-column" role="gridcell" aria-label="<?= htmlspecialchars($day) ?>">
                        <?php foreach ($classesByDay[$index] as $class): ?>
                            <?php
                            $startLabel = str_replace(':', '.', $class['start']);
                            $endLabel = str_replace(':', '.', $class['end']);
                            ?>
                            <article
                                class="student-calendar-event tone-<?= htmlspecialchars($class['tone']) ?> <?= $class['changed'] ? 'event-changed' : '' ?>"
                                data-course-code="<?= htmlspecialchars($class['code']) ?>"
                                style="--event-top: <?= number_format($class['top'], 2, '.', '') ?>px; --event-height: <?= number_format($class['height'], 2, '.', '') ?>px;"
                                title="<?= htmlspecialchars($class['course'] . ' · ' . $startLabel . '–' . $endLabel) ?>">
                                <strong><?= htmlspecialchars($class['course']) ?></strong>
                                <span><?= htmlspecialchars($startLabel) ?>–<?= htmlspecialchars($endLabel) ?> · <?= htmlspecialchars($class['room']) ?></span>
                                <?php if ($class['changed']): ?><small>⚠ <?= htmlspecialchars($class['changeType']) ?></small><?php endif; ?>
                                <small><?= htmlspecialchars($class['lecturer']) ?></small>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="student-schedule-list">
            <?php foreach ($days as $index => $day): ?>
                <?php $hasClasses = !empty($classesByDay[$index]); ?>
                <section class="student-list-day">
                <header>
                    <strong><?= htmlspecialchars($day) ?>, <?= $weekDates[$index]['day'] ?> <?= htmlspecialchars($weekDates[$index]['month']) ?> <?= $weekDates[$index]['year'] ?></strong>
                        <?php if ($weekDates[$index]['iso'] === $today->format('Y-m-d')): ?><span>• Hari ini</span><?php endif; ?>
                    </header>
                    <p class="student-no-classes <?= $hasClasses ? 'hidden' : '' ?>" data-empty-day>Tidak ada kelas</p>
                    <?php foreach ($classesByDay[$index] as $class): ?>
                            <article class="student-list-class <?= $class['changed'] ? 'list-class-changed' : '' ?>"
                                data-course-code="<?= htmlspecialchars($class['code']) ?>">
                                <time><?= str_replace(':', '.', $class['start']) ?>–<?= str_replace(':', '.', $class['end']) ?></time>
                                <span class="student-course-code"><?= htmlspecialchars($class['code']) ?></span>
                                <strong><?= htmlspecialchars($class['course']) ?></strong>
                                <span><?= htmlspecialchars($class['room']) ?></span>
                                <span><?= htmlspecialchars($class['lecturer']) ?></span>
                                <span class="status-pill <?= $class['changed'] ? 'student-changed-pill' : 'student-scheduled-pill' ?>">
                                    <?= $class['changed'] ? '⚠ ' . htmlspecialchars($class['changeType']) : '✓ Terjadwal' ?>
                                </span>
                            </article>
                    <?php endforeach; ?>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
