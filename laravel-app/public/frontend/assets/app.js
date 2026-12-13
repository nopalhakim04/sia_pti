// ========================================
// FILTER JADWAL BERDASARKAN HARI
// ========================================

const filterHari = document.getElementById("filterHari");
const jadwalTable = document.getElementById("jadwalTable");

if (filterHari && jadwalTable) {

    filterHari.addEventListener("change", function () {

        const selectedDay = this.value.toLowerCase();

        jadwalTable.querySelectorAll("tbody tr").forEach(function (row) {
            const rowDay = row.cells[0].textContent.trim().toLowerCase();
            row.hidden = selectedDay !== "" && rowDay !== selectedDay;
        });

    });

}

const lecturerScheduleSearch = document.getElementById("lecturerScheduleSearch");
const lecturerClassFilter = document.getElementById("lecturerClassFilter");
const lecturerStatusFilter = document.getElementById("lecturerStatusFilter");

if (jadwalTable && lecturerScheduleSearch) {
    function filterLecturerSchedule() {
        const searchTerm = lecturerScheduleSearch.value.trim().toLowerCase();
        const selectedClass = lecturerClassFilter ? lecturerClassFilter.value : "";
        const selectedStatus = lecturerStatusFilter ? lecturerStatusFilter.value : "";
        const tableWrapper = document.getElementById("lecturerTableWrapper");
        const emptyState = document.getElementById("lecturerEmptyState");
        const tableFooter = document.getElementById("lecturerTableFooter");
        const printButton = document.getElementById("lecturerPrintButton");
        let visibleCount = 0;

        jadwalTable.querySelectorAll("tbody tr").forEach(function (row) {
            const matchesSearch = !searchTerm || row.textContent.toLowerCase().includes(searchTerm);
            const matchesClass = !selectedClass || row.dataset.class === selectedClass;
            const matchesStatus = !selectedStatus || row.dataset.status === selectedStatus;
            row.hidden = !(matchesSearch && matchesClass && matchesStatus);
            if (!row.hidden) {
                visibleCount++;
            }
        });

        const visibleCountLabel = document.getElementById("lecturerVisibleCount");
        const totalCountLabel = document.getElementById("lecturerTotalCount");
        if (visibleCountLabel) {
            visibleCountLabel.textContent = String(visibleCount);
        }
        if (totalCountLabel) {
            totalCountLabel.textContent = String(jadwalTable.querySelectorAll("tbody tr").length);
        }
        if (tableWrapper) {
            tableWrapper.classList.toggle("is-empty", visibleCount === 0);
        }
        if (emptyState) {
            emptyState.classList.toggle("hidden", visibleCount !== 0);
        }
        if (tableFooter) {
            tableFooter.classList.toggle("hidden", visibleCount === 0);
        }
        if (printButton) {
            printButton.disabled = visibleCount === 0;
        }
    }

    [lecturerScheduleSearch, lecturerClassFilter, lecturerStatusFilter].forEach(function (control) {
        if (control) {
            control.addEventListener("input", filterLecturerSchedule);
            control.addEventListener("change", filterLecturerSchedule);
        }
    });
}

document.querySelectorAll("[data-lecturer-session]").forEach(function (sessionCard) {
    const sessionKey = "sia-lecturer-session-" + sessionCard.dataset.sessionKey;
    const modeSelect = sessionCard.querySelector(".lecturer-session-mode");
    const roomLabel = sessionCard.querySelector(".lecturer-session-room");
    const statusLabel = sessionCard.querySelector(".lecturer-session-state");
    const startButton = sessionCard.querySelector(".start-session");
    const endButton = sessionCard.querySelector(".end-session");
    const savedMode = localStorage.getItem(sessionKey + "-mode");
    const savedStatus = localStorage.getItem(sessionKey + "-status");
    const sessionState = {
        mode: savedMode === "online" ? "online" : "offline",
        status: ["not-started", "running", "ended"].includes(savedStatus) ? savedStatus : "not-started"
    };
    const statusLabels = {
        "not-started": "Belum dimulai",
        running: "Sedang berlangsung",
        ended: "Selesai"
    };

    function renderSessionState() {
        modeSelect.value = sessionState.mode;
        modeSelect.disabled = sessionState.status !== "not-started";
        roomLabel.textContent = sessionState.mode === "online" ? "Online" : sessionCard.dataset.room;
        statusLabel.textContent = statusLabels[sessionState.status];
        statusLabel.classList.toggle("is-running", sessionState.status === "running");
        statusLabel.classList.toggle("is-ended", sessionState.status === "ended");
        startButton.classList.toggle("hidden", sessionState.status !== "not-started");
        endButton.classList.toggle("hidden", sessionState.status !== "running");
    }

    function saveSessionState() {
        localStorage.setItem(sessionKey + "-mode", sessionState.mode);
        localStorage.setItem(sessionKey + "-status", sessionState.status);
    }

    modeSelect.addEventListener("change", function () {
        sessionState.mode = modeSelect.value;
        saveSessionState();
        renderSessionState();
    });

    startButton.addEventListener("click", function () {
        if (sessionState.status !== "not-started") {
            return;
        }

        sessionState.status = "running";
        saveSessionState();
        renderSessionState();
    });

    endButton.addEventListener("click", function () {
        if (sessionState.status !== "running") {
            return;
        }

        sessionState.status = "ended";
        saveSessionState();
        renderSessionState();
    });

    renderSessionState();
});

const studentKrsForm = document.getElementById("studentKrsForm");

if (studentKrsForm) {
    const courseChoices = Array.from(studentKrsForm.querySelectorAll('input[name="studentKrsCourse"]'));
    const readView = document.getElementById("studentKrsReadView");
    const editButton = document.getElementById("studentKrsEditButton");
    const cancelButton = document.getElementById("studentKrsCancelButton");
    const statusLabel = document.getElementById("studentKrsStatus");
    const courseCountLabel = document.getElementById("studentKrsCourseCount");
    const creditCountLabel = document.getElementById("studentKrsCreditCount");
    const selectionTotalLabel = document.getElementById("studentKrsSelectionTotal");
    const validationMessage = document.getElementById("studentKrsValidation");
    const historyBody = document.getElementById("studentKrsHistoryBody");
    const sharedDataKey = "sia-academic-prototype-v1";
    const sharedSavedData = localStorage.getItem(sharedDataKey);
    if (sharedSavedData) {
        const sharedData = JSON.parse(sharedSavedData);
        const selectionList = studentKrsForm.querySelector(".student-krs-selection-list");
        const courseList = document.getElementById("studentKrsCourseList");
        (sharedData.courses || []).forEach(function (course) {
            if (courseChoices.some(function (choice) { return choice.value === course.code; })) {
                return;
            }

            const choiceLabel = document.createElement("label");
            choiceLabel.className = "student-krs-choice";
            const choice = document.createElement("input");
            choice.type = "checkbox";
            choice.name = "studentKrsCourse";
            choice.value = course.code;
            choice.dataset.courseName = course.name;
            choice.dataset.credits = String(course.credits);
            const code = document.createElement("span");
            code.className = "student-krs-course-code";
            code.textContent = course.code;
            const name = document.createElement("strong");
            name.textContent = course.name;
            const credits = document.createElement("span");
            credits.textContent = course.credits + " SKS";
            choiceLabel.append(choice, code, name, credits);
            selectionList.appendChild(choiceLabel);
            courseChoices.push(choice);

            const courseRow = document.createElement("article");
            courseRow.className = "student-krs-course";
            courseRow.dataset.courseCode = course.code;
            const rowCode = document.createElement("span");
            rowCode.className = "student-krs-course-code";
            rowCode.textContent = course.code;
            const rowName = document.createElement("strong");
            rowName.textContent = course.name;
            const rowCredits = document.createElement("span");
            rowCredits.textContent = course.credits + " SKS";
            courseRow.append(rowCode, rowName, rowCredits);
            courseList.appendChild(courseRow);
        });
    }
    let selectedCourseCodes = courseChoices.filter(function (choice) {
        return choice.checked;
    }).map(function (choice) {
        return choice.value;
    });
    let krsStatus = "KRS Disetujui";

    const savedKrs = localStorage.getItem("sia-student-krs");
    if (savedKrs) {
        const parsedKrs = JSON.parse(savedKrs);
        const availableCodes = courseChoices.map(function (choice) {
            return choice.value;
        });

        if (Array.isArray(parsedKrs.courseCodes) &&
            parsedKrs.courseCodes.length > 0 &&
            parsedKrs.courseCodes.every(function (code) {
                return availableCodes.includes(code);
            })) {
            selectedCourseCodes = parsedKrs.courseCodes;
            krsStatus = parsedKrs.status === "Menunggu Persetujuan"
                ? "KRS Menunggu Persetujuan"
                : parsedKrs.status === "Perlu Perbaikan"
                    ? "KRS Perlu Perbaikan"
                    : "KRS Disetujui";
        }
    }

    function getSelectedCourses() {
        return courseChoices.filter(function (choice) {
            return choice.checked;
        });
    }

    function updateSelectionTotal() {
        const totalCredits = getSelectedCourses().reduce(function (total, choice) {
            return total + Number(choice.dataset.credits);
        }, 0);

        selectionTotalLabel.textContent = String(totalCredits);
        validationMessage.classList.add("hidden");
    }

    function updateKrsView() {
        const selectedCodes = new Set(selectedCourseCodes);
        let totalCredits = 0;

        courseChoices.forEach(function (choice) {
            const isSelected = selectedCodes.has(choice.value);
            choice.checked = isSelected;
            if (isSelected) {
                totalCredits += Number(choice.dataset.credits);
            }
        });

        document.querySelectorAll("#studentKrsCourseList [data-course-code]").forEach(function (row) {
            row.classList.toggle("hidden", !selectedCodes.has(row.dataset.courseCode));
        });

        courseCountLabel.textContent = String(selectedCodes.size);
        creditCountLabel.textContent = String(totalCredits);
        selectionTotalLabel.textContent = String(totalCredits);
        statusLabel.textContent = krsStatus;
        statusLabel.classList.toggle("pending", krsStatus !== "KRS Disetujui");
    }

    function renderCurrentKrsHistory() {
        if (!historyBody) {
            return;
        }

        const savedHistory = JSON.parse(localStorage.getItem("sia-student-krs-history") || "[]");
        const currentPeriodHistory = savedHistory.find(function (entry) {
            return entry.period === "2026/2027 Ganjil";
        });

        if (!currentPeriodHistory) {
            return;
        }

        const selectedCourses = currentPeriodHistory.courseCodes.map(function (code) {
            return courseChoices.find(function (choice) {
                return choice.value === code;
            });
        }).filter(Boolean);
        const row = document.createElement("tr");
        const periodCell = document.createElement("td");
        const courseCountCell = document.createElement("td");
        const creditsCell = document.createElement("td");
        const statusCell = document.createElement("td");
        const detailCell = document.createElement("td");
        const details = document.createElement("details");
        const summary = document.createElement("summary");
        const courseList = document.createElement("ul");

        const periodLabel = document.createElement("strong");
        periodLabel.textContent = currentPeriodHistory.period;
        periodCell.appendChild(periodLabel);
        courseCountCell.textContent = selectedCourses.length + " mata kuliah";
        creditsCell.textContent = selectedCourses.reduce(function (total, choice) {
            return total + Number(choice.dataset.credits);
        }, 0) + " SKS";

        const statusPill = document.createElement("span");
        statusPill.className = "student-krs-history-status" +
            (currentPeriodHistory.status !== "Disetujui" ? " pending" : "");
        statusPill.textContent = currentPeriodHistory.status;
        statusCell.appendChild(statusPill);

        summary.textContent = "Lihat mata kuliah";
        selectedCourses.forEach(function (choice) {
            const item = document.createElement("li");
            item.textContent = choice.value + " · " + choice.dataset.courseName +
                " (" + choice.dataset.credits + " SKS)";
            courseList.appendChild(item);
        });
        details.className = "student-krs-history-details";
        details.append(summary, courseList);
        detailCell.appendChild(details);
        row.append(periodCell, courseCountCell, creditsCell, statusCell, detailCell);

        const previousEntry = historyBody.querySelector('[data-history-period="2026/2027 Ganjil"]');
        if (previousEntry) {
            previousEntry.remove();
        }
        row.dataset.historyPeriod = currentPeriodHistory.period;
        historyBody.prepend(row);
    }

    updateKrsView();
    renderCurrentKrsHistory();

    courseChoices.forEach(function (choice) {
        choice.addEventListener("change", updateSelectionTotal);
    });

    editButton.addEventListener("click", function () {
        readView.classList.add("hidden");
        studentKrsForm.classList.remove("hidden");
        updateSelectionTotal();
    });

    cancelButton.addEventListener("click", function () {
        updateKrsView();
        studentKrsForm.classList.add("hidden");
        readView.classList.remove("hidden");
    });

    studentKrsForm.addEventListener("submit", function (event) {
        event.preventDefault();
        const selectedCourses = getSelectedCourses();

        if (selectedCourses.length === 0) {
            validationMessage.textContent = "Pilih minimal satu mata kuliah untuk mengisi KRS.";
            validationMessage.classList.remove("hidden");
            return;
        }

        const submittedCourseCodes = selectedCourses.map(function (choice) {
            return choice.value;
        });
        const sharedDataKey = "sia-academic-prototype-v1";
        const sharedData = JSON.parse(localStorage.getItem(sharedDataKey) || '{"krsRequests":[]}');
        const passingCourseIds = new Set((sharedData.grades || []).filter(function (grade) {
            const finalScore = Number(grade.finalScore != null
                ? grade.finalScore
                : Number(grade.assignment) * 0.3 + Number(grade.midterm) * 0.3 + Number(grade.final) * 0.4);
            return grade.studentId === "student-1" && finalScore >= 60;
        }).map(function (grade) {
            return grade.courseId;
        }));
        const unmetCourse = submittedCourseCodes.map(function (code) {
            return (sharedData.courses || []).find(function (course) { return course.code === code; });
        }).filter(Boolean).find(function (course) {
            return (course.prerequisites || []).some(function (prerequisiteId) {
                return !passingCourseIds.has(prerequisiteId);
            });
        });
        if (unmetCourse) {
            validationMessage.textContent = "Prasyarat mata kuliah " + unmetCourse.code + " belum terpenuhi.";
            validationMessage.classList.remove("hidden");
            return;
        }
        selectedCourseCodes = submittedCourseCodes;
        const submittedRequest = {
            id: "krs-student-1-2026-2027-ganjil",
            studentId: "student-1",
            studentName: "SAMSOEDIN",
            period: "2026/2027 Ganjil",
            courseCodes: selectedCourseCodes,
            status: "Menunggu Persetujuan"
        };
        const existingRequestIndex = (sharedData.krsRequests || []).findIndex(function (request) {
            return request.studentId === submittedRequest.studentId && request.period === submittedRequest.period;
        });
        if (existingRequestIndex >= 0) {
            sharedData.krsRequests[existingRequestIndex] = submittedRequest;
        } else {
            sharedData.krsRequests = (sharedData.krsRequests || []).concat(submittedRequest);
        }
        localStorage.setItem(sharedDataKey, JSON.stringify(sharedData));
        krsStatus = "KRS Menunggu Persetujuan";
        localStorage.setItem("sia-student-krs", JSON.stringify({
            courseCodes: selectedCourseCodes,
            status: "Menunggu Persetujuan"
        }));
        const savedHistory = JSON.parse(localStorage.getItem("sia-student-krs-history") || "[]");
        const periodHistory = savedHistory.filter(function (entry) {
            return entry.period !== "2026/2027 Ganjil";
        });
        periodHistory.unshift({
            period: "2026/2027 Ganjil",
            status: "Menunggu Persetujuan",
            courseCodes: selectedCourseCodes
        });
        localStorage.setItem("sia-student-krs-history", JSON.stringify(periodHistory));

        updateKrsView();
        renderCurrentKrsHistory();
        studentKrsForm.classList.add("hidden");
        readView.classList.remove("hidden");
    });
}

const todayScheduleCards = Array.from(document.querySelectorAll(".student-today-class[data-course-code]"));

if (todayScheduleCards.length > 0) {
    const savedKrs = localStorage.getItem("sia-student-krs");
    if (savedKrs) {
        const parsedKrs = JSON.parse(savedKrs);
        if (Array.isArray(parsedKrs.courseCodes)) {
            const selectedCourses = new Set(parsedKrs.courseCodes);
            todayScheduleCards.forEach(function (card) {
                card.classList.toggle("hidden", !selectedCourses.has(card.dataset.courseCode));
            });
        }
    }

    const visibleScheduleCount = todayScheduleCards.filter(function (card) {
        return !card.classList.contains("hidden");
    }).length;
    const emptyScheduleMessage = document.getElementById("todayScheduleEmpty");
    if (emptyScheduleMessage) {
        emptyScheduleMessage.classList.toggle("hidden", visibleScheduleCount > 0);
    }
}

const studentScheduleEvents = Array.from(document.querySelectorAll(
    ".student-calendar-event[data-course-code], .student-list-class[data-course-code]"
));

if (studentScheduleEvents.length > 0) {
    const savedKrs = localStorage.getItem("sia-student-krs");
    if (savedKrs) {
        const parsedKrs = JSON.parse(savedKrs);
        if (Array.isArray(parsedKrs.courseCodes)) {
            const selectedCourses = new Set(parsedKrs.courseCodes);
            studentScheduleEvents.forEach(function (event) {
                event.classList.toggle("hidden", !selectedCourses.has(event.dataset.courseCode));
            });

            document.querySelectorAll(".student-list-day").forEach(function (day) {
                const hasVisibleClasses = Array.from(day.querySelectorAll(".student-list-class"))
                    .some(function (event) { return !event.classList.contains("hidden"); });
                const emptyState = day.querySelector("[data-empty-day]");
                if (emptyState) {
                    emptyState.classList.toggle("hidden", hasVisibleClasses);
                }
            });
        }
    }
}

const learningProgressPage = document.querySelector(".learning-progress-page");

if (learningProgressPage) {
    const learningHelpButton = learningProgressPage.querySelector(".learning-help-button");
    const learningHelpText = document.getElementById("learningProgressHelp");
    if (learningHelpButton && learningHelpText) {
        learningHelpButton.addEventListener("click", function () {
            const isExpanded = learningHelpButton.getAttribute("aria-expanded") === "true";
            learningHelpButton.setAttribute("aria-expanded", String(!isExpanded));
            learningHelpText.classList.toggle("hidden", isExpanded);
        });
        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && learningHelpButton.getAttribute("aria-expanded") === "true") {
                learningHelpButton.setAttribute("aria-expanded", "false");
                learningHelpText.classList.add("hidden");
                learningHelpButton.focus();
            }
        });
    }

    const gradeModal = document.getElementById("learningGradeModal");
    const gradeModalClose = document.getElementById("learningGradeModalClose");
    const gradeModalTitle = document.getElementById("learningGradeModalTitle");
    const gradeSubjectCount = document.getElementById("learningGradeSubjectCount");
    const gradeCreditCount = document.getElementById("learningGradeCreditCount");
    const gradeCourseList = document.getElementById("learningGradeCourseList");
    const gradeEmpty = document.getElementById("learningGradeEmpty");
    const gradeButtons = learningProgressPage.querySelectorAll(".learning-grade-column");
    const gpaSelect = document.getElementById("learningGpaType");
    const gpaChart = document.getElementById("learningGpaChart");
    let activeGradeButton = null;

    function closeGradeModal() {
        gradeModal.classList.add("hidden");
        if (activeGradeButton) {
            activeGradeButton.focus();
        }
    }

    gradeButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            const courses = JSON.parse(button.dataset.courses);
            activeGradeButton = button;
            gradeModalTitle.textContent = "Perolehan Nilai " + button.dataset.grade;
            gradeSubjectCount.textContent = String(courses.length);
            gradeCreditCount.textContent = String(courses.length * 3);
            gradeCourseList.replaceChildren();

            courses.forEach(function (course) {
                const listItem = document.createElement("li");
                listItem.textContent = course.code + " - " + course.course;
                gradeCourseList.appendChild(listItem);
            });

            gradeEmpty.classList.toggle("hidden", courses.length > 0);
            gradeCourseList.classList.toggle("hidden", courses.length === 0);
            gradeModal.classList.remove("hidden");
            gradeModalClose.focus();
        });
    });

    gradeModalClose.addEventListener("click", closeGradeModal);
    gradeModal.addEventListener("click", function (event) {
        if (event.target === gradeModal) {
            closeGradeModal();
        }
    });
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && !gradeModal.classList.contains("hidden")) {
            closeGradeModal();
        }
    });

    function renderGpaChart() {
        const series = JSON.parse(gpaChart.dataset.series);
        const currentSeries = series[gpaSelect.value];
        const xStart = 48;
        const xStep = 108;
        const chartTop = 30;
        const chartHeight = 192;
        const chartBottom = chartTop + chartHeight;
        const points = currentSeries.values.map(function (value, index) {
            return {
                x: xStart + (index * xStep),
                y: chartBottom - ((value / 4) * chartHeight),
                value: value
            };
        });
        const pointString = points.map(function (point) {
            return point.x + "," + point.y.toFixed(1);
        }).join(" ");

        gpaChart.querySelector(".learning-chart-line").setAttribute("points", pointString);
        gpaChart.querySelector(".learning-chart-area").setAttribute(
            "d",
            "M " + points[0].x + " " + chartBottom +
            " L " + points.map(function (point) {
                return point.x + " " + point.y.toFixed(1);
            }).join(" L ") +
            " L " + points[points.length - 1].x + " " + chartBottom + " Z"
        );

        const pointGroup = gpaChart.querySelector(".learning-chart-points");
        pointGroup.replaceChildren();
        points.forEach(function (point, index) {
            const circle = document.createElementNS("http://www.w3.org/2000/svg", "circle");
            circle.setAttribute("cx", String(point.x));
            circle.setAttribute("cy", point.y.toFixed(1));
            circle.setAttribute("r", "4");
            circle.setAttribute("class", "learning-chart-point");

            const title = document.createElementNS("http://www.w3.org/2000/svg", "title");
            title.textContent = "Semester " + (index + 1) + ": " + point.value.toFixed(2);
            circle.appendChild(title);
            pointGroup.appendChild(circle);
        });

        gpaChart.setAttribute("aria-label", "Grafik " + currentSeries.label + " per semester");
    }

    gpaSelect.addEventListener("change", renderGpaChart);
    renderGpaChart();
}

const statusKrsLink = document.getElementById("statusKrsLink");

if (statusKrsLink) {
    statusKrsLink.addEventListener("click", function () {
        const details = document.getElementById("statusKrsDetails");
        const isExpanded = this.getAttribute("aria-expanded") === "true";
        this.setAttribute("aria-expanded", String(!isExpanded));
        details.classList.toggle("hidden", isExpanded);
    });
}


// ========================================
// FORM UBAH JADWAL
// ========================================

const formUbahJadwal = document.getElementById("formUbahJadwal");

if (formUbahJadwal) {

    const conflictModal = document.getElementById("scheduleConflictModal");
    const conflictTitle = document.getElementById("conflictTitle");
    const conflictSubtitle = document.getElementById("conflictSubtitle");
    const conflictSummary = document.getElementById("conflictSummary");
    const conflictItems = document.getElementById("conflictItems");
    const conflictNotice = document.getElementById("conflictNotice");
    const conflictSecondary = document.getElementById("conflictSecondary");
    const conflictPrimary = document.getElementById("conflictPrimary");

    function showScheduleConflict(type, data) {

        const dialogs = {
            room: {
                title: "Jadwal Bentrok (Ruang)",
                subtitle: "Ruang yang dipilih sudah digunakan kelas lain pada waktu yang sama.",
                summary: "Konflik ruang ditemukan:",
                items: ["Ruang " + data.room, data.day + ", 11.40–13.20", "Kelas IF-205-A · Sistem Operasi"],
                notice: "Perubahan belum disimpan. Perbaiki jadwal lalu coba kembali.",
                secondary: "Ubah Jadwal",
                primary: "Pilih Ruang Lain",
                href: "#"
            },
            lecturer: {
                title: "Jadwal Bentrok (Dosen)",
                subtitle: "Dosen pengajar sudah memiliki jadwal mengajar pada waktu tersebut.",
                summary: "Konflik dosen ditemukan:",
                items: [data.lecturer, data.day + ", 11.40–13.20", "Kelas IF-206-A · Jaringan Komputer"],
                notice: "Perubahan belum disimpan. Perbaiki jadwal lalu coba kembali.",
                secondary: "Batal",
                primary: "Lihat Jadwal Dosen",
                href: "index.php?page=penetapan_dosen&role=admin"
            },
            both: {
                title: "Ditemukan 2 Benturan Jadwal",
                subtitle: "Jadwal baru memiliki konflik ruang dan konflik dosen sekaligus.",
                summary: "",
                items: [
                    "Konflik ruang: " + data.room + " digunakan IF-205-A",
                    "Konflik dosen: " + data.lecturer + " mengajar IF-206-A",
                    "Waktu bentrok: " + data.day + ", 11.40–13.20"
                ],
                notice: "Jadwal tidak dapat disimpan sebelum kedua konflik diperbaiki.",
                secondary: "Kembali ke Form",
                primary: "Periksa Jadwal",
                href: "#"
            }
        };
        const content = dialogs[type];

        conflictTitle.textContent = content.title;
        conflictSubtitle.textContent = content.subtitle;
        conflictSummary.textContent = content.summary;
        conflictNotice.textContent = content.notice;
        conflictItems.replaceChildren();

        content.items.forEach(function (item) {
            const listItem = document.createElement("li");
            listItem.textContent = item;
            conflictItems.appendChild(listItem);
        });

        conflictSecondary.textContent = content.secondary;
        conflictPrimary.textContent = content.primary;
        conflictPrimary.href = content.href;
        conflictPrimary.dataset.action = type;
        conflictModal.classList.remove("hidden");
    }

    function closeScheduleConflict() {
        conflictModal.classList.add("hidden");
    }

    conflictSecondary.addEventListener("click", closeScheduleConflict);
    conflictModal.addEventListener("click", function (event) {
        if (event.target === conflictModal) {
            closeScheduleConflict();
        }
    });

    conflictPrimary.addEventListener("click", function (event) {

        const action = conflictPrimary.dataset.action;

        if (action !== "lecturer") {
            event.preventDefault();
            closeScheduleConflict();
            document.getElementById(action === "room" ? "ruangan" : "hariBaru").focus();
        }

    });

    formUbahJadwal.addEventListener("submit", function (event) {

        event.preventDefault();

        const course = document.getElementById("mataKuliah").value;
        const lecturer = document.getElementById("dosen").value;
        const day = document.getElementById("hariBaru").value;
        const start = document.getElementById("jamMulai").value;
        const end = document.getElementById("jamSelesai").value;
        const room = document.getElementById("ruangan").value;
        const reason = document.getElementById("alasan").value;

        if (start >= end) {
            alert("Jam selesai harus lebih besar dari jam mulai!");
            return;
        }

        const overlapsReferenceSlot = day === "Selasa" && start < "13:20" && end > "11:40";
        const roomConflict = room === "R.301" && overlapsReferenceSlot;
        const lecturerConflict = day === "Selasa" && start >= "11:40" && start < "13:20" && end > "11:40";
        const conflictData = {
            room: room.replace(/^R\./, "R. "),
            day: day,
            lecturer: lecturer
        };

        if (roomConflict && lecturerConflict) {
            showScheduleConflict("both", conflictData);
            return;
        }

        if (roomConflict) {
            showScheduleConflict("room", conflictData);
            return;
        }

        if (lecturerConflict) {
            showScheduleConflict("lecturer", conflictData);
            return;
        }

        alert(
            "Perubahan jadwal berhasil disimpan!\n\n" +
            "Mata Kuliah: " + course + "\n" +
            "Dosen: " + lecturer + "\n" +
            "Hari: " + day + "\n" +
            "Waktu: " + start + " - " + end + "\n" +
            "Ruangan: " + room + "\n\n" +
            "Alasan: " + reason
        );

        formUbahJadwal.reset();

    });

}


// ========================================
// ADMIN TABLE FILTERING
// ========================================

function filterAdminTable(table, searchInput, programSelect, statusSelect, keepPage) {

    if (!table) {
        return;
    }

    const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : "";
    const selectedProgram = programSelect ? programSelect.value : "";
    const selectedStatus = statusSelect ? statusSelect.value : "";
    const rows = Array.from(table.querySelectorAll("tbody tr"));
    const matchingRows = rows.filter(function (row) {
        const matchesSearch = !searchTerm || row.textContent.toLowerCase().includes(searchTerm);
        const matchesProgram = !selectedProgram || row.dataset.program === selectedProgram;
        const matchesStatus = !selectedStatus || row.dataset.status === selectedStatus;
        return matchesSearch && matchesProgram && matchesStatus;
    });

    const pagination = document.querySelector('[data-table-pagination="' + table.id + '"]');
    if (!pagination) {
        rows.forEach(function (row) {
            row.hidden = matchingRows.indexOf(row) === -1;
        });
        return;
    }

    const pageSize = Math.max(1, Number(pagination.dataset.pageSize) || 10);
    const pageCount = Math.max(1, Math.ceil(matchingRows.length / pageSize));
    const previousPage = Number(pagination.dataset.currentPage) || 1;
    const currentPage = keepPage ? Math.min(previousPage, pageCount) : 1;
    const firstVisibleIndex = (currentPage - 1) * pageSize;
    const visibleRows = new Set(matchingRows.slice(firstVisibleIndex, firstVisibleIndex + pageSize));

    rows.forEach(function (row) {
        row.hidden = !visibleRows.has(row);
    });

    pagination.dataset.currentPage = String(currentPage);
    renderPaginationButtons(pagination, currentPage, pageCount);

    const countLabel = document.getElementById(table.id === "classTable" ? "classListCount" : "lecturerListCount");
    if (countLabel) {
        const label = countLabel.dataset.countLabel || "data";
        const firstItem = matchingRows.length === 0 ? 0 : firstVisibleIndex + 1;
        const lastItem = Math.min(firstVisibleIndex + pageSize, matchingRows.length);
        countLabel.textContent = matchingRows.length === 0
            ? "Menampilkan 0 dari 0 " + label
            : "Menampilkan " + firstItem + "–" + lastItem + " dari " + matchingRows.length + " " + label;
    }
}

function renderPaginationButtons(pagination, currentPage, pageCount) {
    pagination.replaceChildren();

    function addButton(label, page, ariaLabel, disabled, selected) {
        const button = document.createElement("button");
        button.type = "button";
        button.textContent = label;
        button.dataset.page = String(page);
        button.setAttribute("aria-label", ariaLabel);
        button.disabled = disabled;
        if (selected) {
            button.classList.add("selected");
            button.setAttribute("aria-current", "page");
        }
        pagination.appendChild(button);
    }

    addButton("«", 1, "Halaman pertama", currentPage === 1, false);
    addButton("‹", Math.max(1, currentPage - 1), "Halaman sebelumnya", currentPage === 1, false);

    for (let page = 1; page <= pageCount; page++) {
        addButton(String(page), page, "Halaman " + page, false, page === currentPage);
    }

    addButton("›", Math.min(pageCount, currentPage + 1), "Halaman berikutnya", currentPage === pageCount, false);
    addButton("»", pageCount, "Halaman terakhir", currentPage === pageCount, false);
}

function setupAdminTablePagination(table, searchInput, programSelect, statusSelect) {
    const pagination = table
        ? document.querySelector('[data-table-pagination="' + table.id + '"]')
        : null;

    if (!pagination) {
        return;
    }

    pagination.addEventListener("click", function (event) {
        const button = event.target.closest("button[data-page]");
        if (!button || button.disabled) {
            return;
        }
        pagination.dataset.currentPage = button.dataset.page;
        filterAdminTable(table, searchInput, programSelect, statusSelect, true);
    });

    filterAdminTable(table, searchInput, programSelect, statusSelect);
}


// ========================================
// ADMIN CLASS MANAGEMENT
// ========================================

const classTable = document.getElementById("classTable");
const classSearch = document.getElementById("classSearch");
const programFilter = document.getElementById("programFilter");
const classStatusFilter = document.getElementById("classStatusFilter");

if (classTable) {

    [classSearch, programFilter, classStatusFilter].forEach(function (control) {
        control.addEventListener("input", function () {
            filterAdminTable(classTable, classSearch, programFilter, classStatusFilter);
        });
        control.addEventListener("change", function () {
            filterAdminTable(classTable, classSearch, programFilter, classStatusFilter);
        });
    });

    const savedClasses = JSON.parse(localStorage.getItem("sia-admin-classes") || "[]");

    savedClasses.forEach(function (item) {

        const row = document.createElement("tr");
        row.dataset.program = item.program;
        row.dataset.status = "Belum dijadwalkan";

        [
            item.course,
            item.code,
            item.classCode,
            item.lecturer,
            item.capacity + " mhs",
            "2026/1",
            "Belum dijadwalkan",
            "Ubah"
        ].forEach(function (value, index) {

            const cell = document.createElement("td");

            if (index === 0) {
                const title = document.createElement("strong");
                title.textContent = value;
                const subtitle = document.createElement("small");
                subtitle.textContent = item.program;
                cell.append(title, subtitle);
            } else if (index === 6) {
                const badge = document.createElement("span");
                badge.className = "status-pill status-blue";
                badge.textContent = value;
                cell.appendChild(badge);
            } else if (index === 7) {
                const link = document.createElement("a");
                link.className = "table-action";
                link.href = "index.php?page=penetapan_dosen&role=admin";
                link.textContent = value;
                cell.appendChild(link);
            } else {
                cell.textContent = value;
            }

            row.appendChild(cell);
        });

        classTable.querySelector("tbody").appendChild(row);
    });

    if (savedClasses.length > 0) {
        document.getElementById("classTotalCount").textContent = 24 + savedClasses.length;
        document.getElementById("classAssignedCount").textContent = 18 + savedClasses.length;
        document.getElementById("classListCount").textContent =
            "Menampilkan " + (4 + savedClasses.length) + " dari " + (24 + savedClasses.length) + " kelas";
    }

    const successMessage = document.querySelector(".inline-success");

    if (successMessage && savedClasses.length > 0) {
        const latestClass = savedClasses[savedClasses.length - 1];
        successMessage.textContent =
            "Kelas baru berhasil ditambahkan: " + latestClass.course +
            " — Kelas " + latestClass.classCode + " (" + latestClass.code + ").";
    }

    setupAdminTablePagination(classTable, classSearch, programFilter, classStatusFilter);

}


// ========================================
// ADMIN ADD CLASS
// ========================================

const addClassForm = document.getElementById("formTambahKelas");

if (addClassForm) {

    const courseSelect = document.getElementById("courseOffering");
    const classCodeInput = document.getElementById("classCode");
    const lecturerSelect = document.getElementById("classLecturer");
    const capacityInput = document.getElementById("classCapacity");
    const codeWrap = document.getElementById("classCodeWrap");
    const codeMessage = document.getElementById("classCodeMessage");
    const codeMark = document.getElementById("classCodeMark");
    const saveButton = document.getElementById("saveClassButton");

    function updateClassSummary() {

        const selectedCourse = courseSelect.options[courseSelect.selectedIndex];
        const classCode = classCodeInput.value.trim().toUpperCase();
        const lecturerName = lecturerSelect.value.split(",")[0];

        document.getElementById("courseInfoName").textContent = selectedCourse.dataset.name;
        document.getElementById("courseInfoCode").textContent = selectedCourse.value;
        document.getElementById("courseInfoProgram").textContent = selectedCourse.dataset.program;
        document.getElementById("courseInfoSks").textContent = selectedCourse.dataset.sks + " SKS";
        document.getElementById("summaryCourse").textContent = selectedCourse.dataset.name + " (" + selectedCourse.value + ")";
        document.getElementById("summaryClass").textContent = classCode || "—";
        document.getElementById("summaryLecturer").textContent = lecturerName || "Belum ditetapkan";
        document.getElementById("summaryCapacity").textContent = capacityInput.value || "—";

        return selectedCourse;
    }

    function validateClassCode() {

        const selectedCourse = updateClassSummary();
        const classCode = classCodeInput.value.trim().toUpperCase();
        const fullCode = selectedCourse.value + "-" + classCode;
        const savedClasses = JSON.parse(localStorage.getItem("sia-admin-classes") || "[]");
        const reservedCodes = ["IF203-B", "IF201-A", "IF207-A"];
        const isDuplicate = reservedCodes.includes(fullCode) || savedClasses.some(function (item) {
            return item.fullCode === fullCode;
        });

        codeWrap.classList.toggle("invalid", isDuplicate);
        codeMessage.classList.toggle("error-validation", isDuplicate);
        codeMessage.classList.toggle("success-validation", !isDuplicate);
        codeMark.textContent = isDuplicate ? "!" : "✓";
        codeMessage.textContent = isDuplicate
            ? "Kode kelas sudah digunakan pada periode akademik ini."
            : "Kode kelas tersedia pada periode 2026/1.";
        saveButton.disabled = isDuplicate;
        saveButton.classList.toggle("disabled-button", isDuplicate);

        return !isDuplicate && classCode !== "";
    }

    courseSelect.addEventListener("change", validateClassCode);
    classCodeInput.addEventListener("input", validateClassCode);
    lecturerSelect.addEventListener("change", updateClassSummary);
    capacityInput.addEventListener("input", updateClassSummary);

    addClassForm.addEventListener("submit", function (event) {

        event.preventDefault();

        if (!validateClassCode()) {
            return;
        }

        const selectedCourse = courseSelect.options[courseSelect.selectedIndex];
        const fullCode = selectedCourse.value + "-" + classCodeInput.value.trim().toUpperCase();
        const savedClasses = JSON.parse(localStorage.getItem("sia-admin-classes") || "[]");

        savedClasses.push({
            fullCode: fullCode,
            course: selectedCourse.dataset.name,
            code: selectedCourse.value,
            classCode: classCodeInput.value.trim().toUpperCase(),
            program: selectedCourse.dataset.program,
            lecturer: lecturerSelect.value,
            capacity: Number(capacityInput.value)
        });

        localStorage.setItem("sia-admin-classes", JSON.stringify(savedClasses));
        const savedClassesWrite = window.SiaDatabaseStorage
            ? window.SiaDatabaseStorage.flush()
            : Promise.reject(new Error("Penyimpanan PostgreSQL belum siap."));
        savedClassesWrite.then(function () {
            window.location.href = "index.php?page=pengelolaan_kelas&role=admin&added=1";
        }).catch(function () {
            saveButton.disabled = false;
        });

    });

    validateClassCode();

}


// ========================================
// ADMIN SCHEDULE CONFIGURATION
// ========================================

const scheduleSettingsForm = document.getElementById("scheduleSettingsForm");

if (scheduleSettingsForm) {

    scheduleSettingsForm.addEventListener("submit", function (event) {

        event.preventDefault();

        const start = document.getElementById("scheduleStart").value;
        const end = document.getElementById("scheduleEnd").value;
        const message = document.getElementById("scheduleFormMessage");

        message.classList.remove("hidden", "error");

        if (start >= end) {
            message.textContent = "Jam selesai harus lebih besar dari jam mulai.";
            message.classList.add("error");
            return;
        }

        document.querySelectorAll(".check-indicator").forEach(function (indicator) {
            indicator.classList.add("checked");
        });

        const course = document.getElementById("scheduleClass").value;
        const day = document.getElementById("scheduleDay").value;
        const room = document.getElementById("scheduleRoom").value;
        const card = document.getElementById("configuredScheduleCard");

        card.querySelector(".configured-time strong").textContent = day.toUpperCase();
        card.querySelector(".configured-time span").textContent = start + "–" + end;
        card.querySelector("div:nth-child(2) strong").textContent = course;
        card.querySelector("div:nth-child(2) span").textContent = room + " · Tersimpan";
        message.textContent = "Jadwal berhasil disimpan.";

    });

}


// ========================================
// ADMIN LECTURER ASSIGNMENT
// ========================================

const assignmentModal = document.getElementById("assignLecturerModal");

if (assignmentModal) {

    const lecturerAssignmentsKey = "sia-admin-lecturer-assignments";
    const lecturerHistoryKey = "sia-admin-lecturer-history";
    const savedAssignments = JSON.parse(localStorage.getItem(lecturerAssignmentsKey) || "[]");
    const historyModal = document.getElementById("lecturerHistoryModal");
    const historyList = document.getElementById("lecturerHistoryList");
    const historyEmpty = document.getElementById("lecturerHistoryEmpty");

    function findAssignmentRow(courseName) {
        return Array.from(document.querySelectorAll("#lecturerTable tbody tr")).find(function (tableRow) {
            return tableRow.querySelector(".assign-row-button").dataset.course === courseName;
        });
    }

    function renderLecturerHistory() {
        const history = JSON.parse(localStorage.getItem(lecturerHistoryKey) || "[]");
        historyList.replaceChildren();
        historyEmpty.classList.toggle("hidden", history.length > 0);

        history.slice().reverse().forEach(function (record) {
            const item = document.createElement("li");
            const detail = document.createElement("p");
            const timestamp = document.createElement("time");

            detail.textContent = record.course + ": " + record.previousLecturer + " → " + record.lecturer;
            timestamp.textContent = new Date(record.changedAt).toLocaleString("id-ID");
            item.append(detail, timestamp);
            historyList.appendChild(item);
        });
    }

    savedAssignments.forEach(function (assignment) {
        const row = findAssignmentRow(assignment.course);
        if (!row) {
            return;
        }

        row.cells[2].textContent = assignment.lecturer;
        row.cells[3].replaceChildren(createStatusBadge("● Aktif"));
        row.cells[4].replaceChildren(createStatusBadge("Ditugaskan"));
        row.dataset.status = "Sudah ditetapkan";
        row.querySelector(".assign-row-button").textContent = "Ubah";
    });

    const openModal = function (course) {
        const courseName = course || "Analisis dan Perancangan Sistem — IF306 A";
        const row = findAssignmentRow(courseName);
        const currentLecturer = row ? row.cells[2].textContent.trim() : "";

        document.getElementById("assignCourse").value = courseName;
        document.getElementById("assignLecturer").value =
            currentLecturer === "Belum ada dosen" ? "" : currentLecturer;
        assignmentModal.classList.remove("hidden");
    };

    const closeModal = function () {
        assignmentModal.classList.add("hidden");
    };

    document.getElementById("openAssignLecturer").addEventListener("click", function () {
        openModal();
    });

    document.querySelectorAll(".assign-row-button").forEach(function (button) {
        button.addEventListener("click", function () {
            openModal(button.dataset.course);
        });
    });

    document.getElementById("closeAssignModal").addEventListener("click", closeModal);
    document.getElementById("cancelAssignLecturer").addEventListener("click", closeModal);
    assignmentModal.addEventListener("click", function (event) {
        if (event.target === assignmentModal) {
            closeModal();
        }
    });

    document.getElementById("assignLecturerForm").addEventListener("submit", function (event) {

        event.preventDefault();

        const courseName = document.getElementById("assignCourse").value;
        const lecturerName = document.getElementById("assignLecturer").value;
        const row = findAssignmentRow(courseName);

        if (row) {
            const previousLecturer = row.cells[2].textContent.trim();
            row.cells[2].textContent = lecturerName;
            row.cells[3].replaceChildren(createStatusBadge("● Aktif"));
            row.cells[4].replaceChildren(createStatusBadge("Ditugaskan"));
            row.dataset.status = "Sudah ditetapkan";
            row.querySelector(".assign-row-button").textContent = "Ubah";

            if (previousLecturer !== lecturerName) {
                const assignments = JSON.parse(localStorage.getItem(lecturerAssignmentsKey) || "[]")
                    .filter(function (assignment) {
                        return assignment.course !== courseName;
                    });
                assignments.push({ course: courseName, lecturer: lecturerName });
                localStorage.setItem(lecturerAssignmentsKey, JSON.stringify(assignments));

                const history = JSON.parse(localStorage.getItem(lecturerHistoryKey) || "[]");
                history.push({
                    course: courseName,
                    previousLecturer: previousLecturer,
                    lecturer: lecturerName,
                    changedAt: new Date().toISOString()
                });
                localStorage.setItem(lecturerHistoryKey, JSON.stringify(history));
            }
        }

        closeModal();
        this.reset();

    });

    document.querySelector(".lecturer-history-link").addEventListener("click", function () {
        renderLecturerHistory();
        historyModal.classList.remove("hidden");
    });

    document.getElementById("closeLecturerHistory").addEventListener("click", function () {
        historyModal.classList.add("hidden");
    });

    historyModal.addEventListener("click", function (event) {
        if (event.target === historyModal) {
            historyModal.classList.add("hidden");
        }
    });

    const lecturerSearch = document.getElementById("lecturerSearch");
    const lecturerProgramFilter = document.getElementById("lecturerProgramFilter");
    const lecturerStatusFilter = document.getElementById("lecturerStatusFilter");

    [lecturerSearch, lecturerProgramFilter, lecturerStatusFilter].forEach(function (control) {
        control.addEventListener("input", function () {
            filterAdminTable(document.getElementById("lecturerTable"), lecturerSearch, lecturerProgramFilter, lecturerStatusFilter);
        });
        control.addEventListener("change", function () {
            filterAdminTable(document.getElementById("lecturerTable"), lecturerSearch, lecturerProgramFilter, lecturerStatusFilter);
        });
    });

    setupAdminTablePagination(
        document.getElementById("lecturerTable"),
        lecturerSearch,
        lecturerProgramFilter,
        lecturerStatusFilter
    );

}

function createStatusBadge(label) {
    const badge = document.createElement("span");
    badge.className = "status-pill status-green";
    badge.textContent = label;
    return badge;
}

const roleAcademicPage = document.querySelector("[data-role-academic-page]");

if (roleAcademicPage) {
    const storageKey = "sia-academic-prototype-v1";
    const seedData = {
        users: [
            { id: "student-1", name: "SAMSOEDIN", email: "samsoedin@student.iti.ac.id", role: "mahasiswa", program: "Teknik Informatika" },
            { id: "student-2", name: "Nabila Putri", email: "nabila@student.iti.ac.id", role: "mahasiswa", program: "Teknik Informatika" },
            { id: "student-3", name: "Farhan Akbar", email: "farhan@student.iti.ac.id", role: "mahasiswa", program: "Sistem Informasi" },
            { id: "lecturer-1", name: "Melani Indriasari", email: "melani@iti.ac.id", role: "dosen", program: "Teknik Informatika" }
        ],
        programs: [
            { id: "prodi-ti", code: "TI", name: "Teknik Informatika" },
            { id: "prodi-si", code: "SI", name: "Sistem Informasi" }
        ],
        courses: [
            { id: "IF201", code: "IF201", name: "Pemrograman Web", credits: 3, className: "TI-5A", program: "Teknik Informatika", prerequisites: [] },
            { id: "IF203", code: "IF203", name: "Basis Data", credits: 3, className: "TI-5B", program: "Teknik Informatika", prerequisites: [] },
            { id: "IF204", code: "IF204", name: "Jaringan Komputer", credits: 3, className: "TI-5A", program: "Teknik Informatika", prerequisites: [] },
            { id: "IF205", code: "IF205", name: "Interaksi Manusia dan Komputer", credits: 3, className: "TI-5A", program: "Teknik Informatika", prerequisites: [] },
            { id: "IF207", code: "IF207", name: "Rekayasa Perangkat Lunak", credits: 3, className: "TI-5A", program: "Teknik Informatika", prerequisites: [] },
            { id: "IF211", code: "IF211", name: "Statistika", credits: 3, className: "TI-5C", program: "Teknik Informatika", prerequisites: [] }
        ],
        krsRequests: [],
        attendance: [
            { id: "attendance-if201-2026-09-07", recordType: "mahasiswa", courseId: "IF201", courseName: "Pemrograman Web", className: "TI-5A", date: "2026-09-07", studentId: "student-1", studentName: "SAMSOEDIN", status: "Hadir" },
            { id: "attendance-if203-2026-09-08", recordType: "mahasiswa", courseId: "IF203", courseName: "Basis Data", className: "TI-5B", date: "2026-09-08", studentId: "student-1", studentName: "SAMSOEDIN", status: "Hadir" },
            { id: "attendance-if204-2026-09-09", recordType: "mahasiswa", courseId: "IF204", courseName: "Jaringan Komputer", className: "TI-5A", date: "2026-09-09", studentId: "student-1", studentName: "SAMSOEDIN", status: "Izin" }
        ],
        grades: [
            { id: "history-if201", courseId: "IF201", courseCode: "IF201", courseName: "Pemrograman Web", credits: 3, studentId: "student-1", studentName: "SAMSOEDIN", period: "2025/2026 Ganjil", assignment: 82, midterm: 82, final: 82 },
            { id: "history-if203", courseId: "IF203", courseCode: "IF203", courseName: "Basis Data", credits: 3, studentId: "student-1", studentName: "SAMSOEDIN", period: "2025/2026 Ganjil", assignment: 77, midterm: 77, final: 77 },
            { id: "history-if204", courseId: "IF204", courseCode: "IF204", courseName: "Jaringan Komputer", credits: 3, studentId: "student-1", studentName: "SAMSOEDIN", period: "2025/2026 Genap", assignment: 78, midterm: 78, final: 78 },
            { id: "history-if205", courseId: "IF205", courseCode: "IF205", courseName: "Interaksi Manusia dan Komputer", credits: 3, studentId: "student-1", studentName: "SAMSOEDIN", period: "2025/2026 Genap", assignment: 82, midterm: 82, final: 82 },
            { id: "history-if101", courseId: "IF101", courseCode: "IF101", courseName: "Algoritma dan Pemrograman", credits: 3, studentId: "student-1", studentName: "SAMSOEDIN", period: "2024/2025 Genap", assignment: 72, midterm: 72, final: 72 },
            { id: "history-if102", courseId: "IF102", courseCode: "IF102", courseName: "Kalkulus", credits: 3, studentId: "student-1", studentName: "SAMSOEDIN", period: "2024/2025 Genap", assignment: 63, midterm: 63, final: 63 }
        ],
        calendarEvents: [
            { id: "calendar-registration-2026", title: "Registrasi Semester Ganjil 2026/2027", category: "Registrasi", start: "2026-08-03", end: "2026-08-14" },
            { id: "calendar-uts-2026", title: "Ujian Tengah Semester", category: "Ujian", start: "2026-10-19", end: "2026-10-24" },
            { id: "calendar-uas-2026", title: "Ujian Akhir Semester", category: "Ujian", start: "2026-12-14", end: "2026-12-19" }
        ],
        schemaVersion: 3
    };
    const dataError = document.createElement("p");
    dataError.className = "role-academic-message is-error";
    dataError.setAttribute("role", "alert");

    function loadAcademicData() {
        const savedData = localStorage.getItem(storageKey);
        if (!savedData) {
            localStorage.setItem(storageKey, JSON.stringify(seedData));
            return JSON.parse(JSON.stringify(seedData));
        }

        try {
            const parsedData = JSON.parse(savedData);
            const mergedData = Object.assign({}, seedData, parsedData);
            if (parsedData.schemaVersion !== 3) {
                if (!Array.isArray(parsedData.grades) || parsedData.grades.length === 0) {
                    mergedData.grades = seedData.grades;
                }
                if (!Array.isArray(parsedData.attendance) || parsedData.attendance.length === 0) {
                    mergedData.attendance = seedData.attendance;
                }
                if (!Array.isArray(parsedData.calendarEvents) || parsedData.calendarEvents.length === 0) {
                    mergedData.calendarEvents = seedData.calendarEvents;
                }
                mergedData.schemaVersion = 3;
                localStorage.setItem(storageKey, JSON.stringify(mergedData));
            }
            return mergedData;
        } catch (error) {
            dataError.textContent = "Data prototipe tidak dapat dibaca. Periksa penyimpanan browser.";
            roleAcademicPage.prepend(dataError);
            throw error;
        }
    }

    let academicData = loadAcademicData();
    const role = roleAcademicPage.dataset.role;
    const module = roleAcademicPage.dataset.module;
    const bootstrapUser = window.SiaDatabaseBootstrap || {};
    let currentStudentId = "student-1";
    let studentDataChanged = false;

    if (role === "mahasiswa" && bootstrapUser.userId && bootstrapUser.userEmail) {
        let currentStudent = academicData.users.find(function (user) {
            return user.email.toLowerCase() === String(bootstrapUser.userEmail).toLowerCase();
        });

        if (!currentStudent) {
            currentStudent = {
                id: "account-" + bootstrapUser.userId,
                name: bootstrapUser.userName || "Mahasiswa",
                email: bootstrapUser.userEmail,
                role: "mahasiswa",
                program: "Teknik Informatika"
            };
            academicData.users.push(currentStudent);
            studentDataChanged = true;
        } else if (bootstrapUser.userName && currentStudent.name !== bootstrapUser.userName) {
            currentStudent.name = bootstrapUser.userName;
            studentDataChanged = true;
        }

        currentStudentId = currentStudent.id;
        if (studentDataChanged) {
            localStorage.setItem(storageKey, JSON.stringify(academicData));
        }
    }

    function saveAcademicData() {
        localStorage.setItem(storageKey, JSON.stringify(academicData));
    }

    function createId(prefix) {
        return prefix + "-" + Date.now().toString(36) + Math.random().toString(36).slice(2, 8);
    }

    function appendTextCell(row, value) {
        const cell = document.createElement("td");
        cell.textContent = String(value == null ? "" : value);
        row.appendChild(cell);
        return cell;
    }

    function renderEmptyRow(body, message, columnCount) {
        body.replaceChildren();
        const row = document.createElement("tr");
        const cell = document.createElement("td");
        cell.colSpan = columnCount;
        cell.textContent = message;
        row.appendChild(cell);
        body.appendChild(row);
    }

    function addDeleteButton(row, type, id) {
        const cell = document.createElement("td");
        if (type !== "calendarEvents") {
            const editButton = document.createElement("button");
            editButton.type = "button";
            editButton.className = "role-academic-edit";
            editButton.dataset.editType = type;
            editButton.dataset.recordId = id;
            editButton.textContent = "Ubah";
            cell.appendChild(editButton);
        }
        const button = document.createElement("button");
        button.type = "button";
        button.className = "role-academic-delete";
        button.dataset.deleteType = type;
        button.dataset.recordId = id;
        button.textContent = "Hapus";
        cell.appendChild(button);
        row.appendChild(cell);
    }

    function renderMasterTables() {
        const usersBody = document.getElementById("masterUsers");
        const programsBody = document.getElementById("masterPrograms");
        const coursesBody = document.getElementById("masterCourses");

        if (usersBody) {
            usersBody.replaceChildren();
            academicData.users.forEach(function (user) {
                const row = document.createElement("tr");
                appendTextCell(row, user.name);
                appendTextCell(row, user.email);
                appendTextCell(row, user.role);
                appendTextCell(row, user.program || "—");
                addDeleteButton(row, "users", user.id);
                usersBody.appendChild(row);
            });
        }

        if (programsBody) {
            programsBody.replaceChildren();
            academicData.programs.forEach(function (program) {
                const row = document.createElement("tr");
                appendTextCell(row, program.code);
                appendTextCell(row, program.name);
                addDeleteButton(row, "programs", program.id);
                programsBody.appendChild(row);
            });
        }

        if (coursesBody) {
            coursesBody.replaceChildren();
            academicData.courses.forEach(function (course) {
                const row = document.createElement("tr");
                appendTextCell(row, course.code);
                appendTextCell(row, course.name);
                appendTextCell(row, course.credits + " SKS");
                appendTextCell(row, course.program || "—");
                addDeleteButton(row, "courses", course.id);
                coursesBody.appendChild(row);
            });
        }
    }

    document.querySelectorAll("[data-master-form]").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            event.preventDefault();
            const values = Object.fromEntries(new FormData(form).entries());
            const type = form.dataset.masterForm;

            if (type === "users") {
                if (academicData.users.some(function (user) { return user.email.toLowerCase() === values.email.toLowerCase(); })) {
                    window.alert("Email tersebut sudah terdaftar.");
                    return;
                }
                academicData.users.push({ id: createId("user"), name: values.name.trim(), email: values.email.trim(), role: values.role, program: values.program.trim() });
            } else if (type === "programs") {
                if (academicData.programs.some(function (program) { return program.code.toLowerCase() === values.code.trim().toLowerCase(); })) {
                    window.alert("Kode program studi sudah digunakan.");
                    return;
                }
                academicData.programs.push({ id: createId("prodi"), code: values.code.trim(), name: values.name.trim() });
            } else if (type === "courses") {
                const code = values.code.trim().toUpperCase();
                if (academicData.courses.some(function (course) { return course.code.toUpperCase() === code; })) {
                    window.alert("Kode mata kuliah sudah digunakan.");
                    return;
                }
                academicData.courses.push({
                    id: code,
                    code: code,
                    name: values.name.trim(),
                    credits: Number(values.credits),
                    className: "Belum ditentukan",
                    program: values.program.trim(),
                    prerequisites: []
                });
            }

            saveAcademicData();
            renderMasterTables();
            form.reset();
        });
    });

    roleAcademicPage.addEventListener("click", function (event) {
        const editButton = event.target.closest("[data-edit-type][data-record-id]");
        if (editButton) {
            const type = editButton.dataset.editType;
            const record = academicData[type].find(function (item) { return item.id === editButton.dataset.recordId; });
            if (!record) {
                return;
            }
            if (type === "users") {
                const name = window.prompt("Nama pengguna:", record.name);
                if (name === null) return;
                const email = window.prompt("Email:", record.email);
                if (email === null) return;
                const userRole = window.prompt("Role (mahasiswa/dosen/admin):", record.role);
                if (userRole === null) return;
                const program = window.prompt("Program studi:", record.program || "");
                if (program === null) return;
                if (!name.trim() || !email.trim() || !["mahasiswa", "dosen", "admin"].includes(userRole)) {
                    window.alert("Nama, email, dan role harus valid.");
                    return;
                }
                const duplicateEmail = academicData.users.some(function (user) {
                    return user.id !== record.id && user.email.toLowerCase() === email.trim().toLowerCase();
                });
                if (duplicateEmail) {
                    window.alert("Email tersebut sudah digunakan pengguna lain.");
                    return;
                }
                Object.assign(record, { name: name.trim(), email: email.trim(), role: userRole, program: program.trim() });
            } else if (type === "programs") {
                const code = window.prompt("Kode program studi:", record.code);
                if (code === null) return;
                const name = window.prompt("Nama program studi:", record.name);
                if (name === null) return;
                if (!code.trim() || !name.trim() || academicData.programs.some(function (program) {
                    return program.id !== record.id && program.code.toLowerCase() === code.trim().toLowerCase();
                })) {
                    window.alert("Kode harus unik dan kode/nama prodi wajib diisi.");
                    return;
                }
                Object.assign(record, { code: code.trim(), name: name.trim() });
            } else if (type === "courses") {
                const name = window.prompt("Nama mata kuliah:", record.name);
                if (name === null) return;
                const credits = window.prompt("Jumlah SKS (1–6):", String(record.credits));
                if (credits === null) return;
                const program = window.prompt("Program studi:", record.program || "");
                if (program === null) return;
                const parsedCredits = Number(credits);
                if (!name.trim() || !Number.isInteger(parsedCredits) || parsedCredits < 1 || parsedCredits > 6) {
                    window.alert("Nama mata kuliah dan SKS 1–6 harus valid.");
                    return;
                }
                Object.assign(record, { name: name.trim(), credits: parsedCredits, program: program.trim() });
            }
            saveAcademicData();
            renderMasterTables();
            renderCurriculum();
            return;
        }
        const deleteButton = event.target.closest("[data-delete-type][data-record-id]");
        if (!deleteButton) {
            return;
        }
        const type = deleteButton.dataset.deleteType;
        const id = deleteButton.dataset.recordId;
        if (!["users", "programs", "courses", "calendarEvents"].includes(type)) {
            return;
        }
        academicData[type] = academicData[type].filter(function (record) {
            return record.id !== id;
        });
        saveAcademicData();
        renderMasterTables();
        if (type === "courses") {
            renderCurriculum();
        }
        if (type === "calendarEvents") {
            renderCalendar();
        }
    });
    renderMasterTables();

    function renderCurriculum() {
        const courseSelect = document.getElementById("curriculumCourse");
        const prerequisiteSelect = document.getElementById("curriculumPrerequisites");
        const rows = document.getElementById("curriculumRows");
        if (!courseSelect || !prerequisiteSelect || !rows) {
            return;
        }

        courseSelect.replaceChildren();
        prerequisiteSelect.replaceChildren();
        academicData.courses.forEach(function (course) {
            [courseSelect, prerequisiteSelect].forEach(function (select) {
                const option = document.createElement("option");
                option.value = course.id;
                option.textContent = course.code + " · " + course.name;
                select.appendChild(option);
            });
        });

        function updatePrerequisiteOptions() {
            const currentCourse = courseSelect.value;
            const selectedCourse = academicData.courses.find(function (course) {
                return course.id === currentCourse;
            });
            const currentPrerequisites = new Set(selectedCourse ? selectedCourse.prerequisites || [] : []);
            Array.from(prerequisiteSelect.options).forEach(function (option) {
                option.disabled = option.value === currentCourse;
                option.selected = !option.disabled && currentPrerequisites.has(option.value);
            });
        }

        courseSelect.onchange = updatePrerequisiteOptions;
        updatePrerequisiteOptions();
        rows.replaceChildren();
        academicData.courses.forEach(function (course) {
            const row = document.createElement("tr");
            appendTextCell(row, course.code);
            appendTextCell(row, course.name);
            appendTextCell(row, course.credits + " SKS");
            const prerequisites = (course.prerequisites || []).map(function (id) {
                const prerequisite = academicData.courses.find(function (item) { return item.id === id; });
                return prerequisite ? prerequisite.code + " · " + prerequisite.name : "";
            }).filter(Boolean);
            appendTextCell(row, prerequisites.join(", ") || "Tidak ada");
            rows.appendChild(row);
        });
    }

    renderCurriculum();
    const curriculumForm = document.getElementById("curriculumForm");
    if (curriculumForm) {
        curriculumForm.addEventListener("submit", function (event) {
            event.preventDefault();
            const course = academicData.courses.find(function (item) {
                return item.id === document.getElementById("curriculumCourse").value;
            });
            if (!course) {
                return;
            }
            const selectedPrerequisites = Array.from(document.getElementById("curriculumPrerequisites").selectedOptions)
                .map(function (option) { return option.value; })
                .filter(function (id) { return id !== course.id; });
            function hasPathToCourse(currentId, visited) {
                if (currentId === course.id) {
                    return true;
                }
                if (visited.has(currentId)) {
                    return false;
                }
                visited.add(currentId);
                const current = academicData.courses.find(function (item) { return item.id === currentId; });
                return Boolean(current && (current.prerequisites || []).some(function (prerequisiteId) {
                    return hasPathToCourse(prerequisiteId, visited);
                }));
            }
            if (selectedPrerequisites.some(function (prerequisiteId) {
                return hasPathToCourse(prerequisiteId, new Set());
            })) {
                window.alert("Prasyarat tersebut akan membentuk siklus kurikulum.");
                return;
            }
            course.prerequisites = selectedPrerequisites;
            saveAcademicData();
            renderCurriculum();
        });
    }

    function renderKrsApproval() {
        const rows = document.getElementById("krsApprovalRows");
        const empty = document.getElementById("krsApprovalEmpty");
        if (!rows || !empty) {
            return;
        }
        const savedStudentKrs = JSON.parse(localStorage.getItem("sia-student-krs") || "null");
        if (
            academicData.krsRequests.length === 0
            && savedStudentKrs
            && savedStudentKrs.status === "Menunggu Persetujuan"
            && Array.isArray(savedStudentKrs.courseCodes)
        ) {
            academicData.krsRequests.push({
                id: "krs-student-1-2026-2027-ganjil",
                studentId: "student-1",
                studentName: "SAMSOEDIN",
                period: "2026/2027 Ganjil",
                courseCodes: savedStudentKrs.courseCodes,
                status: "Menunggu Persetujuan"
            });
            saveAcademicData();
        }
        rows.replaceChildren();
        const pending = academicData.krsRequests.filter(function (request) {
            return request.status === "Menunggu Persetujuan";
        });
        empty.classList.toggle("hidden", pending.length > 0);
        pending.forEach(function (request) {
            const row = document.createElement("tr");
            appendTextCell(row, request.studentName);
            appendTextCell(row, request.period);
            appendTextCell(row, request.courseCodes.join(", "));
            appendTextCell(row, request.status);
            const actionCell = document.createElement("td");
            ["Setujui", "Kembalikan"].forEach(function (label) {
                const button = document.createElement("button");
                button.type = "button";
                button.className = "role-academic-action";
                button.dataset.krsAction = label === "Setujui" ? "approve" : "return";
                button.dataset.requestId = request.id;
                button.textContent = label;
                actionCell.appendChild(button);
            });
            row.appendChild(actionCell);
            rows.appendChild(row);
        });
    }

    function isPrerequisiteSatisfied(course, request) {
        const prerequisites = course.prerequisites || [];
        return prerequisites.every(function (prerequisiteId) {
            return academicData.grades.some(function (grade) {
                return grade.studentId === request.studentId
                    && grade.courseId === prerequisiteId
                    && grade.finalScore >= 60;
            });
        });
    }

    roleAcademicPage.addEventListener("click", function (event) {
        const actionButton = event.target.closest("[data-krs-action][data-request-id]");
        if (!actionButton) {
            return;
        }
        const request = academicData.krsRequests.find(function (item) {
            return item.id === actionButton.dataset.requestId;
        });
        if (!request) {
            return;
        }
        if (actionButton.dataset.krsAction === "approve") {
            const unmetCourse = request.courseCodes.map(function (code) {
                return academicData.courses.find(function (course) { return course.code === code; });
            }).filter(Boolean).find(function (course) {
                return !isPrerequisiteSatisfied(course, request);
            });
            if (unmetCourse) {
                window.alert("Prasyarat " + unmetCourse.code + " belum terpenuhi. KRS dikembalikan untuk diperbaiki.");
                request.status = "Perlu Perbaikan";
            } else {
                request.status = "Disetujui";
            }
        } else {
            request.status = "Perlu Perbaikan";
        }
        saveAcademicData();
        localStorage.setItem("sia-student-krs", JSON.stringify({
            courseCodes: request.courseCodes,
            status: request.status
        }));
        const savedHistory = JSON.parse(localStorage.getItem("sia-student-krs-history") || "[]");
        const currentHistory = savedHistory.find(function (entry) {
            return entry.period === request.period;
        });
        if (currentHistory) {
            currentHistory.status = request.status;
            localStorage.setItem("sia-student-krs-history", JSON.stringify(savedHistory));
        }
        renderKrsApproval();
    });
    renderKrsApproval();

    function renderCalendar() {
        const rows = document.getElementById("calendarRows");
        const empty = document.getElementById("calendarEmpty");
        if (!rows || !empty) {
            return;
        }
        rows.replaceChildren();
        const events = academicData.calendarEvents.slice().sort(function (left, right) {
            return left.start.localeCompare(right.start);
        });
        events.forEach(function (item) {
            const row = document.createElement("tr");
            appendTextCell(row, item.title);
            appendTextCell(row, item.category);
            appendTextCell(row, item.start === item.end ? item.start : item.start + " – " + item.end);
            if (role === "admin") {
                addDeleteButton(row, "calendarEvents", item.id);
            }
            rows.appendChild(row);
        });
        empty.classList.toggle("hidden", events.length > 0);
    }

    renderCalendar();
    const calendarForm = document.getElementById("calendarForm");
    if (calendarForm) {
        calendarForm.addEventListener("submit", function (event) {
            event.preventDefault();
            const title = document.getElementById("calendarTitle").value.trim();
            const category = document.getElementById("calendarCategory").value;
            const start = document.getElementById("calendarStart").value;
            const end = document.getElementById("calendarEnd").value;
            if (!title || !start || !end || end < start) {
                window.alert("Isi agenda dan pastikan tanggal selesai tidak sebelum tanggal mulai.");
                return;
            }
            academicData.calendarEvents.push({
                id: createId("calendar"),
                title: title,
                category: category,
                start: start,
                end: end
            });
            saveAcademicData();
            renderCalendar();
            calendarForm.reset();
        });
    }

    function courseLabel(course) {
        return course.code + " · " + course.name + " (" + course.className + ")";
    }

    function fillCourseSelect(select) {
        if (!select) {
            return;
        }
        select.replaceChildren();
        academicData.courses.forEach(function (course) {
            const option = document.createElement("option");
            option.value = course.id;
            option.textContent = courseLabel(course);
            select.appendChild(option);
        });
    }

    function getStudents() {
        return academicData.users.filter(function (user) {
            return user.role === "mahasiswa";
        });
    }

    const attendanceCourse = document.getElementById("attendanceCourse");
    const attendanceDate = document.getElementById("attendanceDate");
    const attendanceRoster = document.getElementById("attendanceRoster");
    const lecturerAttendanceRows = document.getElementById("lecturerAttendanceRows");

    function renderAttendanceRoster() {
        if (!attendanceCourse || !attendanceDate || !attendanceRoster) {
            return;
        }
        const selectedCourse = academicData.courses.find(function (course) {
            return course.id === attendanceCourse.value;
        });
        const savedRows = academicData.attendance.filter(function (record) {
            return record.courseId === attendanceCourse.value && record.date === attendanceDate.value;
        });
        attendanceRoster.replaceChildren();
        getStudents().forEach(function (student) {
            const row = document.createElement("tr");
            appendTextCell(row, student.name);
            const statusCell = document.createElement("td");
            const select = document.createElement("select");
            select.className = "attendance-status-select";
            select.dataset.studentId = student.id;
            [["Hadir", "Hadir"], ["Terlambat", "Terlambat"], ["Izin", "Izin"], ["Sakit", "Sakit"], ["Alpa", "Alpa"]]
                .forEach(function (item) {
                    const option = document.createElement("option");
                    option.value = item[0];
                    option.textContent = item[1];
                    select.appendChild(option);
                });
            const savedRecord = savedRows.find(function (record) { return record.studentId === student.id; });
            select.value = savedRecord ? savedRecord.status : "Hadir";
            statusCell.appendChild(select);
            row.appendChild(statusCell);
            attendanceRoster.appendChild(row);
        });
        if (selectedCourse && !getStudents().length) {
            renderEmptyRow(attendanceRoster, "Belum ada data mahasiswa.", 2);
        }
    }

    fillCourseSelect(attendanceCourse);
    if (attendanceCourse) {
        attendanceCourse.addEventListener("change", renderAttendanceRoster);
        attendanceDate.addEventListener("change", renderAttendanceRoster);
        renderAttendanceRoster();
    }

    const attendanceForm = document.getElementById("attendanceForm");
    if (attendanceForm) {
        attendanceForm.addEventListener("submit", function (event) {
            event.preventDefault();
            const course = academicData.courses.find(function (item) { return item.id === attendanceCourse.value; });
            const message = document.getElementById("attendanceMessage");
            if (!course || !attendanceDate.value) {
                message.textContent = "Pilih mata kuliah dan tanggal yang valid.";
                message.classList.remove("hidden");
                return;
            }
            const date = attendanceDate.value;
            academicData.attendance = academicData.attendance.filter(function (record) {
                return !(record.courseId === course.id && record.date === date);
            });
            Array.from(attendanceRoster.querySelectorAll(".attendance-status-select")).forEach(function (select) {
                const student = academicData.users.find(function (user) { return user.id === select.dataset.studentId; });
                academicData.attendance.push({
                    id: createId("attendance"),
                    recordType: "mahasiswa",
                    courseId: course.id,
                    courseName: course.name,
                    className: course.className,
                    date: date,
                    studentId: select.dataset.studentId,
                    studentName: student ? student.name : "Mahasiswa",
                    status: select.value
                });
            });
            const lecturer = academicData.users.find(function (user) { return user.role === "dosen"; });
            academicData.attendance.push({
                id: createId("attendance"),
                recordType: "dosen",
                courseId: course.id,
                courseName: course.name,
                className: course.className,
                date: date,
                studentId: lecturer ? lecturer.id : "lecturer-1",
                studentName: lecturer ? lecturer.name : "Dosen Pengajar",
                status: document.getElementById("lecturerPresenceStatus").value
            });
            saveAcademicData();
            message.textContent = "Presensi berhasil disimpan.";
            message.classList.remove("hidden");
            renderAttendanceRoster();
            renderAttendanceTables();
        });
    }

    function renderAttendanceTables() {
        if (lecturerAttendanceRows) {
            lecturerAttendanceRows.replaceChildren();
            academicData.attendance.slice().sort(function (a, b) { return b.date.localeCompare(a.date); }).forEach(function (record) {
                const row = document.createElement("tr");
                appendTextCell(row, record.date);
                appendTextCell(row, record.courseName);
                appendTextCell(row, record.studentName);
                appendTextCell(row, record.status);
                lecturerAttendanceRows.appendChild(row);
            });
        }
        const studentRows = document.getElementById("studentAttendanceRows");
        const studentEmpty = document.getElementById("studentAttendanceEmpty");
        if (studentRows && studentEmpty) {
            const ownRecords = academicData.attendance
                .filter(function (record) {
                    return record.recordType === "mahasiswa" && record.studentId === currentStudentId;
                })
                .sort(function (left, right) { return right.date.localeCompare(left.date); });
            studentRows.replaceChildren();
            ownRecords.forEach(function (record) {
                const row = document.createElement("tr");
                appendTextCell(row, record.date);
                appendTextCell(row, record.courseName);
                appendTextCell(row, record.status);
                studentRows.appendChild(row);
            });
            studentEmpty.classList.toggle("hidden", ownRecords.length > 0);
        }
        const adminRows = document.getElementById("adminAttendanceRows");
        const adminEmpty = document.getElementById("adminAttendanceEmpty");
        if (adminRows && adminEmpty) {
            adminRows.replaceChildren();
            academicData.attendance.forEach(function (record) {
                const row = document.createElement("tr");
                appendTextCell(row, record.date);
                appendTextCell(row, record.courseName);
                appendTextCell(row, record.className);
                appendTextCell(row, record.recordType === "dosen" ? "Dosen" : "Mahasiswa");
                appendTextCell(row, record.studentName);
                appendTextCell(row, record.status);
                adminRows.appendChild(row);
            });
            adminEmpty.classList.toggle("hidden", academicData.attendance.length > 0);
        }
    }

    renderAttendanceTables();

    const gradeCourse = document.getElementById("gradeCourse");
    const gradeStudent = document.getElementById("gradeStudent");
    const lecturerGradeRows = document.getElementById("lecturerGradeRows");
    const adminGradeRows = document.getElementById("adminGradeRows");

    fillCourseSelect(gradeCourse);
    if (gradeStudent) {
        getStudents().forEach(function (student) {
            const option = document.createElement("option");
            option.value = student.id;
            option.textContent = student.name;
            gradeStudent.appendChild(option);
        });
    }

    function gradeLetter(score) {
        if (score >= 85) return "A";
        if (score >= 80) return "A-";
        if (score >= 75) return "B+";
        if (score >= 70) return "B";
        if (score >= 65) return "C+";
        if (score >= 60) return "C";
        if (score >= 50) return "D";
        return "E";
    }

    function gradeFinalScore(grade) {
        return Math.round(grade.assignment * 0.3 + grade.midterm * 0.3 + grade.final * 0.4);
    }

    function renderGradeRows(target) {
        if (!target) {
            return;
        }
        target.replaceChildren();
        academicData.grades.forEach(function (grade) {
            const row = document.createElement("tr");
            appendTextCell(row, grade.studentName);
            appendTextCell(row, grade.courseName);
            appendTextCell(row, grade.period);
            appendTextCell(row, grade.assignment);
            appendTextCell(row, grade.midterm);
            appendTextCell(row, grade.final);
            const score = gradeFinalScore(grade);
            appendTextCell(row, score);
            appendTextCell(row, gradeLetter(score));
            target.appendChild(row);
        });
    }

    renderGradeRows(lecturerGradeRows);
    renderGradeRows(adminGradeRows);
    const gradeForm = document.getElementById("gradeForm");
    if (gradeForm) {
        gradeForm.addEventListener("submit", function (event) {
            event.preventDefault();
            const course = academicData.courses.find(function (item) { return item.id === gradeCourse.value; });
            const student = academicData.users.find(function (item) { return item.id === gradeStudent.value; });
            const period = document.getElementById("gradePeriod").value;
            const assignment = Number(document.getElementById("gradeAssignment").value);
            const midterm = Number(document.getElementById("gradeMidterm").value);
            const finalScore = Number(document.getElementById("gradeFinal").value);
            const message = document.getElementById("gradeMessage");
            if (!course || !student || [assignment, midterm, finalScore].some(function (score) { return !Number.isFinite(score) || score < 0 || score > 100; })) {
                message.textContent = "Pastikan kelas, mahasiswa, dan nilai 0–100 terisi dengan benar.";
                message.classList.remove("hidden");
                return;
            }
            const grade = academicData.grades.find(function (item) {
                return item.courseId === course.id && item.studentId === student.id && item.period === period;
            });
            const updatedGrade = {
                id: grade ? grade.id : createId("grade"),
                courseId: course.id,
                courseCode: course.code,
                courseName: course.name,
                credits: Number(course.credits),
                className: course.className,
                studentId: student.id,
                studentName: student.name,
                period: period,
                assignment: assignment,
                midterm: midterm,
                final: finalScore
            };
            if (grade) {
                Object.assign(grade, updatedGrade);
            } else {
                academicData.grades.push(updatedGrade);
            }
            saveAcademicData();
            message.textContent = "Nilai berhasil disimpan.";
            message.classList.remove("hidden");
            renderGradeRows(lecturerGradeRows);
            renderGradeRows(adminGradeRows);
        });
    }

    const transcriptRows = document.getElementById("transcriptRows");
    const transcriptEmpty = document.getElementById("transcriptEmpty");
    const transcriptSummary = document.getElementById("transcriptSummary");
    if (transcriptRows && transcriptEmpty && transcriptSummary) {
        const periodOrder = ["2026/2027 Ganjil", "2025/2026 Genap", "2025/2026 Ganjil", "2024/2025 Genap"];
        const grades = academicData.grades.filter(function (grade) { return grade.studentId === currentStudentId; })
            .sort(function (left, right) {
                const leftOrder = periodOrder.indexOf(left.period);
                const rightOrder = periodOrder.indexOf(right.period);
                if (leftOrder !== rightOrder) {
                    return (leftOrder < 0 ? periodOrder.length : leftOrder) - (rightOrder < 0 ? periodOrder.length : rightOrder);
                }
                return left.courseCode.localeCompare(right.courseCode);
            });
        transcriptRows.replaceChildren();
        let totalPoints = 0;
        let totalCredits = 0;
        let passedCredits = 0;
        grades.forEach(function (grade) {
            const score = gradeFinalScore(grade);
            const point = score >= 85 ? 4 : score >= 80 ? 3.7 : score >= 75 ? 3.3 : score >= 70 ? 3 : score >= 65 ? 2.7 : score >= 60 ? 2 : score >= 50 ? 1 : 0;
            totalPoints += point * Number(grade.credits);
            totalCredits += Number(grade.credits);
            if (score >= 60) {
                passedCredits += Number(grade.credits);
            }
            const row = document.createElement("tr");
            appendTextCell(row, grade.period);
            appendTextCell(row, grade.courseCode);
            appendTextCell(row, grade.courseName);
            appendTextCell(row, grade.credits);
            appendTextCell(row, score);
            appendTextCell(row, gradeLetter(score));
            transcriptRows.appendChild(row);
        });
        transcriptEmpty.classList.toggle("hidden", grades.length > 0);
        const gpa = totalCredits ? (totalPoints / totalCredits).toFixed(2) : "0.00";
        [
            ["Total mata kuliah", String(grades.length)],
            ["Total SKS lulus", String(passedCredits)],
            ["IPK sementara", gpa]
        ].forEach(function (item) {
            const card = document.createElement("div");
            const value = document.createElement("strong");
            const label = document.createElement("span");
            value.textContent = item[1];
            label.textContent = item[0];
            card.append(value, label);
            transcriptSummary.appendChild(card);
        });
    }

    const khsPeriod = document.getElementById("khsPeriod");
    const khsRows = document.getElementById("khsRows");
    const khsEmpty = document.getElementById("khsEmpty");
    const khsSummary = document.getElementById("khsSummary");
    if (khsPeriod && khsRows && khsEmpty && khsSummary) {
        const periodOrder = ["2026/2027 Ganjil", "2025/2026 Genap", "2025/2026 Ganjil", "2024/2025 Genap"];
        const studentGrades = academicData.grades.filter(function (grade) { return grade.studentId === currentStudentId; });
        const periods = Array.from(new Set(periodOrder.concat(studentGrades.map(function (grade) { return grade.period; }))));
        khsPeriod.replaceChildren();
        periods.forEach(function (period) {
            const option = document.createElement("option");
            option.value = period;
            option.textContent = period;
            khsPeriod.appendChild(option);
        });
        const mostRecentPeriodWithGrades = periods.find(function (period) {
            return studentGrades.some(function (grade) { return grade.period === period; });
        });
        khsPeriod.value = mostRecentPeriodWithGrades || periods[0];

        function renderKhs() {
            const periodGrades = studentGrades.filter(function (grade) { return grade.period === khsPeriod.value; });
            khsRows.replaceChildren();
            let totalPoints = 0;
            let totalCredits = 0;
            periodGrades.forEach(function (grade) {
                const score = gradeFinalScore(grade);
                const point = score >= 85 ? 4 : score >= 80 ? 3.7 : score >= 75 ? 3.3 : score >= 70 ? 3 : score >= 65 ? 2.7 : score >= 60 ? 2 : score >= 50 ? 1 : 0;
                totalPoints += point * Number(grade.credits);
                totalCredits += Number(grade.credits);
                const row = document.createElement("tr");
                appendTextCell(row, grade.courseCode);
                appendTextCell(row, grade.courseName);
                appendTextCell(row, grade.credits);
                appendTextCell(row, score);
                appendTextCell(row, gradeLetter(score));
                khsRows.appendChild(row);
            });
            khsEmpty.classList.toggle("hidden", periodGrades.length > 0);
            khsSummary.replaceChildren();
            [
                ["Mata kuliah", String(periodGrades.length)],
                ["Total SKS", String(totalCredits)],
                ["IPS", totalCredits ? (totalPoints / totalCredits).toFixed(2) : "0.00"]
            ].forEach(function (item) {
                const card = document.createElement("div");
                const value = document.createElement("strong");
                const label = document.createElement("span");
                value.textContent = item[1];
                label.textContent = item[0];
                card.append(value, label);
                khsSummary.appendChild(card);
            });
        }

        khsPeriod.addEventListener("change", renderKhs);
        renderKhs();
    }
}
