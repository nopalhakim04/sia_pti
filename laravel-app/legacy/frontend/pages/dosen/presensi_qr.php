<?php

require_once __DIR__ . '/../../includes/lecturer_course_data.php';

$classId = isset($_GET['kelas']) && is_string($_GET['kelas']) ? $_GET['kelas'] : '';
$courses = lecturerCourseData();
$course = $courses[$classId] ?? null;
$today = (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
$attendanceDate = isset($_GET['tanggal']) && is_string($_GET['tanggal']) ? $_GET['tanggal'] : $today;
$dateParts = explode('-', $attendanceDate);
if (
    count($dateParts) !== 3
    || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $attendanceDate)
    || !checkdate((int) $dateParts[1], (int) $dateParts[2], (int) $dateParts[0])
) {
    $attendanceDate = $today;
}
$qrToken = bin2hex(random_bytes(6));

?>

<section class="lecturer-material-module lecturer-attendance-page">
    <nav class="lecturer-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php?page=dashboard&amp;role=dosen">Beranda</a>
        <span>/</span>
        <a href="index.php?page=jadwal_dosen&amp;role=dosen">Jadwal Mengajar</a>
        <span>/</span>
        <?php if ($course): ?>
            <a href="index.php?page=materi_dosen&amp;role=dosen&amp;kelas=<?= rawurlencode($classId) ?>"><?= htmlspecialchars($course['matkul']) ?></a>
            <span>/</span>
        <?php endif; ?>
        <strong>QR Absen</strong>
    </nav>

    <?php if (!$course): ?>
        <section class="lecturer-material-empty" role="status">
            <h1>Mata kuliah tidak ditemukan</h1>
            <p>Pilih mata kuliah dari jadwal mengajar Anda.</p>
            <a class="lecturer-material-back" href="index.php?page=jadwal_dosen&amp;role=dosen">Kembali ke jadwal</a>
        </section>
    <?php else: ?>
        <header class="lecturer-page-heading">
            <h1>QR Absen</h1>
            <p><?= htmlspecialchars($course['matkul']) ?> · <?= htmlspecialchars($course['kelas']) ?></p>
        </header>
        <section class="lecturer-material-card lecturer-qr-card">
            <header class="lecturer-material-card-heading">
                <h2>QR Presensi Perkuliahan</h2>
                <p>Kode QR memuat identitas mata kuliah, kelas, dan tanggal sesi.</p>
            </header>
            <label class="lecturer-qr-date-label" for="lecturerQrDate">Tanggal perkuliahan</label>
            <input class="lecturer-qr-date" id="lecturerQrDate" type="date" value="<?= htmlspecialchars($attendanceDate) ?>">
            <div class="lecturer-qr-code">
                <canvas id="lecturerAttendanceQr" width="320" height="320" role="img" aria-label="Kode QR presensi"></canvas>
            </div>
            <p class="lecturer-qr-caption" id="lecturerQrCaption"></p>
            <p class="lecturer-qr-notice">QR ini berisi identitas sesi. Pencatatan kehadiran mahasiswa dilakukan melalui Absen Manual.</p>
            <div class="lecturer-attendance-actions">
                <a class="lecturer-material-back is-secondary" href="index.php?page=materi_dosen&amp;role=dosen&amp;kelas=<?= rawurlencode($classId) ?>">Kembali ke materi</a>
                <a class="lecturer-material-submit lecturer-attendance-action-link" href="index.php?page=presensi_manual_dosen&amp;role=dosen&amp;kelas=<?= rawurlencode($classId) ?>&amp;tanggal=<?= rawurlencode($attendanceDate) ?>">Buka Absen Manual</a>
            </div>
        </section>

        <script src="/frontend/assets/attendance-qr.js?v=2"></script>
        <script>
        (function () {
            "use strict";
            var course = <?= json_encode([
                'code' => $course['kode'],
                'name' => $course['matkul'],
                'className' => $course['kelas'],
                'token' => $qrToken,
            ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            var dateInput = document.getElementById("lecturerQrDate");
            var canvas = document.getElementById("lecturerAttendanceQr");
            var caption = document.getElementById("lecturerQrCaption");
            var manualLink = document.querySelector(".lecturer-attendance-action-link");

            function renderQr() {
                var date = dateInput.value;
                if (!date) {
                    return;
                }
                var payload = ["SIA-ITI", course.code, course.className, date, course.token].join("|");
                try {
                    window.SiaAttendanceQr.render(canvas, payload);
                    caption.textContent = course.name + " · " + course.className + " · " + date;
                    manualLink.href = "index.php?page=presensi_manual_dosen&role=dosen&kelas=<?= rawurlencode($classId) ?>&tanggal=" + encodeURIComponent(date);
                } catch (error) {
                    caption.textContent = error.message || "Kode QR gagal dibuat.";
                }
            }

            dateInput.addEventListener("change", renderQr);
            renderQr();
        }());
        </script>
    <?php endif; ?>
</section>
