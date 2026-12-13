<?php

$riwayatPerubahan = [
    [
        'tanggal' => '03 November 2026 · 10.15',
        'judul' => 'Perubahan ruang kelas',
        'detail' => 'R.302 → R.301',
        'alasan' => 'Penyesuaian penggunaan ruang kelas.',
    ],
    [
        'tanggal' => '20 Oktober 2026 · 14.20',
        'judul' => 'Perubahan hari perkuliahan',
        'detail' => 'Kamis → Senin',
        'alasan' => 'Penyesuaian kegiatan akademik.',
    ],
];

?>

<div class="schedule-edit-page">
    <div class="schedule-breadcrumb">
        <span>Jadwal</span>
        <span>/</span>
        <span>Daftar Jadwal</span>
        <span>/</span>
        <span>Ubah Jadwal</span>
    </div>

    <a class="schedule-back-link" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'pengelolaan_kelas', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>">
        <span aria-hidden="true">‹</span> Kembali
    </a>

    <section class="schedule-summary card">
        <div class="summary-label">INFORMASI KELAS</div>
        <div class="summary-item">
            <strong>IF-203-A · Basis Data</strong>
            <span>Periode Akademik: 2026/2027 Ganjil</span>
        </div>
        <div class="summary-item">
            <span>Dosen Pengajar</span>
            <strong>Dr. Andi Pratama, M.Kom.</strong>
        </div>
        <div class="summary-item">
            <span>Jadwal Saat Ini</span>
            <strong>Senin, 09.00–09.40</strong>
            <small>R.302</small>
        </div>
    </section>

    <div class="schedule-edit-grid">
        <section class="card edit-form-card">
            <div class="card-header">
                <div>
                    <h3>Informasi Jadwal Baru</h3>
                    <p>Ubah bagian jadwal yang diperlukan. Semua kolom bertanda * wajib diisi.</p>
                </div>
            </div>

            <form id="formUbahJadwal" class="edit-form">
                <input type="hidden" id="mataKuliah" value="IF-203-A - Basis Data">
                <input type="hidden" id="dosen" value="Dr. Andi Pratama, M.Kom.">
                <input type="hidden" id="jadwalLama" value="Senin, 09:00 - 09:40, R.302">

                <div class="edit-fields-grid">
                    <div class="form-group">
                        <label for="hariBaru">Hari *</label>
                        <select id="hariBaru" required>
                            <option>Senin</option>
                            <option selected>Selasa</option>
                            <option>Rabu</option>
                            <option>Kamis</option>
                            <option>Jumat</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="ruangan">Ruang Kelas *</label>
                        <select id="ruangan" required>
                            <option>R.201</option>
                            <option>R.302</option>
                            <option selected>R.301</option>
                            <option>Lab. Komputer 1</option>
                            <option>Lab. Jaringan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jamMulai">Jam Mulai *</label>
                        <input type="time" id="jamMulai" value="11:00" required>
                    </div>

                    <div class="form-group">
                        <label for="jamSelesai">Jam Selesai *</label>
                        <input type="time" id="jamSelesai" value="13:20" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="alasan">Alasan Perubahan *</label>
                    <textarea id="alasan" rows="3" placeholder="Tuliskan alasan perubahan jadwal..." required></textarea>
                    <small class="field-help">Contoh: Penyesuaian penggunaan ruang kelas atau perubahan kebijakan akademik.</small>
                </div>

                <div class="edit-warning">
                    <strong><span aria-hidden="true">!</span> Periksa kembali jadwal sebelum menyimpan.</strong>
                    <span>Sistem akan memeriksa benturan ruang dan dosen secara otomatis.</span>
                </div>

                <div class="form-actions">
                    <a class="btn btn-secondary" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'pengelolaan_kelas', 'role' => 'admin']), ENT_QUOTES, 'UTF-8') ?>">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </section>

        <aside class="card edit-history-card">
            <div class="card-header">
                <div>
                    <h3>Riwayat Perubahan</h3>
                    <p>Catatan perubahan jadwal kelas ini.</p>
                </div>
            </div>

            <div class="schedule-conflict-backdrop hidden" id="scheduleConflictModal" role="dialog" aria-modal="true" aria-labelledby="conflictTitle">
                <section class="schedule-conflict-dialog">
                    <div class="conflict-heading">
                        <span class="conflict-icon" aria-hidden="true">!</span>
                        <div>
                            <h2 id="conflictTitle"></h2>
                            <p id="conflictSubtitle"></p>
                        </div>
                    </div>
                    <div class="conflict-details">
                        <strong id="conflictSummary"></strong>
                        <ul id="conflictItems"></ul>
                        <p id="conflictNotice"></p>
                    </div>
                    <div class="conflict-actions">
                        <button type="button" class="btn btn-secondary" id="conflictSecondary"></button>
                        <a class="btn btn-primary" id="conflictPrimary" href="#"></a>
                    </div>
                </section>
            </div>

            <div class="edit-history">
                <?php foreach ($riwayatPerubahan as $index => $item): ?>
                    <article class="edit-history-item">
                        <span class="history-dot <?= $index === 0 ? 'current' : '' ?>"></span>
                        <time><?= htmlspecialchars($item['tanggal']) ?></time>
                        <strong><?= htmlspecialchars($item['judul']) ?></strong>
                        <span><?= htmlspecialchars($item['detail']) ?></span>
                        <p>Alasan: <?= htmlspecialchars($item['alasan']) ?></p>
                        <small>Diubah oleh: Admin (A001)</small>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="history-note">
                <strong>Informasi pencatatan</strong>
                <p>Setiap perubahan tersimpan beserta waktu, alasan, dan akun admin yang melakukan perubahan.</p>
            </div>
        </aside>
    </div>
</div>
