<?php

require_once __DIR__ . '/../../../backend/includes/lecturer_materials.php';
require_once __DIR__ . '/../../includes/lecturer_course_data.php';
require __DIR__ . '/../../includes/dosen_jadwal_data.php';

$classId = isset($_GET['kelas']) && is_string($_GET['kelas']) ? $_GET['kelas'] : '';
$courses = lecturerCourseData();
$course = $courses[$classId] ?? null;
$classSchedule = null;
foreach ($jadwal as $scheduledClass) {
    if ((string) $scheduledClass['id_kelas'] === $classId) {
        $classSchedule = $scheduledClass;
        break;
    }
}
$uploadError = '';
$uploadSuccess = '';

if ($course && $classSchedule) {
    try {
        $materials = lecturerMaterialRecords();
    } catch (Throwable $error) {
        error_log('Lecturer material data could not be loaded: ' . $error->getMessage());
        $materials = [];
        $uploadError = 'Data materi tidak dapat dimuat dari PostgreSQL. Periksa konfigurasi database.';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = trim($_POST['material_title'] ?? '');
        $file = $_FILES['material_file'] ?? null;
        $maxFileSize = 10 * 1024 * 1024;
        $allowedMimeTypes = [
            'pdf' => ['application/pdf'],
            'doc' => ['application/msword', 'application/x-ole-storage'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'ppt' => ['application/vnd.ms-powerpoint', 'application/x-ole-storage'],
            'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation'],
            'xls' => ['application/vnd.ms-excel', 'application/x-ole-storage'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            'png' => ['image/png'],
            'jpg' => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
        ];

        if ($title === '' || strlen($title) > 150) {
            $uploadError = 'Judul materi wajib diisi (maksimal 150 karakter).';
        } elseif (
            !$file
            || !isset($file['error'])
            || $file['error'] !== UPLOAD_ERR_OK
            || !isset($file['tmp_name'], $file['size'], $file['name'])
        ) {
            $uploadError = 'Pilih berkas materi yang valid untuk diunggah.';
        } elseif (!is_uploaded_file($file['tmp_name']) || $file['size'] <= 0 || $file['size'] > $maxFileSize) {
            $uploadError = 'Ukuran berkas harus lebih dari 0 dan maksimal 10 MB.';
        } else {
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
            $detectedMimeType = $fileInfo ? finfo_file($fileInfo, $file['tmp_name']) : false;
            if ($fileInfo) {
                finfo_close($fileInfo);
            }

            $validMimeType = isset($allowedMimeTypes[$extension])
                && $detectedMimeType
                && in_array($detectedMimeType, $allowedMimeTypes[$extension], true);

            if (
                !$validMimeType
                && in_array($extension, ['docx', 'pptx', 'xlsx'], true)
                && in_array($detectedMimeType, ['application/zip', 'application/x-zip-compressed'], true)
                && class_exists('ZipArchive')
            ) {
                $zip = new ZipArchive();
                if ($zip->open($file['tmp_name']) === true) {
                    $officeDocument = [
                        'docx' => 'word/document.xml',
                        'pptx' => 'ppt/presentation.xml',
                        'xlsx' => 'xl/workbook.xml',
                    ][$extension];
                    $validMimeType = $zip->locateName('[Content_Types].xml') !== false
                        && $zip->locateName($officeDocument) !== false;
                    $zip->close();
                }
            }

            if (!$validMimeType) {
                $uploadError = 'Format berkas tidak didukung atau isi berkas tidak sesuai ekstensi.';
            } else {
                $storagePath = lecturerMaterialStoragePath();
                if (!is_dir($storagePath) && !mkdir($storagePath, 0750, true) && !is_dir($storagePath)) {
                    $uploadError = 'Folder penyimpanan materi tidak dapat dibuat.';
                } else {
                    $materialId = bin2hex(random_bytes(16));
                    $storedName = $materialId . '.' . $extension;
                    $storedPath = $storagePath . '/' . $storedName;

                    if (!move_uploaded_file($file['tmp_name'], $storedPath)) {
                        $uploadError = 'Berkas materi gagal disimpan.';
                    } else {
                        $materials[] = [
                            'id' => $materialId,
                            'class_id' => $classId,
                            'course' => $course['matkul'],
                            'class' => $course['kelas'],
                            'title' => $title,
                            'file_name' => basename($file['name']),
                            'stored_name' => $storedName,
                            'uploaded_at' => date(DATE_ATOM),
                        ];
                        try {
                            lecturerMaterialSaveRecords($materials);
                            $uploadSuccess = 'Materi berhasil ditambahkan.';
                        } catch (Throwable $error) {
                            unlink($storedPath);
                            error_log('Lecturer material data could not be saved: ' . $error->getMessage());
                            $uploadError = 'Data materi gagal disimpan ke PostgreSQL.';
                        }
                    }
                }
            }
        }
    }

    $courseMaterials = array_values(array_filter($materials, function ($material) use ($classId) {
        return isset($material['class_id']) && (string) $material['class_id'] === (string) $classId;
    }));
    usort($courseMaterials, function ($left, $right) {
        return strcmp($right['uploaded_at'] ?? '', $left['uploaded_at'] ?? '');
    });
}

?>

<section class="lecturer-material-module">
    <nav class="lecturer-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= htmlspecialchars(route('legacy.home', ['page' => 'dashboard', 'role' => 'dosen']), ENT_QUOTES, 'UTF-8') ?>">Beranda</a>
        <span>/</span>
        <a href="<?= htmlspecialchars(route('legacy.home', ['page' => 'jadwal_dosen', 'role' => 'dosen']), ENT_QUOTES, 'UTF-8') ?>">Jadwal Mengajar</a>
        <span>/</span>
        <strong>Detail Mata Kuliah</strong>
    </nav>

    <?php if (!$course || !$classSchedule): ?>
        <section class="lecturer-material-empty" role="status">
            <h1>Mata kuliah tidak ditemukan</h1>
            <p>Pilih mata kuliah dari jadwal mengajar Anda.</p>
            <a class="lecturer-material-back" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'jadwal_dosen', 'role' => 'dosen']), ENT_QUOTES, 'UTF-8') ?>">Kembali ke jadwal</a>
        </section>
    <?php else: ?>
        <header class="lecturer-page-heading">
            <h1><?= htmlspecialchars($course['matkul']) ?></h1>
            <p><?= htmlspecialchars($course['kode']) ?> · <?= htmlspecialchars($course['kelas']) ?> · Periode 2026/2027 - Ganjil</p>
        </header>

        <dl class="lecturer-course-detail-grid" aria-label="Detail jadwal mata kuliah">
            <div><dt>Kode Mata Kuliah</dt><dd><?= htmlspecialchars($course['kode']) ?></dd></div>
            <div><dt>Kelas</dt><dd><?= htmlspecialchars($classSchedule['kelas']) ?></dd></div>
            <div><dt>Hari</dt><dd><?= htmlspecialchars($classSchedule['hari']) ?></dd></div>
            <div><dt>Waktu</dt><dd><?= htmlspecialchars($classSchedule['waktu']) ?></dd></div>
            <div><dt>Ruangan</dt><dd><?= htmlspecialchars($classSchedule['ruang']) ?></dd></div>
            <div><dt>Jumlah Peserta</dt><dd><?= number_format((int) $classSchedule['mahasiswa']) ?> mahasiswa</dd></div>
            <div><dt>Status Data</dt><dd><?= htmlspecialchars($classSchedule['status']) ?></dd></div>
        </dl>

        <section class="lecturer-attendance-options" aria-label="Pilihan presensi">
            <a class="lecturer-attendance-option" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'presensi_manual_dosen', 'role' => 'dosen', 'kelas' => $classId]), ENT_QUOTES, 'UTF-8') ?>">
                <span class="lecturer-attendance-icon" aria-hidden="true">✓</span>
                <span><strong>Absen Manual</strong><small>Pilih status kehadiran setiap mahasiswa.</small></span>
                <span class="lecturer-attendance-arrow" aria-hidden="true">›</span>
            </a>
            <a class="lecturer-attendance-option" href="<?= htmlspecialchars(route('legacy.home', ['page' => 'presensi_qr_dosen', 'role' => 'dosen', 'kelas' => $classId]), ENT_QUOTES, 'UTF-8') ?>">
                <span class="lecturer-attendance-icon is-qr" aria-hidden="true">▦</span>
                <span><strong>QR Absen</strong><small>Tampilkan kode QR untuk sesi perkuliahan.</small></span>
                <span class="lecturer-attendance-arrow" aria-hidden="true">›</span>
            </a>
        </section>

        <div class="lecturer-material-layout">
            <section class="lecturer-material-card">
                <header class="lecturer-material-card-heading">
                    <h2>Tambahkan Materi Perkuliahan</h2>
                    <p>Beri judul topik dan lampirkan file untuk mata kuliah ini.</p>
                </header>

                <?php if ($uploadError !== ''): ?>
                    <p class="lecturer-material-message is-error" role="alert"><?= htmlspecialchars($uploadError) ?></p>
                <?php elseif ($uploadSuccess !== ''): ?>
                    <p class="lecturer-material-message is-success" role="status"><?= htmlspecialchars($uploadSuccess) ?></p>
                <?php endif; ?>

                <form
                    class="lecturer-material-form"
                    method="post"
                    action="<?= htmlspecialchars(route('legacy.home', ['page' => 'materi_dosen', 'role' => 'dosen', 'kelas' => $classId]), ENT_QUOTES, 'UTF-8') ?>"
                    enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <label for="materialTitle">Judul materi</label>
                    <input
                        id="materialTitle"
                        name="material_title"
                        type="text"
                        maxlength="150"
                        placeholder="Contoh: Hari ini kita membahas SQA"
                        value="<?= htmlspecialchars($_POST['material_title'] ?? '') ?>"
                        required>

                    <label for="materialFile">Lampiran materi</label>
                    <input
                        id="materialFile"
                        name="material_file"
                        type="file"
                        accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg"
                        required>
                    <small>PDF, Word, PowerPoint, Excel, atau gambar · Maksimal 10 MB.</small>

                    <button class="lecturer-material-submit" type="submit">Unggah Materi</button>
                </form>
            </section>

            <section class="lecturer-material-card">
                <header class="lecturer-material-card-heading">
                    <h2>Materi <?= htmlspecialchars($course['matkul']) ?></h2>
                    <p><?= count($courseMaterials) ?> materi tersedia untuk kelas <?= htmlspecialchars($course['kelas']) ?>.</p>
                </header>

                <?php if (!$courseMaterials): ?>
                    <div class="lecturer-material-empty">
                        <strong>Belum ada materi</strong>
                        <p>Materi yang Anda unggah akan muncul di sini.</p>
                    </div>
                <?php else: ?>
                    <div class="lecturer-material-list">
                        <?php foreach ($courseMaterials as $material): ?>
                            <article class="lecturer-material-item">
                                <span class="lecturer-material-file-icon" aria-hidden="true">▤</span>
                                <div>
                                    <strong><?= htmlspecialchars($material['title'] ?? '') ?></strong>
                                    <span><?= htmlspecialchars($material['file_name'] ?? '') ?></span>
                                    <small><?= htmlspecialchars($material['class'] ?? $course['kelas']) ?> · <?= htmlspecialchars(date('d M Y, H:i', strtotime($material['uploaded_at'] ?? 'now'))) ?></small>
                                </div>
                                <a href="<?= htmlspecialchars(route('legacy.material.download', ['id' => $material['id']]), ENT_QUOTES, 'UTF-8') ?>">Unduh</a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    <?php endif; ?>
</section>
