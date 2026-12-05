<?php

$studentKrs = [
    ['code' => 'IF201', 'course' => 'Pemrograman Web', 'credits' => 3],
    ['code' => 'IF203', 'course' => 'Basis Data', 'credits' => 3],
    ['code' => 'IF204', 'course' => 'Jaringan Komputer', 'credits' => 3],
    ['code' => 'IF205', 'course' => 'Interaksi Manusia dan Komputer', 'credits' => 3],
    ['code' => 'IF207', 'course' => 'Rekayasa Perangkat Lunak', 'credits' => 3],
    ['code' => 'IF211', 'course' => 'Statistika', 'credits' => 3],
];
$studentKrsCredits = array_sum(array_column($studentKrs, 'credits'));
$krsHistory = [
    [
        'period' => '2025/2026 Genap',
        'status' => 'Disetujui',
        'courses' => [
            ['code' => 'IF201', 'course' => 'Pemrograman Web', 'credits' => 3],
            ['code' => 'IF203', 'course' => 'Basis Data', 'credits' => 3],
            ['code' => 'IF204', 'course' => 'Jaringan Komputer', 'credits' => 3],
            ['code' => 'IF205', 'course' => 'Interaksi Manusia dan Komputer', 'credits' => 3],
            ['code' => 'IF207', 'course' => 'Rekayasa Perangkat Lunak', 'credits' => 3],
            ['code' => 'IF211', 'course' => 'Statistika', 'credits' => 3],
        ],
    ],
    [
        'period' => '2025/2026 Ganjil',
        'status' => 'Disetujui',
        'courses' => [
            ['code' => 'IF201', 'course' => 'Pemrograman Web', 'credits' => 3],
            ['code' => 'IF203', 'course' => 'Basis Data', 'credits' => 3],
            ['code' => 'IF204', 'course' => 'Jaringan Komputer', 'credits' => 3],
            ['code' => 'IF301', 'course' => 'Sistem Digital', 'credits' => 3],
            ['code' => 'IF305', 'course' => 'Interaksi Manusia dan Komputer', 'credits' => 3],
        ],
    ],
    [
        'period' => '2024/2025 Genap',
        'status' => 'Disetujui',
        'courses' => [
            ['code' => 'IF101', 'course' => 'Algoritma dan Pemrograman', 'credits' => 3],
            ['code' => 'IF102', 'course' => 'Kalkulus', 'credits' => 3],
            ['code' => 'IF103', 'course' => 'Struktur Data', 'credits' => 3],
            ['code' => 'IF104', 'course' => 'Matematika Diskrit', 'credits' => 3],
        ],
    ],
];

?>

<section class="student-krs-page">
    <div class="student-krs-card" aria-labelledby="studentKrsTitle">
        <header class="student-krs-heading">
            <div>
                <span class="student-krs-eyebrow">RENCANA STUDI · 2026/2027 GANJIL</span>
                <h1 id="studentKrsTitle">Kartu Rencana Studi (KRS)</h1>
                <p>Pilih mata kuliah yang akan Anda ambil pada periode akademik ini.</p>
            </div>
            <div class="student-krs-heading-actions">
                <span class="student-krs-status" id="studentKrsStatus">KRS Disetujui</span>
                <button type="button" class="student-krs-edit-button" id="studentKrsEditButton">Isi / Ubah KRS</button>
            </div>
        </header>

        <div id="studentKrsReadView">
            <div class="student-krs-summary">
                <div>
                    <strong id="studentKrsCourseCount"><?= count($studentKrs) ?></strong>
                    <span>Mata Kuliah</span>
                </div>
                <div>
                    <strong id="studentKrsCreditCount"><?= $studentKrsCredits ?></strong>
                    <span>Total SKS</span>
                </div>
                <div>
                    <strong>2026/2027</strong>
                    <span>Periode Akademik</span>
                </div>
            </div>

            <div class="student-krs-course-list" id="studentKrsCourseList">
                <?php foreach ($studentKrs as $course): ?>
                    <article class="student-krs-course" data-course-code="<?= htmlspecialchars($course['code']) ?>">
                        <span class="student-krs-course-code"><?= htmlspecialchars($course['code']) ?></span>
                        <strong><?= htmlspecialchars($course['course']) ?></strong>
                        <span><?= (int) $course['credits'] ?> SKS</span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <form class="student-krs-form hidden" id="studentKrsForm">
            <p class="student-krs-form-intro">Pilih mata kuliah yang ingin diambil pada periode ini.</p>
            <div class="student-krs-selection-list">
                <?php foreach ($studentKrs as $course): ?>
                    <label class="student-krs-choice">
                        <input
                            type="checkbox"
                            name="studentKrsCourse"
                            value="<?= htmlspecialchars($course['code']) ?>"
                            data-course-name="<?= htmlspecialchars($course['course']) ?>"
                            data-credits="<?= (int) $course['credits'] ?>"
                            checked>
                        <span class="student-krs-course-code"><?= htmlspecialchars($course['code']) ?></span>
                        <strong><?= htmlspecialchars($course['course']) ?></strong>
                        <span><?= (int) $course['credits'] ?> SKS</span>
                    </label>
                <?php endforeach; ?>
            </div>
            <p class="student-krs-selection-total">Total pilihan: <strong id="studentKrsSelectionTotal"><?= $studentKrsCredits ?></strong> SKS</p>
            <p class="student-krs-validation hidden" id="studentKrsValidation" role="alert"></p>
            <div class="student-krs-form-actions">
                <button type="button" class="student-krs-cancel-button" id="studentKrsCancelButton">Batal</button>
                <button type="submit" class="student-krs-save-button">Simpan KRS</button>
            </div>
        </form>
    </div>

    <section class="student-krs-history-card" aria-labelledby="studentKrsHistoryTitle">
        <header class="student-krs-history-heading">
            <div>
                <h2 id="studentKrsHistoryTitle">Riwayat KRS</h2>
                <p>Daftar rencana studi yang telah Anda ambil pada semester sebelumnya.</p>
            </div>
        </header>
        <div class="student-krs-history-table-wrapper">
            <table class="student-krs-history-table">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Mata Kuliah</th>
                        <th>Total SKS</th>
                        <th>Status</th>
                        <th>Rincian</th>
                    </tr>
                </thead>
                <tbody id="studentKrsHistoryBody">
                    <?php foreach ($krsHistory as $history): ?>
                        <?php $historyCredits = array_sum(array_column($history['courses'], 'credits')); ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($history['period']) ?></strong></td>
                            <td><?= count($history['courses']) ?> mata kuliah</td>
                            <td><?= $historyCredits ?> SKS</td>
                            <td><span class="student-krs-history-status"><?= htmlspecialchars($history['status']) ?></span></td>
                            <td>
                                <details class="student-krs-history-details">
                                    <summary>Lihat mata kuliah</summary>
                                    <ul>
                                        <?php foreach ($history['courses'] as $course): ?>
                                            <li><?= htmlspecialchars($course['code'] . ' · ' . $course['course']) ?> (<?= (int) $course['credits'] ?> SKS)</li>
                                        <?php endforeach; ?>
                                    </ul>
                                </details>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>
