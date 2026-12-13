<section class="admin-module add-class-module">
    <div class="admin-breadcrumb">
        <span>Beranda</span><span>/</span><span>Akademik</span><span>/</span>
        <a href="<?= htmlspecialchars(route('legacy.home', ['page' => 'pengelolaan_kelas', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>">Pengelolaan Kelas</a><span>/</span><strong>Tambah Kelas</strong>
    </div>

    <a class="admin-button back-button" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'pengelolaan_kelas', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>">
        <span aria-hidden="true">←</span> Kembali
    </a>

    <div class="admin-two-column add-class-layout">
        <section class="admin-panel add-class-form-panel">
            <header class="admin-panel-heading">
                <div>
                    <h2>Informasi Kelas</h2>
                    <p>Lengkapi informasi mata kuliah, kode kelas, dosen, dan kapasitas.</p>
                </div>
            </header>

            <form id="formTambahKelas" class="admin-form">
                <div class="admin-field">
                    <label for="courseOffering">Mata Kuliah yang Ditawarkan *</label>
                    <select id="courseOffering" required>
                        <option value="IF203" data-name="Basis Data" data-program="Teknik Informatika" data-sks="3">
                            Basis Data · IF203 · Teknik Informatika
                        </option>
                        <option value="IF201" data-name="Pemrograman Web" data-program="Teknik Informatika" data-sks="3">
                            Pemrograman Web · IF201 · Teknik Informatika
                        </option>
                        <option value="IF207" data-name="Rekayasa Perangkat Lunak" data-program="Teknik Informatika" data-sks="3">
                            Rekayasa Perangkat Lunak · IF207 · Teknik Informatika
                        </option>
                    </select>
                </div>

                <div class="course-info-strip">
                    <div class="course-main-info">
                        <small>INFORMASI MATA KULIAH</small>
                        <strong id="courseInfoName">Basis Data</strong>
                        <span id="courseInfoCode">IF203</span>
                    </div>
                    <div><small>Program Studi</small><strong id="courseInfoProgram">Teknik Informatika</strong></div>
                    <div><small>SKS</small><strong id="courseInfoSks">3 SKS</strong></div>
                    <div><small>Periode Akademik</small><strong>2026/1 · Aktif</strong></div>
                </div>

                <h3 class="admin-form-section-title">Pengaturan Kelas</h3>
                <div class="admin-form-two-column">
                    <div class="admin-field">
                        <label for="classCode">Kode Kelas *</label>
                        <div class="validation-input-wrap" id="classCodeWrap">
                            <input id="classCode" type="text" value="A" maxlength="5" required>
                            <span class="validation-mark" id="classCodeMark">✓</span>
                        </div>
                        <small class="field-validation success-validation" id="classCodeMessage">Kode kelas tersedia pada periode 2026/1.</small>
                    </div>

                    <div class="admin-field">
                        <label for="classLecturer">Dosen Pengajar *</label>
                        <select id="classLecturer" required>
                            <option value="Dr. Andi Pratama, M.Kom.">Dr. Andi Pratama, M.Kom.</option>
                            <option value="Dr. Rina Kartika, M.Kom.">Dr. Rina Kartika, M.Kom.</option>
                            <option value="Ir. Bambang Setiawan, M.Kom.">Ir. Bambang Setiawan, M.Kom.</option>
                            <option value="Belum ditetapkan">Belum ditetapkan</option>
                        </select>
                    </div>

                    <div class="admin-field">
                        <label for="classCapacity">Kapasitas Maksimum Mahasiswa *</label>
                        <input id="classCapacity" type="number" min="1" max="100" value="30" required>
                        <small class="field-help">Jumlah maksimum mahasiswa yang dapat mengikuti kelas ini.</small>
                    </div>

                    <div class="validation-summary" id="classReadiness">
                        <strong><span>✓</span> Data kelas siap diperiksa</strong>
                        <small>Pastikan dosen dan kapasitas sudah sesuai sebelum menyimpan.</small>
                    </div>
                </div>

                <footer class="admin-form-actions">
                    <a class="admin-button secondary-button" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'pengelolaan_kelas', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>">Batal</a>
                    <button class="admin-button primary-button" id="saveClassButton" type="submit">Simpan Kelas</button>
                </footer>
                <div class="admin-toast success-toast hidden" id="classCreatedNotice" role="status">
                    <span class="toast-icon">✓</span>
                    <div><strong>Kelas berhasil ditambahkan</strong><span>Data kelas tersimpan untuk periode akademik aktif.</span></div>
                </div>
            </form>
        </section>

        <aside class="add-class-aside">
            <section class="admin-panel class-summary-panel">
                <header class="admin-panel-heading">
                    <div><h2>Ringkasan Kelas</h2><p>Periksa kembali informasi sebelum menyimpan.</p></div>
                </header>
                <dl class="summary-list">
                    <div><dt>Mata Kuliah</dt><dd id="summaryCourse">Basis Data (IF203)</dd></div>
                    <div><dt>Kelas</dt><dd id="summaryClass">A</dd></div>
                    <div><dt>Dosen</dt><dd id="summaryLecturer">Dr. Andi Pratama</dd></div>
                    <div><dt>Kapasitas</dt><dd><span id="summaryCapacity">30</span> mahasiswa</dd></div>
                    <div><dt>Periode</dt><dd>2026/1 · Aktif</dd></div>
                </dl>
            </section>

            <section class="admin-panel guide-panel">
                <header class="admin-panel-heading">
                    <div><h2>Panduan Pengelolaan Kelas</h2><p>Pastikan data kelas memenuhi ketentuan berikut.</p></div>
                </header>
                <ul class="guide-list">
                    <li>Mata kuliah berasal dari offering periode aktif.</li>
                    <li>Kode kelas unik pada periode akademik.</li>
                    <li>Dosen pengajar sudah ditentukan.</li>
                    <li>Kapasitas diisi dengan angka yang valid.</li>
                </ul>
            </section>
        </aside>
    </div>
</section>
