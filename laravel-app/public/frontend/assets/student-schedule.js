(function () {
    "use strict";

    var table = document.getElementById("studentAnnouncementsTable");
    if (!table) {
        return;
    }

    var dataElement = document.getElementById("studentAnnouncementData");
    var searchInput = document.getElementById("studentAnnouncementSearch");
    var categoryFilter = document.getElementById("studentAnnouncementCategory");
    var resetButton = document.getElementById("studentAnnouncementReset");
    var emptyRow = document.getElementById("studentAnnouncementsEmpty");
    var countLabel = document.getElementById("studentAnnouncementsCount");
    var pagination = document.getElementById("studentAnnouncementsPagination");
    var modal = document.getElementById("studentAnnouncementModal");
    var modalClose = document.getElementById("studentAnnouncementModalClose");
    var modalCategory = document.getElementById("studentAnnouncementModalCategory");
    var modalTitle = document.getElementById("studentAnnouncementModalTitle");
    var modalMeta = document.getElementById("studentAnnouncementModalMeta");
    var modalContent = document.getElementById("studentAnnouncementModalContent");
    var requiredElements = [
        dataElement,
        searchInput,
        categoryFilter,
        resetButton,
        emptyRow,
        countLabel,
        pagination,
        modal,
        modalClose,
        modalCategory,
        modalTitle,
        modalMeta,
        modalContent
    ];

    if (requiredElements.some(function (element) { return !element; })) {
        throw new Error("Elemen fitur pengumuman mahasiswa tidak lengkap.");
    }

    var announcements = JSON.parse(dataElement.textContent);
    var pageSize = 2;
    var currentPage = 1;
    var activeAnnouncementButton = null;

    function renderPagination(pageCount) {
        pagination.replaceChildren();

        function addButton(label, page, ariaLabel, disabled, selected) {
            var button = document.createElement("button");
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
        for (var page = 1; page <= pageCount; page += 1) {
            addButton(String(page), page, "Halaman " + page, false, page === currentPage);
        }
        addButton("›", Math.min(pageCount, currentPage + 1), "Halaman berikutnya", currentPage === pageCount, false);
        addButton("»", pageCount, "Halaman terakhir", currentPage === pageCount, false);
    }

    function filterAnnouncements() {
        var searchTerm = searchInput.value.trim().toLowerCase();
        var selectedCategory = categoryFilter.value;
        var rows = Array.from(table.querySelectorAll("tbody tr[data-category]"));
        var matchingRows = rows.filter(function (row) {
            return (!searchTerm || row.textContent.toLowerCase().includes(searchTerm))
                && (!selectedCategory || row.dataset.category === selectedCategory);
        });
        var pageCount = Math.max(1, Math.ceil(matchingRows.length / pageSize));
        currentPage = Math.min(currentPage, pageCount);
        var firstVisibleIndex = (currentPage - 1) * pageSize;
        var visibleRows = new Set(matchingRows.slice(firstVisibleIndex, firstVisibleIndex + pageSize));

        rows.forEach(function (row) {
            row.hidden = !visibleRows.has(row);
        });

        emptyRow.classList.toggle("hidden", matchingRows.length > 0);
        countLabel.textContent = matchingRows.length === 0
            ? "Menampilkan 0 dari 0 pengumuman"
            : "Menampilkan " + (firstVisibleIndex + 1) + "–"
                + Math.min(firstVisibleIndex + pageSize, matchingRows.length)
                + " dari " + matchingRows.length + " pengumuman";
        renderPagination(pageCount);
    }

    function closeModal() {
        modal.classList.add("hidden");
        if (activeAnnouncementButton) {
            activeAnnouncementButton.focus();
        }
    }

    searchInput.addEventListener("input", function () {
        currentPage = 1;
        filterAnnouncements();
    });
    categoryFilter.addEventListener("change", function () {
        currentPage = 1;
        filterAnnouncements();
    });
    resetButton.addEventListener("click", function () {
        searchInput.value = "";
        categoryFilter.value = "";
        currentPage = 1;
        filterAnnouncements();
        searchInput.focus();
    });
    pagination.addEventListener("click", function (event) {
        var button = event.target.closest("button[data-page]");
        if (!button || button.disabled) {
            return;
        }
        currentPage = Number(button.dataset.page);
        filterAnnouncements();
    });
    table.addEventListener("click", function (event) {
        var button = event.target.closest("[data-announcement-index]");
        if (!button) {
            return;
        }

        var announcement = announcements[Number(button.dataset.announcementIndex)];
        if (!announcement) {
            return;
        }

        activeAnnouncementButton = button;
        modalCategory.textContent = announcement.category;
        modalTitle.textContent = announcement.title;
        modalMeta.textContent = announcement.author + " · " + announcement.date;
        modalContent.textContent = announcement.content;
        modal.classList.remove("hidden");
        modalClose.focus();
    });
    modalClose.addEventListener("click", closeModal);
    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && !modal.classList.contains("hidden")) {
            closeModal();
        }
    });

    filterAnnouncements();
}());
