<?php
$pageTitle = 'Detail & Kelola Pengaduan';
require_once __DIR__ . '/_header.php';

$id = (int) ($_GET['id'] ?? 0);
$errors = [];
$successMsg = '';

// Proses update status & tanggapan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statusBaru = trim($_POST['status'] ?? '');
    $tanggapan  = trim($_POST['tanggapan'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (!in_array($statusBaru, ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'], true)) {
        $errors[] = 'Status pengaduan tidak valid.';
    }

    if (empty($errors)) {
        $pdo->beginTransaction();
        try {
            $stmtUpd = $pdo->prepare("
                UPDATE pengaduan
                SET status = ?, tanggapan = ?
                WHERE id = ?
            ");
            $stmtUpd->execute([$statusBaru, $tanggapan !== '' ? $tanggapan : null, $id]);

            $ketRiwayat = $keterangan !== ''
                ? $keterangan
                : ($tanggapan !== '' ? $tanggapan : "Status diperbarui menjadi {$statusBaru} oleh admin.");

            $stmtHist = $pdo->prepare("
                INSERT INTO riwayat_status (pengaduan_id, status, keterangan)
                VALUES (?, ?, ?)
            ");
            $stmtHist->execute([$id, $statusBaru, $ketRiwayat]);

            $pdo->commit();
            $successMsg = 'Status dan tanggapan pengaduan berhasil diperbarui.';
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Terjadi kesalahan saat memperbarui data.';
        }
    }
}

$stmt = $pdo->prepare("
    SELECT p.*, u.nama AS nama_pelapor, u.nik, u.alamat AS alamat_pelapor, u.no_hp
    FROM pengaduan p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
    LIMIT 1
");
$stmt->execute([$id]);
$pengaduan = $stmt->fetch();

if (!$pengaduan) {
    echo '<div class="alert alert-danger">Data pengaduan tidak ditemukan.</div>';
    echo '<a href="pengaduan.php" class="btn btn-navy btn-sm">Kembali ke Data Pengaduan</a>';
    require_once __DIR__ . '/_footer.php';
    exit;
}

$stmtRiwayat = $pdo->prepare("
    SELECT status, keterangan, created_at
    FROM riwayat_status
    WHERE pengaduan_id = ?
    ORDER BY created_at DESC, id DESC
");
$stmtRiwayat->execute([$id]);
$riwayatStatus = $stmtRiwayat->fetchAll();
?>

<div class="mb-3">
    <a href="pengaduan.php" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Data Pengaduan
    </a>
</div>

<?php if ($successMsg !== ''): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-1"></i><?= e($successMsg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $err): ?>
            <div><?= e($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Detail Pengaduan -->
    <div class="col-lg-7">
        <div class="card-clean p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <span class="badge bg-sky-soft text-navy mb-2"><?= e($pengaduan['kode_pengaduan']) ?></span>
                    <h4 class="fw-bold text-navy mb-1"><?= e($pengaduan['judul']) ?></h4>
                    <small class="text-muted">Masuk pada <?= format_tanggal($pengaduan['created_at'], true) ?></small>
                </div>
                <div><?= status_badge($pengaduan['status']) ?></div>
            </div>

            <!-- Info Pelapor -->
            <div class="bg-light rounded-3 p-3 border mb-4">
                <h6 class="fw-bold text-navy mb-2 small text-uppercase">Informasi Pelapor</h6>
                <div class="row g-2 small">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Nama Pelapor</span>
                        <strong><?= e($pengaduan['nama_pelapor']) ?></strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">NIK</span>
                        <strong><?= e($pengaduan['nik']) ?></strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">No. HP</span>
                        <strong><?= e($pengaduan['no_hp']) ?></strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Alamat</span>
                        <strong><?= e($pengaduan['alamat_pelapor']) ?></strong>
                    </div>
                </div>
            </div>

            <!-- Info Kejadian -->
            <div class="row g-3 mb-4 small">
                <div class="col-sm-4">
                    <div class="text-muted">Kategori</div>
                    <div class="fw-semibold"><?= e($pengaduan['kategori']) ?></div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Tanggal Kejadian</div>
                    <div class="fw-semibold"><?= format_tanggal($pengaduan['tanggal_kejadian']) ?></div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Lokasi Kejadian</div>
                    <div class="fw-semibold"><?= e($pengaduan['lokasi']) ?></div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-navy">Isi Pengaduan</h6>
                <div class="p-3 bg-light rounded-3 border" style="white-space: pre-line;"><?= e($pengaduan['isi_pengaduan']) ?></div>
            </div>

            <div>
                <h6 class="fw-bold text-navy">Foto Bukti</h6>
                <?php if (!empty($pengaduan['foto'])): ?>
                    <a href="../uploads/<?= e($pengaduan['foto']) ?>" target="_blank">
                        <img src="../uploads/<?= e($pengaduan['foto']) ?>" alt="Foto Bukti" class="img-fluid rounded-3 border" style="max-height: 360px;">
                    </a>
                <?php else: ?>
                    <p class="text-muted small fst-italic mb-0">Pelapor tidak melampirkan foto bukti.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Form Kelola & Riwayat Status -->
    <div class="col-lg-5">
        <div class="card-clean p-4 mb-4">
            <h6 class="fw-bold text-navy mb-3">
                <i class="bi bi-sliders me-2"></i>Kelola Pengaduan
            </h6>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Pengaduan</label>
                    <select name="status" class="form-select" required>
                        <?php foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $st): ?>
                            <option value="<?= $st ?>" <?= $pengaduan['status'] === $st ? 'selected' : '' ?>>
                                <?= $st ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tanggapan Admin (Dilihat Masyarakat)</label>
                    <textarea name="tanggapan" class="form-control" rows="4" placeholder="Tuliskan tanggapan atau tindak lanjut untuk pelapor..."><?= e($pengaduan['tanggapan']) ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Catatan Riwayat Status (Opsional)</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Tim lapangan sedang menuju lokasi">
                </div>

                <button type="submit" class="btn btn-navy w-100 fw-semibold">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
            </form>
        </div>

        <div class="card-clean p-4">
            <h6 class="fw-bold text-navy mb-4">
                <i class="bi bi-clock-history me-2"></i>Riwayat Pengaduan
            </h6>
            <?php if (empty($riwayatStatus)): ?>
                <p class="text-muted small mb-0">Belum ada riwayat perubahan status.</p>
            <?php else: ?>
                <div class="timeline">
                    <?php foreach ($riwayatStatus as $rw): ?>
                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <div class="mb-1"><?= status_badge($rw['status']) ?></div>
                            <div class="small text-muted mb-1"><?= format_tanggal($rw['created_at'], true) ?></div>
                            <?php if (!empty($rw['keterangan'])): ?>
                                <p class="small mb-0 text-dark"><?= e($rw['keterangan']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/_footer.php'; ?>
