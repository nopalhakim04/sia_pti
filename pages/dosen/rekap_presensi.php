<?php

require_once __DIR__ . '/../../includes/lecturer_course_data.php';

$courses = lecturerCourseData();
$courseList = [];
foreach ($courses as $courseId => $course) {
    $courseList[] = [
        'id' => $courseId,
        'code' => $course['kode'],
        'name' => $course['matkul'],
        'className' => $course['kelas'],
    ];
}

?>

<section class="lecturer-material-module lecturer-attendance-recap">
    <header class="lecturer-page-heading">
        <h1>Rekap Presensi</h1>
        <p>Ringkasan kehadiran mahasiswa pada setiap mata kuliah yang Anda ampu.</p>
    </header>

    <div class="lecturer-attendance-recap-courses" id="lecturerAttendanceRecapCourses" aria-label="Ringkasan per mata kuliah"></div>

    <section class="lecturer-material-card lecturer-attendance-recap-detail">
        <header class="lecturer-material-card-heading">
            <h2>Detail Presensi Mahasiswa</h2>
            <p id="lecturerAttendanceRecapDescription">Pilih mata kuliah untuk melihat catatan presensinya.</p>
        </header>

        <div class="lecturer-attendance-recap-filter">
            <label for="lecturerAttendanceRecapFilter">Mata kuliah</label>
            <select id="lecturerAttendanceRecapFilter">
                <option value="">Semua mata kuliah</option>
                <?php foreach ($courseList as $course): ?>
                    <option value="<?= htmlspecialchars($course['code']) ?>">
                        <?= htmlspecialchars($course['name'] . ' · ' . $course['className']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="lecturer-attendance-table-wrap">
            <table class="lecturer-attendance-table">
                <thead>
                    <tr><th>Tanggal</th><th>Mata Kuliah/Kelas</th><th>Mahasiswa</th><th>Status</th></tr>
                </thead>
                <tbody id="lecturerAttendanceRecapRows">
                    <tr><td colspan="4">Memuat rekap presensi...</td></tr>
                </tbody>
            </table>
        </div>
        <p class="lecturer-material-message hidden" id="lecturerAttendanceRecapMessage" role="status"></p>
    </section>

    <script>
    (function () {
        "use strict";
        var storageKey = "sia-academic-prototype-v1";
        var courses = <?= json_encode($courseList, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var attendance = [];
        var courseCards = document.getElementById("lecturerAttendanceRecapCourses");
        var courseFilter = document.getElementById("lecturerAttendanceRecapFilter");
        var rows = document.getElementById("lecturerAttendanceRecapRows");
        var description = document.getElementById("lecturerAttendanceRecapDescription");
        var message = document.getElementById("lecturerAttendanceRecapMessage");
        var statuses = ["Hadir", "Izin", "Alpa", "Sakit", "Terlambat"];

        function appendCell(row, value) {
            var cell = document.createElement("td");
            cell.textContent = value || "-";
            row.appendChild(cell);
        }

        function recordsForCourse(course) {
            return attendance.filter(function (record) {
                return record.courseId === course.code && record.recordType !== "dosen";
            });
        }

        function renderCourseCards() {
            courseCards.replaceChildren();
            courses.forEach(function (course) {
                var records = recordsForCourse(course);
                var sessions = new Set(records.map(function (record) { return record.date; })).size;
                var students = new Set(records.map(function (record) { return record.studentId; })).size;
                var card = document.createElement("button");
                card.type = "button";
                card.className = "lecturer-attendance-recap-course";
                card.dataset.courseCode = course.code;
                card.setAttribute("aria-label", "Lihat rekap " + course.name + " " + course.className);

                var heading = document.createElement("span");
                heading.className = "lecturer-attendance-recap-course-heading";
                var title = document.createElement("strong");
                title.textContent = course.name;
                var className = document.createElement("small");
                className.textContent = course.className;
                heading.appendChild(title);
                heading.appendChild(className);

                var sessionCount = document.createElement("span");
                sessionCount.className = "lecturer-attendance-recap-session-count";
                sessionCount.textContent = sessions + " sesi · " + students + " mahasiswa";

                var statusList = document.createElement("span");
                statusList.className = "lecturer-attendance-recap-status-list";
                statuses.forEach(function (status) {
                    var statusCount = document.createElement("span");
                    var count = records.filter(function (record) { return record.status === status; }).length;
                    statusCount.textContent = status + " " + count;
                    statusList.appendChild(statusCount);
                });
                card.appendChild(heading);
                card.appendChild(sessionCount);
                card.appendChild(statusList);
                courseCards.appendChild(card);
            });
        }

        function renderRows() {
            var course = courses.find(function (item) { return item.code === courseFilter.value; });
            Array.from(courseCards.querySelectorAll("[data-course-code]")).forEach(function (card) {
                card.classList.toggle("is-selected", card.dataset.courseCode === courseFilter.value);
            });
            var selectedRecords = attendance.filter(function (record) {
                return record.recordType !== "dosen"
                    && (!courseFilter.value || record.courseId === courseFilter.value);
            }).slice().sort(function (left, right) {
                return (right.date || "").localeCompare(left.date || "")
                    || (left.studentName || "").localeCompare(right.studentName || "");
            });

            rows.replaceChildren();
            description.textContent = course
                ? "Menampilkan " + selectedRecords.length + " catatan untuk " + course.name + " · " + course.className + "."
                : "Menampilkan " + selectedRecords.length + " catatan dari seluruh mata kuliah yang diampu.";

            if (!selectedRecords.length) {
                var emptyRow = document.createElement("tr");
                var emptyCell = document.createElement("td");
                emptyCell.colSpan = 4;
                emptyCell.textContent = "Belum ada catatan presensi untuk pilihan ini.";
                emptyRow.appendChild(emptyCell);
                rows.appendChild(emptyRow);
                return;
            }

            selectedRecords.forEach(function (record) {
                var row = document.createElement("tr");
                var recordCourse = courses.find(function (item) { return item.code === record.courseId; });
                appendCell(row, record.date);
                appendCell(row, recordCourse ? recordCourse.name + " · " + recordCourse.className : record.courseName);
                appendCell(row, record.studentName);
                appendCell(row, record.status);
                rows.appendChild(row);
            });
        }

        try {
            var rawData = localStorage.getItem(storageKey);
            if (rawData) {
                var data = JSON.parse(rawData);
                if (!Array.isArray(data.attendance)) {
                    throw new Error("Format data presensi tidak sesuai.");
                }
                attendance = data.attendance.filter(function (record) {
                    return record && courses.some(function (course) { return course.code === record.courseId; });
                });
            }
            renderCourseCards();
            renderRows();
        } catch (error) {
            message.textContent = error.message || "Data rekap presensi tidak dapat dibaca.";
            message.classList.remove("hidden");
            message.classList.add("is-error");
        }

        courseFilter.addEventListener("change", renderRows);
        courseCards.addEventListener("click", function (event) {
            var card = event.target.closest("[data-course-code]");
            if (!card) {
                return;
            }
            courseFilter.value = card.dataset.courseCode;
            renderCourseCards();
            renderRows();
            document.querySelector(".lecturer-attendance-recap-detail").scrollIntoView({ behavior: "smooth", block: "start" });
        });
    }());
    </script>
</section>
