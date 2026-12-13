<?php

$repeatCourses = [
    [
        'code' => 'IF232104',
        'course' => 'Dasar Sistem Digital',
        'attempts' => [
            ['period' => '2023.2', 'credits' => 3, 'semester' => 2, 'grade' => 'E'],
            ['period' => '2025/2026 Genap', 'credits' => 3, 'semester' => 6, 'grade' => 'B+'],
        ],
    ],
    [
        'code' => 'IF332103',
        'course' => 'Basis Data',
        'attempts' => [
            ['period' => '2024.1', 'credits' => 3, 'semester' => 3, 'grade' => 'E'],
            ['period' => '2025/2026 Ganjil', 'credits' => 3, 'semester' => 5, 'grade' => 'B'],
        ],
    ],
    [
        'code' => 'IF332104',
        'course' => 'Perancangan dan Analisa Algoritma',
        'attempts' => [
            ['period' => '2024.1', 'credits' => 3, 'semester' => 3, 'grade' => 'E'],
            ['period' => '2025/2026 Genap', 'credits' => 3, 'semester' => 6, 'grade' => 'A'],
        ],
    ],
    [
        'code' => 'IF332105',
        'course' => 'Sistem Operasi',
        'attempts' => [
            ['period' => '2024.1', 'credits' => 3, 'semester' => 3, 'grade' => 'E'],
            ['period' => '2025/2026 Genap', 'credits' => 3, 'semester' => 6, 'grade' => 'A'],
        ],
    ],
];

?>

<section class="learning-repeat-page">
    <header class="learning-progress-title">
        <div>
            <a class="learning-repeat-back-link" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'learning_progress', 'role' => 'mahasiswa']), ENT_QUOTES, 'UTF-8') ?>">
                <span aria-hidden="true">‹</span> Learning Progress
            </a>
            <h1>Mengulang</h1>
            <p class="learning-repeat-page-description">Riwayat perbaikan mata kuliah yang pernah diulang.</p>
        </div>
        <span class="learning-repeat-total"><?= count($repeatCourses) ?> mata kuliah</span>
    </header>

    <section class="learning-section">
        <div class="learning-repeat-table-wrapper">
            <table class="learning-repeat-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Periode</th>
                        <th>SKS</th>
                        <th>Smt</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($repeatCourses as $courseIndex => $course): ?>
                        <?php foreach ($course['attempts'] as $attemptIndex => $attempt): ?>
                            <tr class="<?= $attemptIndex === 0 ? 'repeat-course-start' : '' ?>">
                                <?php if ($attemptIndex === 0): ?>
                                    <td rowspan="<?= count($course['attempts']) ?>"><?= $courseIndex + 1 ?></td>
                                    <td rowspan="<?= count($course['attempts']) ?>"><?= htmlspecialchars($course['code']) ?></td>
                                    <td rowspan="<?= count($course['attempts']) ?>"><?= htmlspecialchars($course['course']) ?></td>
                                <?php endif; ?>
                                <td><?= htmlspecialchars($attempt['period']) ?></td>
                                <td><?= (int) $attempt['credits'] ?></td>
                                <td><?= (int) $attempt['semester'] ?></td>
                                <td><span class="learning-repeat-grade"><?= htmlspecialchars($attempt['grade']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>
