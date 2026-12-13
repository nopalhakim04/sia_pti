<section class="admin-module schedule-settings-module">
    <div class="admin-breadcrumb">
        <span>Beranda</span><span>/</span><span>Akademik</span><span>/</span><strong>Pengaturan Jadwal Perkuliahan</strong>
    </div>

    <div class="admin-tabs" role="tablist">
        <a class="active" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'pengaturan_jadwal', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>">Pengaturan Jadwal</a>
        <a href="<?= htmlspecialchars(route('legacy.home', ['page' => 'pengelolaan_kelas', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>">Daftar Kelas</a>
    </div>

    <div class="admin-two-column schedule-settings-layout">
        <section class="admin-panel">
            <header class="admin-panel-heading">
                <div><h2>Form Pengaturan Jadwal</h2><p>Lengkapi informasi hari, waktu, dan ruang untuk kelas yang dipilih.</p></div>
            </header>

            <form id="scheduleSettingsForm" class="admin-form">
                <div class="admin-field">
                    <label for="scheduleClass">Mata Kuliah / Kelas <em>*</em></label>
                    <select id="scheduleClass" required>
                        <option value="Pemrograman Web — IF204 A">Pemrograman Web — IF204 A</option>
                        <option value="Basis Data — IF203 A">Basis Data — IF203 A</option>
                        <option value="Rekayasa Perangkat Lunak — IF207 A">Rekayasa Perangkat Lunak — IF207 A</option>
                    </select>
                </div>

                <div class="admin-form-two-column">
                    <div class="admin-field">
                        <label for="scheduleDay">Hari Perkuliahan <em>*</em></label>
                        <select id="scheduleDay" required>
                            <option value="">Pilih hari</option>
                            <option>Senin</option><option>Selasa</option><option>Rabu</option><option>Kamis</option><option>Jumat</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="scheduleRoom">Ruang Kelas <em>*</em></label>
                        <select id="scheduleRoom" required>
                            <option value="">Pilih ruang kelas</option>
                            <option>Ruang 301</option><option>Ruang 302</option><option>Ruang 103</option><option>Lab. Komputer 1</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="scheduleStart">Jam Mulai <em>*</em></label>
                        <input id="scheduleStart" type="time" required>
                    </div>
                    <div class="admin-field">
                        <label for="scheduleEnd">Jam Selesai <em>*</em></label>
                        <input id="scheduleEnd" type="time" required>
                    </div>
                </div>

                <p class="form-footnote">* Wajib diisi. Pastikan jam selesai lebih besar dari jam mulai.</p>
                <div class="schedule-form-message hidden" id="scheduleFormMessage" role="status"></div>
                <div class="admin-form-actions">
                    <button class="admin-button secondary-button" type="reset">Reset</button>
                    <button class="admin-button primary-button" type="submit">Simpan Jadwal</button>
                </div>
            </form>
        </section>

        <aside class="schedule-guidance-column">
            <section class="admin-panel">
                <header class="admin-panel-heading">
                    <div><h2>Informasi Penjadwalan</h2><p>Perhatikan ketentuan sebelum menyimpan jadwal.</p></div>
                </header>
                <ul class="rule-list">
                    <li>Jam selesai harus setelah jam mulai.</li>
                    <li>Ruang kelas harus tersedia pada waktu tersebut.</li>
                    <li>Jadwal disimpan setelah seluruh data valid.</li>
                </ul>
            </section>

            <section class="admin-panel validation-panel">
                <header class="admin-panel-heading"><div><h2>Validasi Jadwal</h2></div></header>
                <div class="validation-checklist">
                    <div><span class="check-indicator"></span>Format waktu: HH:MM</div>
                    <div><span class="check-indicator"></span>Pemeriksaan bentrok ruang dan waktu</div>
                </div>
            </section>
        </aside>
    </div>

    <section class="admin-panel configured-schedule-panel">
        <div class="configured-intro">
            <h2>Jadwal yang Telah Diatur</h2>
            <p>Ringkasan jadwal perkuliahan yang sudah tersimpan.</p>
        </div>
        <article class="configured-schedule-card" id="configuredScheduleCard">
            <div class="configured-time"><strong>SENIN</strong><span>08:00–10:30</span></div>
            <div><strong>Pemrograman Web — IF204 A</strong><span>Ruang 301 · Contoh data jadwal</span></div>
            <span class="status-pill status-green">Tersimpan</span>
        </article>
    </section>
</section>
