<?php
$pageTitle = 'Buat Pengaduan';
require_once __DIR__ . '/_header.php';

$userId = (int) $_SESSION['user_id'];
$kategoriList = daftar_kategori();
$errors = [];

$old = [
    'judul'            => '',
    'kategori'         => '',
    'isi_pengaduan'    => '',
    'lokasi'           => '',
    'tanggal_kejadian' => date('Y-m-d'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['judul']            = trim($_POST['judul'] ?? '');
    $old['kategori']         = trim($_POST['kategori'] ?? '');
    $old['isi_pengaduan']    = trim($_POST['isi_pengaduan'] ?? '');
    $old['lokasi']           = trim($_POST['lokasi'] ?? '');
    $old['tanggal_kejadian'] = trim($_POST['tanggal_kejadian'] ?? '');

    if ($old['judul'] === '') {
        $errors[] = 'Judul pengaduan wajib diisi.';
    }
    if (!in_array($old['kategori'], $kategoriList, true)) {
        $errors[] = 'Pilih kategori pengaduan yang valid.';
    }
    if ($old['isi_pengaduan'] === '') {
        $errors[] = 'Isi pengaduan wajib diisi.';
    }
    if ($old['lokasi'] === '') {
        $errors[] = 'Lokasi kejadian wajib diisi.';
    }
    if ($old['tanggal_kejadian'] === '') {
        $errors[] = 'Tanggal kejadian wajib diisi.';
    }

    // Validasi upload foto bukti (opsional atau jika diunggah)
    $namaFoto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Terjadi kesalahan saat mengunggah foto.';
        } else {
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $fileSize = (int) $_FILES['foto']['size'];

            if (!in_array($ext, $allowedExt, true)) {
                $errors[] = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
            } elseif ($fileSize > 2 * 1024 * 1024) {
                $errors[] = 'Ukuran foto maksimal 2 MB.';
            } else {
                $uploadDir = __DIR__ . '/../uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $namaFoto = 'bukti_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $namaFoto)) {
                    $errors[] = 'Gagal menyimpan file foto ke server.';
                    $namaFoto = null;
                }
            }
        }
    }

    if (empty($errors)) {
        $kodePengaduan = 'ADU-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("
                INSERT INTO pengaduan (kode_pengaduan, user_id, judul, kategori, isi_pengaduan, lokasi, tanggal_kejadian, foto, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Menunggu')
            ");
            $stmt->execute([
                $kodePengaduan,
                $userId,
                $old['judul'],
                $old['kategori'],
                $old['isi_pengaduan'],
                $old['lokasi'],
                $old['tanggal_kejadian'],
                $namaFoto,
            ]);

            $pengaduanId = (int) $pdo->lastInsertId();

            $stmtRiwayat = $pdo->prepare("
                INSERT INTO riwayat_status (pengaduan_id, status, keterangan)
                VALUES (?, 'Menunggu', ?)
            ");
            $stmtRiwayat->execute([
                $pengaduanId,
                'Pengaduan diterima sistem dan menunggu verifikasi admin.',
            ]);

            $pdo->commit();
            $_SESSION['flash_success'] = "Pengaduan berhasil dikirim dengan nomor {$kodePengaduan}.";
            header('Location: riwayat.php');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            if ($namaFoto && file_exists(__DIR__ . '/../uploads/' . $namaFoto)) {
                unlink(__DIR__ . '/../uploads/' . $namaFoto);
            }
            $errors[] = 'Gagal menyimpan pengaduan. Silakan coba lagi.';
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card-clean p-4 p-md-5">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold text-navy mb-1">Formulir Pengaduan Masyarakat</h5>
                    <small class="text-muted">Lengkapi detail pengaduan dengan jelas agar admin dapat segera menindaklanjuti.</small>
                </div>
                <a href="riwayat.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3 small">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label fw-semibold small">Judul Pengaduan <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="<?= e($old['judul']) ?>" placeholder="Contoh: Jalan Rusak di Dusun Babeko" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold small">Kategori Pengaduan <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategoriList as $kat): ?>
                                <option value="<?= e($kat) ?>" <?= $old['kategori'] === $kat ? 'selected' : '' ?>>
                                    <?= e($kat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label fw-semibold small">Lokasi Kejadian <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control" value="<?= e($old['lokasi']) ?>" placeholder="Contoh: Jl. Poros Babeko RT 02 / RW 01" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold small">Tanggal Kejadian <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kejadian" class="form-control" value="<?= e($old['tanggal_kejadian']) ?>" max="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Isi Pengaduan <span class="text-danger">*</span></label>
                        <textarea name="isi_pengaduan" class="form-control" rows="5" placeholder="Jelaskan kronologi atau detail permasalahan secara lengkap..." required><?= e($old['isi_pengaduan']) ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Upload Foto Bukti (JPG, PNG, WEBP - Maks. 2MB)</label>
                        <input type="file" name="foto" id="fotoInput" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <div id="fotoPreviewContainer" class="mt-3 d-none">
                            <small class="text-muted d-block mb-1">Pratinjau Foto:</small>
                            <img id="fotoPreview" src="" alt="Preview Foto Bukti" class="img-thumbnail" style="max-height: 220px;">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <button type="reset" class="btn btn-light border px-4">Reset</button>
                    <button type="submit" class="btn btn-navy px-4 fw-semibold">
                        <i class="bi bi-send-fill me-1"></i>Kirim Pengaduan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/_footer.php'; ?>
