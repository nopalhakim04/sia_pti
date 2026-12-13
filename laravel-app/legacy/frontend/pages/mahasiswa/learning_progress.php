<?php

$gradeDetails = [
    'A' => [
        ['code' => 'IF322108', 'course' => 'Ilmu Data (IF B)'],
        ['code' => 'IF432104', 'course' => 'Keamanan Informasi (IF B)'],
        ['code' => 'IF332104', 'course' => 'Perancangan dan Analisa Algoritma (IF A)'],
        ['code' => 'IF332105', 'course' => 'Sistem Operasi'],
        ['code' => 'IF623014', 'course' => 'Penjaminan Mutu Perangkat Lunak (IF A)'],
        ['code' => 'IF633025', 'course' => 'Komputasi Awan'],
        ['code' => 'IF726104', 'course' => 'Kerja Praktek'],
    ],
    'A-' => [
        ['code' => 'IF201', 'course' => 'Pemrograman Web'],
        ['code' => 'IF211', 'course' => 'Statistika'],
        ['code' => 'IF305', 'course' => 'Interaksi Manusia dan Komputer'],
    ],
    'B+' => [
        ['code' => 'IF203', 'course' => 'Basis Data'],
        ['code' => 'IF204', 'course' => 'Jaringan Komputer'],
        ['code' => 'IF306', 'course' => 'Analisis dan Perancangan Sistem'],
    ],
    'B' => [
        ['code' => 'IF101', 'course' => 'Algoritma dan Pemrograman'],
        ['code' => 'IF202', 'course' => 'Struktur Data'],
    ],
    'B-' => [
        ['code' => 'IF301', 'course' => 'Sistem Digital'],
    ],
    'C' => [
        ['code' => 'IF102', 'course' => 'Kalkulus'],
    ],
    'D' => [],
    'E' => [],
];

$gradeCounts = array_map('count', $gradeDetails);
$gradeLabels = array_keys($gradeDetails);
$gpaSeries = [
    'ips' => [
        'label' => 'IPS',
        'values' => [2.75, 3.02, 3.16, 3.24, 3.38, 3.48, 3.61],
    ],
    'ipk' => [
        'label' => 'IPK',
        'values' => [2.61, 2.38, 2.46, 2.57, 2.66, 2.74, 2.79],
    ],
    'ipk-lulus' => [
        'label' => 'IPK Lulus',
        'values' => [2.40, 2.52, 2.56, 2.63, 2.71, 2.81, 2.87],
    ],
];

?>

<section class="learning-progress-page">
    <header class="learning-progress-title">
        <h1>Learning Progress</h1>
        <button type="button" class="learning-help-button" aria-label="Tentang Learning Progress" aria-expanded="false" aria-controls="learningProgressHelp">?</button>
        <p class="learning-help-text hidden" id="learningProgressHelp" role="status">
            Pilih batang nilai untuk melihat mata kuliah. Gunakan pilihan jenis indeks untuk mengganti grafik prestasi per semester.
        </p>
    </header>

    <section class="learning-student-banner">
        <strong><?= htmlspecialchars(auth()->user()->name, ENT_QUOTES, 'UTF-8') ?></strong>
        <p>Anda saat ini berada di <strong>semester 7</strong>.</p>
        <p>Berikut perkembangan akademik dan capaian nilai Anda.</p>
    </section>

    <section class="learning-section">
        <header class="learning-section-heading">
            <h2>Indeks Prestasi</h2>
            <p>Ringkasan nilai akademik hingga semester 7</p>
        </header>
        <div class="learning-gpa-cards">
            <article class="learning-gpa-card">
                <span>IPS</span>
                <strong>3.61</strong>
                <small>↗ +0.70</small>
            </article>
            <article class="learning-gpa-card">
                <span>IPK</span>
                <strong>3.79</strong>
                <small>↗ +0.46</small>
            </article>
            <article class="learning-gpa-card">
                <span>IPK Lulus</span>
                <strong>3.87</strong>
                <small>↗ +0.21</small>
            </article>
        </div>
    </section>

    <section class="learning-section">
        <header class="learning-section-heading">
            <h2>Kredit</h2>
            <p>Perolehan kredit sampai dengan semester sebelumnya</p>
        </header>
        <article class="learning-credit-card">
            <div class="learning-credit-total">
                <div>
                    <strong>Total kredit yang telah ditempuh</strong>
                    <span>Minimum lulus 144 kredit</span>
                </div>
                <strong>123</strong>
            </div>
            <div class="learning-credit-progress" role="progressbar" aria-label="Kredit yang telah ditempuh" aria-valuenow="112" aria-valuemin="0" aria-valuemax="144">
                <span style="width: 77.78%"></span>
            </div>
            <div class="learning-credit-breakdown">
                <span>Kredit lulus <strong>123</strong></span>
                <span>Kredit belum lulus <strong>3</strong></span>
            </div>
        </article>
    </section>

    <section class="learning-section">
        <header class="learning-section-heading">
            <h2>Perbandingan Nilai</h2>
            <p>Pilih kategori nilai untuk melihat daftar mata kuliah.</p>
        </header>
        <div class="learning-grade-chart" role="group" aria-label="Rincian nilai berdasarkan huruf">
            <?php foreach ($gradeLabels as $grade): ?>
                <button
                    type="button"
                    class="learning-grade-column"
                    data-grade="<?= htmlspecialchars($grade) ?>"
                    data-count="<?= $gradeCounts[$grade] ?>"
                    data-courses="<?= htmlspecialchars(json_encode($gradeDetails[$grade], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>"
                    aria-label="Nilai <?= htmlspecialchars($grade) ?>, <?= $gradeCounts[$grade] ?> mata kuliah">
                    <span class="learning-grade-count"><?= $gradeCounts[$grade] ?></span>
                    <span class="learning-grade-bar" style="--grade-height: <?= max(5, $gradeCounts[$grade] * 11) ?>px"></span>
                    <strong><?= htmlspecialchars($grade) ?></strong>
                </button>
            <?php endforeach; ?>
        </div>
    </section>

    <a class="learning-repeat-card" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'mengulang', 'role' => 'mahasiswa']), ENT_QUOTES, 'UTF-8') ?>">
        <span class="learning-repeat-card-icon" aria-hidden="true">↻</span>
        <span class="learning-repeat-card-copy">
            <strong>Mengulang</strong>
            <small>Riwayat perbaikan mata kuliah</small>
        </span>
        <span class="learning-repeat-card-count">4 mata kuliah</span>
        <span class="learning-repeat-card-arrow" aria-hidden="true">›</span>
    </a>

    <section class="learning-section learning-gpa-history">
        <header class="learning-section-heading learning-gpa-history-heading">
            <div>
                <h2>Detail IPK, IPS, dan IPK Lulus</h2>
                <p>Perkembangan indeks prestasi per semester</p>
            </div>
            <label>
                <span>Tampilkan</span>
                <select id="learningGpaType" aria-label="Pilih jenis indeks prestasi">
                    <?php foreach ($gpaSeries as $key => $series): ?>
                        <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($series['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </header>
        <div class="learning-chart-container">
            <svg id="learningGpaChart"
                 class="learning-gpa-chart"
                 viewBox="0 0 720 260"
                 role="img"
                 aria-label="Grafik IPS per semester"
                 data-series="<?= htmlspecialchars(json_encode($gpaSeries, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>">
                <g class="chart-grid-lines">
                    <line x1="48" y1="30" x2="700" y2="30"></line>
                    <line x1="48" y1="78" x2="700" y2="78"></line>
                    <line x1="48" y1="126" x2="700" y2="126"></line>
                    <line x1="48" y1="174" x2="700" y2="174"></line>
                    <line x1="48" y1="222" x2="700" y2="222"></line>
                </g>
                <g class="chart-y-labels">
                    <text x="8" y="34">4.0</text>
                    <text x="8" y="82">3.0</text>
                    <text x="8" y="130">2.0</text>
                    <text x="8" y="178">1.0</text>
                    <text x="8" y="226">0.0</text>
                </g>
                <path class="learning-chart-area"></path>
                <polyline class="learning-chart-line"></polyline>
                <g class="learning-chart-points"></g>
                <g class="chart-x-labels">
                    <?php for ($semester = 1; $semester <= 7; $semester++): ?>
                        <text x="<?= 48 + (($semester - 1) * 108) ?>" y="248"><?= $semester ?></text>
                    <?php endfor; ?>
                </g>
            </svg>
        </div>
    </section>
</section>

<div class="learning-grade-modal hidden" id="learningGradeModal" role="dialog" aria-modal="true" aria-labelledby="learningGradeModalTitle">
    <div class="learning-grade-modal-panel">
        <header>
            <div>
                <h2 id="learningGradeModalTitle">Detail Nilai</h2>
                <p><strong id="learningGradeSubjectCount">0</strong> Mata Kuliah <span>·</span> <strong id="learningGradeCreditCount">0</strong> Total SKS</p>
            </div>
            <button type="button" id="learningGradeModalClose" aria-label="Tutup detail nilai">×</button>
        </header>
        <ul id="learningGradeCourseList"></ul>
        <p class="learning-grade-empty hidden" id="learningGradeEmpty">Belum ada mata kuliah pada kategori nilai ini.</p>
    </div>
</div>
