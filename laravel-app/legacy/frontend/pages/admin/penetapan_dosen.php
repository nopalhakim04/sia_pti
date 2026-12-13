<section class="admin-module lecturer-assignment-module">
    <div class="admin-breadcrumb">
        <span>Beranda</span><span>/</span><span>Akademik</span><span>/</span><strong>Penetapan Dosen Pengajar</strong>
    </div>

    <div class="admin-toolbar lecturer-toolbar">
        <label class="admin-search">
            <span aria-hidden="true">⌕</span>
            <input id="lecturerSearch" type="search" placeholder="Cari mata kuliah atau kelas...">
        </label>
        <select id="lecturerProgramFilter" aria-label="Filter program studi">
            <option value="">Semua Program Studi</option><option>Teknik Informatika</option>
        </select>
        <select id="lecturerStatusFilter" aria-label="Filter status dosen">
            <option value="">Semua Status</option><option>Sudah ditetapkan</option><option>Belum ditetapkan</option>
        </select>
        <button class="admin-button primary-button" id="openAssignLecturer" type="button"><span>+</span> Tetapkan Dosen</button>
    </div>

    <div class="admin-stat-grid">
        <article class="admin-stat-card"><span class="stat-symbol blue-symbol">▯</span><div><small>Total kelas</small><strong>24</strong></div></article>
        <article class="admin-stat-card"><span class="stat-symbol green-symbol">♙</span><div><small>Sudah memiliki dosen</small><strong>18</strong></div></article>
        <article class="admin-stat-card"><span class="stat-symbol orange-symbol">◷</span><div><small>Belum ditetapkan</small><strong>6</strong></div></article>
    </div>

    <section class="admin-panel lecturer-table-panel">
        <header class="admin-panel-heading">
            <div><h2>Daftar Penetapan Dosen</h2><p>Daftar kelas dan dosen pengajar yang telah ditetapkan.</p></div>
        </header>
        <div class="admin-table-scroll">
            <table class="admin-table lecturer-table" id="lecturerTable">
                <thead><tr><th>Mata Kuliah</th><th>Kelas</th><th>Dosen Pengajar</th><th>Status Dosen</th><th>Status Penetapan</th><th>Aksi</th></tr></thead>
                <tbody>
                    <tr data-program="Teknik Informatika" data-status="Sudah ditetapkan">
                        <td><strong>Pemrograman Web</strong><small>IF204</small></td><td>A</td><td>Dr. Budi Santoso, S.Kom., M.Kom.</td>
                        <td><span class="status-pill status-green">● Aktif</span></td><td><span class="status-pill status-green">Ditugaskan</span></td>
                        <td><button class="table-action assign-row-button" data-course="Pemrograman Web — IF204 A" type="button">Ubah</button></td>
                    </tr>
                    <tr data-program="Teknik Informatika" data-status="Sudah ditetapkan">
                        <td><strong>Basis Data</strong><small>IF205</small></td><td>B</td><td>Rina Puspitasari, S.T., M.T.</td>
                        <td><span class="status-pill status-green">● Aktif</span></td><td><span class="status-pill status-green">Ditugaskan</span></td>
                        <td><button class="table-action assign-row-button" data-course="Basis Data — IF205 B" type="button">Ubah</button></td>
                    </tr>
                    <tr data-program="Teknik Informatika" data-status="Belum ditetapkan">
                        <td><strong>Analisis dan Perancangan Sistem</strong><small>IF306</small></td><td>A</td><td class="muted-cell">Belum ada dosen</td>
                        <td>—</td><td><span class="status-pill status-orange">Belum ditetapkan</span></td>
                        <td><button class="table-action assign-row-button" data-course="Analisis dan Perancangan Sistem — IF306 A" type="button">Tetapkan</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <footer class="admin-table-footer">
            <span id="lecturerListCount" data-count-label="kelas">Menampilkan 3 kelas tersedia</span>
            <nav class="pagination" data-table-pagination="lecturerTable" data-page-size="2" aria-label="Halaman daftar dosen"></nav>
        </footer>
    </section>

    <button class="admin-panel lecturer-history-link" type="button">
        <span class="history-symbol">◷</span>
        <span><strong>Riwayat Perubahan Dosen</strong><small>Lihat catatan perubahan dosen pengajar untuk setiap kelas.</small></span>
        <span class="table-action">Lihat riwayat</span>
    </button>

    <div class="admin-modal-backdrop hidden" id="assignLecturerModal" role="dialog" aria-modal="true" aria-labelledby="assignModalTitle">
        <div class="admin-modal">
            <button type="button" class="modal-close" id="closeAssignModal" aria-label="Tutup">×</button>
            <h2 id="assignModalTitle">Tetapkan Dosen Pengajar</h2>
            <p>Pilih dosen untuk kelas yang akan dikelola.</p>
            <form id="assignLecturerForm" class="admin-form">
                <div class="admin-field"><label for="assignCourse">Mata Kuliah / Kelas</label><input id="assignCourse" readonly value="Analisis dan Perancangan Sistem — IF306 A"></div>
                <div class="admin-field">
                    <label for="assignLecturer">Dosen Pengajar *</label>
                    <select id="assignLecturer" required>
                        <option value="">Pilih dosen</option><option>Dr. Budi Santoso, S.Kom., M.Kom.</option><option>Rina Puspitasari, S.T., M.T.</option><option>Dr. Andi Pratama, M.Kom.</option>
                    </select>
                </div>
                <div class="admin-form-actions">
                    <button class="admin-button secondary-button" id="cancelAssignLecturer" type="button">Batal</button>
                    <button class="admin-button primary-button" type="submit">Simpan Penetapan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-modal-backdrop hidden" id="lecturerHistoryModal" role="dialog" aria-modal="true" aria-labelledby="lecturerHistoryTitle">
        <div class="admin-modal">
            <button type="button" class="modal-close" id="closeLecturerHistory" aria-label="Tutup">×</button>
            <h2 id="lecturerHistoryTitle">Riwayat Perubahan Dosen</h2>
            <p class="role-academic-empty" id="lecturerHistoryEmpty">Belum ada perubahan dosen yang tercatat.</p>
            <ol id="lecturerHistoryList"></ol>
        </div>
    </div>
</section>
