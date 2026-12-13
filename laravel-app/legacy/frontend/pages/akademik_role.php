<?php

$role = $userRole ?? 'mahasiswa';
$modulesByRole = [
    'admin' => [
        'master' => 'Data Master Akademik',
        'curriculum' => 'Kurikulum & Prasyarat',
        'calendar' => 'Kalender Akademik',
        'attendance-report' => 'Rekap Presensi',
        'grade-review' => 'Monitoring Nilai',
    ],
    'dosen' => [
        'krs-approval' => 'Persetujuan KRS',
        'attendance' => 'Presensi Kelas',
        'grades' => 'Input Nilai',
        'calendar' => 'Kalender Akademik',
    ],
    'mahasiswa' => [
        'attendance' => 'Presensi Saya',
        'khs' => 'KHS',
        'transcript' => 'Transkrip',
        'calendar' => 'Kalender Akademik',
        'billing' => 'Tagihan & Pembayaran',
    ],
];
$requestedModule = $_GET['module'] ?? '';
$module = isset($modulesByRole[$role][$requestedModule])
    ? $requestedModule
    : array_key_first($modulesByRole[$role]);
$moduleTitle = $modulesByRole[$role][$module];
$hideStudentModuleChrome = $role === 'mahasiswa'
    && in_array($module, ['attendance', 'khs', 'transcript', 'calendar', 'billing'], true);
$currentDate = (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');

?>

<section class="role-academic-page" data-role-academic-page data-role="<?= htmlspecialchars($role) ?>" data-module="<?= htmlspecialchars($module) ?>">
    <?php if (!$hideStudentModuleChrome): ?>
        <nav class="role-academic-tabs" aria-label="Fitur akademik">
            <?php foreach ($modulesByRole[$role] as $moduleKey => $title): ?>
                <a class="<?= $module === $moduleKey ? 'active' : '' ?>"
                   href="<?= htmlspecialchars(route('legacy.home', ['page' => 'akademik_role', 'role' => $role, 'module' => $moduleKey]), ENT_QUOTES, 'UTF-8') ?>"
                   <?= $module === $moduleKey ? 'aria-current="page"' : '' ?>>
                    <?= htmlspecialchars($title) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <header class="role-academic-heading">
            <h1><?= htmlspecialchars($moduleTitle) ?></h1>
            <p><?= $module === 'billing'
                ? 'Informasi tagihan ini merupakan simulasi dan belum terhubung ke data keuangan resmi.'
                : 'Data prototipe tersimpan pada browser ini dan dapat digunakan lintas role.' ?></p>
        </header>
    <?php endif; ?>

    <?php if ($module === 'master'): ?>
        <div class="role-academic-grid">
            <section class="role-academic-card">
                <header><h2>Pengguna & Role</h2><p>Kelola mahasiswa, dosen, dan administrator.</p></header>
                <form class="role-academic-form" data-master-form="users">
                    <label>Nama<input name="name" required maxlength="100"></label>
                    <label>Email<input name="email" type="email" required maxlength="150"></label>
                    <label>Role<select name="role"><option value="mahasiswa">Mahasiswa</option><option value="dosen">Dosen</option><option value="admin">Admin</option></select></label>
                    <label>Program Studi<input name="program" maxlength="100" placeholder="Teknik Informatika"></label>
                    <button type="submit">Tambah Pengguna</button>
                </form>
                <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Program Studi</th><th>Aksi</th></tr></thead><tbody id="masterUsers"></tbody></table></div>
            </section>

            <section class="role-academic-card">
                <header><h2>Program Studi</h2><p>Tambah dan kelola program studi.</p></header>
                <form class="role-academic-form" data-master-form="programs">
                    <label>Kode Prodi<input name="code" required maxlength="20"></label>
                    <label>Nama Prodi<input name="name" required maxlength="100"></label>
                    <button type="submit">Tambah Prodi</button>
                </form>
                <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Kode</th><th>Program Studi</th><th>Aksi</th></tr></thead><tbody id="masterPrograms"></tbody></table></div>
            </section>

            <section class="role-academic-card">
                <header><h2>Mata Kuliah</h2><p>Atur kode mata kuliah dan beban SKS.</p></header>
                <form class="role-academic-form" data-master-form="courses">
                    <label>Kode MK<input name="code" required maxlength="20"></label>
                    <label>Nama Mata Kuliah<input name="name" required maxlength="120"></label>
                    <label>SKS<input name="credits" type="number" min="1" max="6" required></label>
                    <label>Program Studi<input name="program" maxlength="100" placeholder="Teknik Informatika"></label>
                    <button type="submit">Tambah Mata Kuliah</button>
                </form>
                <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Program Studi</th><th>Aksi</th></tr></thead><tbody id="masterCourses"></tbody></table></div>
            </section>
        </div>
    <?php elseif ($module === 'curriculum'): ?>
        <section class="role-academic-card">
            <header><h2>Atur Prasyarat Mata Kuliah</h2><p>Prasyarat akan diperiksa saat mahasiswa mengajukan KRS.</p></header>
            <form class="role-academic-form curriculum-form" id="curriculumForm">
                <label>Mata Kuliah<select name="course" id="curriculumCourse" required></select></label>
                <label>Prasyarat (bisa memilih lebih dari satu)<select name="prerequisites" id="curriculumPrerequisites" multiple size="4"></select></label>
                <button type="submit">Simpan Kurikulum</button>
            </form>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Prasyarat</th></tr></thead><tbody id="curriculumRows"></tbody></table></div>
        </section>
    <?php elseif ($module === 'krs-approval'): ?>
        <section class="role-academic-card">
            <header><h2>Pengajuan KRS Mahasiswa</h2><p>Setujui atau kembalikan pengajuan KRS untuk diperbaiki.</p></header>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Mahasiswa</th><th>Periode</th><th>Mata Kuliah</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="krsApprovalRows"></tbody></table></div>
            <p class="role-academic-empty hidden" id="krsApprovalEmpty">Belum ada pengajuan KRS yang menunggu persetujuan.</p>
        </section>
    <?php elseif ($module === 'calendar'): ?>
        <section class="role-academic-card">
            <header><h2>Kalender Akademik</h2><p>Jadwal periode akademik, registrasi, ujian, dan kegiatan penting.</p></header>
            <?php if ($role === 'admin'): ?>
                <form class="role-academic-form calendar-form" id="calendarForm">
                    <label>Nama kegiatan<input id="calendarTitle" required maxlength="120" placeholder="Contoh: Ujian Tengah Semester"></label>
                    <label>Kategori<select id="calendarCategory"><option>Akademik</option><option>Registrasi</option><option>Ujian</option><option>Libur</option><option>Lainnya</option></select></label>
                    <label>Tanggal mulai<input id="calendarStart" type="date" required></label>
                    <label>Tanggal selesai<input id="calendarEnd" type="date" required></label>
                    <button type="submit">Tambah Kegiatan</button>
                </form>
            <?php endif; ?>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Kegiatan</th><th>Kategori</th><th>Tanggal</th><?php if ($role === 'admin'): ?><th>Aksi</th><?php endif; ?></tr></thead><tbody id="calendarRows"></tbody></table></div>
            <p class="role-academic-empty hidden" id="calendarEmpty">Belum ada agenda kalender akademik.</p>
        </section>
    <?php elseif ($module === 'billing' && $role === 'mahasiswa'): ?>
        <?php
        $totalTuition = 63713200;
        $paidTuition = 61313200;
        $remainingTuition = $totalTuition - $paidTuition;
        $paymentProgress = round(($paidTuition / $totalTuition) * 100, 1);
        ?>
        <section class="role-academic-card student-billing-page" aria-labelledby="studentBillingHeading">
            <header>
                <h2 id="studentBillingHeading">Ringkasan Tagihan Kuliah</h2>
                <p>Informasi biaya kuliah dan status pembayaran.</p>
            </header>
            <p class="student-billing-notice" role="note">
                Data di halaman ini masih berupa simulasi prototipe, bukan tagihan resmi. Pembayaran online belum tersedia.
                Konfirmasikan nominal dan metode pembayaran kepada bagian keuangan kampus sebelum melakukan pembayaran.
            </p>
            <div class="role-academic-summary student-billing-summary">
                <div>
                    <strong>Rp <?= number_format($totalTuition, 0, ',', '.') ?></strong>
                    <span>Total biaya kuliah</span>
                </div>
                <div>
                    <strong>Rp <?= number_format($paidTuition, 0, ',', '.') ?></strong>
                    <span>Sudah dibayar (simulasi)</span>
                </div>
                <div>
                    <strong>Rp <?= number_format($remainingTuition, 0, ',', '.') ?></strong>
                    <span>Sisa tagihan (simulasi)</span>
                </div>
            </div>
            <div class="student-billing-progress" role="progressbar"
                 aria-label="Progres pembayaran simulasi"
                 aria-valuenow="<?= $paymentProgress ?>"
                 aria-valuemin="0"
                 aria-valuemax="100">
                <span style="width: <?= number_format($paymentProgress, 1, '.', '') ?>%"></span>
            </div>
            <p class="student-billing-caption">
                Progres pembayaran simulasi: <?= number_format($paymentProgress, 1, ',', '.') ?>%
            </p>
        </section>
        <section class="role-academic-card student-payment-information">
            <header>
                <h2>Pembayaran</h2>
                <p>Gunakan informasi pembayaran resmi yang diterbitkan kampus.</p>
            </header>
            <p>Instruksi transfer, nomor rekening, dan riwayat transaksi belum terhubung ke sistem ini.</p>
        </section>
    <?php elseif ($module === 'attendance' && $role === 'dosen'): ?>
        <section class="role-academic-card">
            <header><h2>Isi Presensi Kelas</h2><p>Pilih kelas dan catat status kehadiran mahasiswa.</p></header>
            <form class="role-academic-form attendance-form" id="attendanceForm">
                <label>Mata Kuliah/Kelas<select id="attendanceCourse" required></select></label>
                <label>Tanggal<input id="attendanceDate" type="date" value="<?= htmlspecialchars($currentDate) ?>" required></label>
                <label>Presensi Pengajar<select id="lecturerPresenceStatus"><option>Hadir</option><option>Terlambat</option><option>Izin</option><option>Sakit</option></select></label>
                <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Mahasiswa</th><th>Status Kehadiran</th></tr></thead><tbody id="attendanceRoster"></tbody></table></div>
                <p class="role-academic-message hidden" id="attendanceMessage" role="status"></p>
                <button type="submit">Simpan Presensi</button>
            </form>
            <h3 class="role-academic-subheading">Presensi Tersimpan</h3>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Tanggal</th><th>Mata Kuliah</th><th>Peserta</th><th>Status</th></tr></thead><tbody id="lecturerAttendanceRows"></tbody></table></div>
        </section>
    <?php elseif ($module === 'attendance' && $role === 'mahasiswa'): ?>
        <section class="role-academic-card">
            <header><h2>Riwayat Kehadiran</h2><p>Riwayat presensi Anda pada mata kuliah yang diikuti.</p></header>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Tanggal</th><th>Mata Kuliah</th><th>Status</th></tr></thead><tbody id="studentAttendanceRows"></tbody></table></div>
            <p class="role-academic-empty hidden" id="studentAttendanceEmpty">Belum ada data presensi.</p>
        </section>
    <?php elseif ($module === 'attendance-report'): ?>
        <section class="role-academic-card">
            <header><h2>Rekap Presensi Seluruh Kelas</h2><p>Pantau status kehadiran mahasiswa lintas kelas.</p></header>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Tanggal</th><th>Mata Kuliah</th><th>Kelas</th><th>Jenis Peserta</th><th>Nama</th><th>Status</th></tr></thead><tbody id="adminAttendanceRows"></tbody></table></div>
            <p class="role-academic-empty hidden" id="adminAttendanceEmpty">Belum ada data presensi.</p>
        </section>
    <?php elseif ($module === 'grades'): ?>
        <section class="role-academic-card">
            <header><h2>Input Nilai Mahasiswa</h2><p>Masukkan nilai tugas, UTS, dan UAS (0–100).</p></header>
            <form class="role-academic-form grade-form" id="gradeForm">
                <label>Mata Kuliah/Kelas<select id="gradeCourse" required></select></label>
                <label>Mahasiswa<select id="gradeStudent" required></select></label>
                <label>Periode Akademik<select id="gradePeriod" required><option>2026/2027 Ganjil</option><option>2025/2026 Genap</option><option>2025/2026 Ganjil</option><option>2024/2025 Genap</option></select></label>
                <label>Tugas<input id="gradeAssignment" type="number" min="0" max="100" required></label>
                <label>UTS<input id="gradeMidterm" type="number" min="0" max="100" required></label>
                <label>UAS<input id="gradeFinal" type="number" min="0" max="100" required></label>
                <p class="role-academic-message hidden" id="gradeMessage" role="status"></p>
                <button type="submit">Simpan Nilai</button>
            </form>
            <h3 class="role-academic-subheading">Nilai yang Sudah Diinput</h3>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Mahasiswa</th><th>Mata Kuliah</th><th>Periode</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th><th>Huruf</th></tr></thead><tbody id="lecturerGradeRows"></tbody></table></div>
        </section>
    <?php elseif ($module === 'grade-review'): ?>
        <section class="role-academic-card">
            <header><h2>Monitoring Nilai Akademik</h2><p>Pantau input nilai dari dosen pengampu.</p></header>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Mahasiswa</th><th>Mata Kuliah</th><th>Periode</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th><th>Huruf</th></tr></thead><tbody id="adminGradeRows"></tbody></table></div>
            <p class="role-academic-empty hidden" id="adminGradeEmpty">Belum ada nilai yang diinput.</p>
        </section>
    <?php elseif ($module === 'khs'): ?>
        <section class="role-academic-card">
            <header><h2>Kartu Hasil Studi</h2><p>Pilih periode untuk melihat nilai dan indeks prestasi semester.</p></header>
            <div class="role-academic-form khs-period-form">
                <label for="khsPeriod">Periode Akademik
                    <select id="khsPeriod">
                        <option>2026/2027 Ganjil</option>
                        <option>2025/2026 Genap</option>
                        <option>2025/2026 Ganjil</option>
                        <option>2024/2025 Genap</option>
                    </select>
                </label>
            </div>
            <div class="role-academic-summary" id="khsSummary"></div>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai Akhir</th><th>Huruf</th></tr></thead><tbody id="khsRows"></tbody></table></div>
            <p class="role-academic-empty hidden" id="khsEmpty">Belum ada nilai untuk periode ini.</p>
        </section>
    <?php elseif ($module === 'transcript'): ?>
        <section class="role-academic-card">
            <header><h2>Transkrip Akademik</h2><p>Seluruh mata kuliah yang sudah memiliki nilai pada semua periode akademik.</p></header>
            <div class="role-academic-summary" id="transcriptSummary"></div>
            <div class="role-academic-table-wrap"><table class="role-academic-table"><thead><tr><th>Periode</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai Akhir</th><th>Huruf</th></tr></thead><tbody id="transcriptRows"></tbody></table></div>
            <p class="role-academic-empty hidden" id="transcriptEmpty">Nilai belum diterbitkan dosen.</p>
        </section>
    <?php endif; ?>
</section>
