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
        <strong>Absen Manual</strong>
    </nav>

    <?php if (!$course): ?>
        <section class="lecturer-material-empty" role="status">
            <h1>Mata kuliah tidak ditemukan</h1>
            <p>Pilih mata kuliah dari jadwal mengajar Anda.</p>
            <a class="lecturer-material-back" href="index.php?page=jadwal_dosen&amp;role=dosen">Kembali ke jadwal</a>
        </section>
    <?php else: ?>
        <header class="lecturer-page-heading">
            <h1>Absen Manual</h1>
            <p><?= htmlspecialchars($course['matkul']) ?> · <?= htmlspecialchars($course['kelas']) ?></p>
        </header>

        <section class="lecturer-material-card">
            <header class="lecturer-material-card-heading">
                <h2>Daftar Mahasiswa</h2>
                <p>Pilih satu status untuk setiap mahasiswa pada tanggal perkuliahan.</p>
            </header>
            <form class="lecturer-manual-attendance-form" id="lecturerManualAttendanceForm">
                <label for="lecturerAttendanceDate">Tanggal perkuliahan</label>
                <input id="lecturerAttendanceDate" type="date" value="<?= htmlspecialchars($attendanceDate) ?>" required>
                <p class="lecturer-attendance-legend"><span>H</span> Hadir <span>I</span> Izin <span>A</span> Alpa <span>S</span> Sakit</p>
                <p class="lecturer-attendance-roster-note">Daftar mengikuti KRS yang disetujui. Jika data KRS belum tersedia, roster contoh ditampilkan.</p>
                <div class="lecturer-attendance-table-wrap">
                    <table class="lecturer-attendance-table">
                        <thead><tr><th>Mahasiswa</th><th>Status Kehadiran</th></tr></thead>
                        <tbody id="lecturerManualAttendanceRoster">
                            <tr><td colspan="2">Memuat daftar mahasiswa...</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="lecturer-material-message hidden" id="lecturerManualAttendanceMessage" role="status"></p>
                <div class="lecturer-attendance-actions">
                    <a class="lecturer-material-back is-secondary" href="index.php?page=materi_dosen&amp;role=dosen&amp;kelas=<?= rawurlencode($classId) ?>">Kembali ke materi</a>
                    <button class="lecturer-material-submit" type="submit">Simpan Presensi</button>
                </div>
            </form>
        </section>

        <script>
        (function () {
            "use strict";
            var course = <?= json_encode([
                'id' => $course['kode'],
                'courseCode' => $course['kode'],
                'courseName' => $course['matkul'],
                'className' => $course['kelas'],
            ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            var storageKey = "sia-academic-prototype-v1";
            var statuses = [
                { code: "H", value: "Hadir", label: "Hadir" },
                { code: "I", value: "Izin", label: "Izin" },
                { code: "A", value: "Alpa", label: "Alpa" },
                { code: "S", value: "Sakit", label: "Sakit" }
            ];
            var roster = document.getElementById("lecturerManualAttendanceRoster");
            var form = document.getElementById("lecturerManualAttendanceForm");
            var dateInput = document.getElementById("lecturerAttendanceDate");
            var message = document.getElementById("lecturerManualAttendanceMessage");

            function loadData() {
                var raw = localStorage.getItem(storageKey);
                if (!raw) {
                    var initialData = {
                        users: [
                            { id: "student-1", name: "SAMSOEDIN", email: "samsoedin@student.iti.ac.id", role: "mahasiswa", program: "Teknik Informatika" },
                            { id: "student-2", name: "Nabila Putri", email: "nabila@student.iti.ac.id", role: "mahasiswa", program: "Teknik Informatika" },
                            { id: "student-3", name: "Farhan Akbar", email: "farhan@student.iti.ac.id", role: "mahasiswa", program: "Sistem Informasi" },
                            { id: "lecturer-1", name: "Melani Indriasari", email: "melani@iti.ac.id", role: "dosen", program: "Teknik Informatika" }
                        ],
                        krsRequests: [],
                        attendance: []
                    };
                    localStorage.setItem(storageKey, JSON.stringify(initialData));
                    return initialData;
                }
                var data = JSON.parse(raw);
                if (!Array.isArray(data.users) || !Array.isArray(data.attendance)) {
                    throw new Error("Format data akademik tidak sesuai.");
                }
                return data;
            }

            function getRoster(data) {
                var students = data.users.filter(function (user) {
                    return user.role === "mahasiswa";
                });
                var approvedRequests = (data.krsRequests || []).filter(function (request) {
                    return request.status === "Disetujui"
                        && Array.isArray(request.courseCodes)
                        && request.courseCodes.indexOf(course.courseCode) !== -1;
                });
                if (approvedRequests.length) {
                    var enrolledIds = approvedRequests.map(function (request) { return request.studentId; });
                    return students.filter(function (student) { return enrolledIds.indexOf(student.id) !== -1; });
                }
                return students;
            }

            function renderRoster() {
                var data;
                try {
                    data = loadData();
                } catch (error) {
                    roster.innerHTML = "";
                    var errorRow = document.createElement("tr");
                    var errorCell = document.createElement("td");
                    errorCell.colSpan = 2;
                    errorCell.textContent = error.message;
                    errorRow.appendChild(errorCell);
                    roster.appendChild(errorRow);
                    message.textContent = error.message;
                    message.classList.remove("hidden");
                    message.classList.add("is-error");
                    return;
                }

                var date = dateInput.value;
                var students = getRoster(data);
                var saved = data.attendance.filter(function (record) {
                    return record.courseId === course.id && record.date === date && record.recordType !== "dosen";
                });
                roster.replaceChildren();

                if (!students.length) {
                    var emptyRow = document.createElement("tr");
                    var emptyCell = document.createElement("td");
                    emptyCell.colSpan = 2;
                    emptyCell.textContent = "Belum ada mahasiswa yang terdaftar pada mata kuliah ini.";
                    emptyRow.appendChild(emptyCell);
                    roster.appendChild(emptyRow);
                    return;
                }

                students.forEach(function (student, index) {
                    var row = document.createElement("tr");
                    var nameCell = document.createElement("td");
                    nameCell.textContent = student.name;
                    var statusCell = document.createElement("td");
                    var options = document.createElement("div");
                    options.className = "lecturer-attendance-radio-group";
                    var savedRecord = saved.find(function (record) { return record.studentId === student.id; });

                    statuses.forEach(function (status) {
                        var label = document.createElement("label");
                        label.className = "lecturer-attendance-radio";
                        var input = document.createElement("input");
                        input.type = "radio";
                        input.name = "attendance-" + index;
                        input.value = status.value;
                        input.dataset.studentId = student.id;
                        input.required = true;
                        input.checked = Boolean(savedRecord && savedRecord.status === status.value);
                        var mark = document.createElement("span");
                        mark.textContent = status.code;
                        var labelText = document.createElement("small");
                        labelText.textContent = status.label;
                        label.appendChild(input);
                        label.appendChild(mark);
                        label.appendChild(labelText);
                        options.appendChild(label);
                    });

                    statusCell.appendChild(options);
                    row.appendChild(nameCell);
                    row.appendChild(statusCell);
                    roster.appendChild(row);
                });
                message.classList.add("hidden");
                message.classList.remove("is-error");
            }

            dateInput.addEventListener("change", renderRoster);
            form.addEventListener("submit", function (event) {
                event.preventDefault();
                try {
                    var data = loadData();
                    var students = getRoster(data);
                    var selected = Array.from(roster.querySelectorAll('input[type="radio"]:checked'));
                    if (!dateInput.value || selected.length !== students.length) {
                        throw new Error("Pastikan tanggal dan status semua mahasiswa sudah dipilih.");
                    }
                    data.attendance = data.attendance.filter(function (record) {
                        return !(record.courseId === course.id && record.date === dateInput.value && record.recordType !== "dosen");
                    });
                    selected.forEach(function (input) {
                        var student = students.find(function (item) { return item.id === input.dataset.studentId; });
                        data.attendance.push({
                            id: "attendance-" + Date.now() + "-" + input.dataset.studentId,
                            recordType: "mahasiswa",
                            courseId: course.id,
                            courseName: course.courseName,
                            className: course.className,
                            date: dateInput.value,
                            studentId: input.dataset.studentId,
                            studentName: student.name,
                            status: input.value
                        });
                    });
                    localStorage.setItem(storageKey, JSON.stringify(data));
                    var storageSave = window.SiaDatabaseStorage
                        ? window.SiaDatabaseStorage.flush()
                        : Promise.reject(new Error("Penyimpanan PostgreSQL belum siap."));
                    storageSave.then(function () {
                        message.textContent = "Presensi berhasil disimpan ke PostgreSQL.";
                        message.classList.remove("hidden", "is-error");
                        renderRoster();
                    }).catch(function (error) {
                        message.textContent = error.message || "Presensi gagal disimpan ke PostgreSQL.";
                        message.classList.remove("hidden");
                        message.classList.add("is-error");
                    });
                } catch (error) {
                    message.textContent = error.message || "Presensi gagal disimpan.";
                    message.classList.remove("hidden");
                    message.classList.add("is-error");
                }
            });
            renderRoster();
        }());
        </script>
    <?php endif; ?>
</section>
