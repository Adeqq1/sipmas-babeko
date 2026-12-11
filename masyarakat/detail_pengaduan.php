<?php
$pageTitle = 'Detail Pengaduan';
require_once __DIR__ . '/_header.php';

$userId = (int) $_SESSION['user_id'];
$id = (int) ($_GET['id'] ?? 0);

// Pastikan hanya mengambil pengaduan milik pengguna yang sedang login
$stmt = $pdo->prepare("
    SELECT *
    FROM pengaduan
    WHERE id = ? AND user_id = ?
    LIMIT 1
");
$stmt->execute([$id, $userId]);
$pengaduan = $stmt->fetch();

if (!$pengaduan) {
    echo '<div class="alert alert-danger">Data pengaduan tidak ditemukan atau Anda tidak memiliki akses.</div>';
    echo '<a href="riwayat.php" class="btn btn-navy btn-sm">Kembali ke Riwayat</a>';
    require_once __DIR__ . '/_footer.php';
    exit;
}

// Ambil riwayat perubahan status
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
    <a href="riwayat.php" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-clean p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <span class="badge bg-sky-soft text-navy mb-2"><?= e($pengaduan['kode_pengaduan']) ?></span>
                    <h4 class="fw-bold text-navy mb-1"><?= e($pengaduan['judul']) ?></h4>
                    <small class="text-muted">
                        Dikirim pada <?= format_tanggal($pengaduan['created_at'], true) ?>
                    </small>
                </div>
                <div><?= status_badge($pengaduan['status']) ?></div>
            </div>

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

            <?php if (!empty($pengaduan['foto'])): ?>
                <div>
                    <h6 class="fw-bold text-navy">Foto Bukti</h6>
                    <a href="../uploads/<?= e($pengaduan['foto']) ?>" target="_blank">
                        <img src="../uploads/<?= e($pengaduan['foto']) ?>" alt="Foto Bukti" class="img-fluid rounded-3 border" style="max-height: 360px;">
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tanggapan Admin -->
        <div class="card-clean p-4">
            <h6 class="fw-bold text-navy mb-3">
                <i class="bi bi-chat-left-text-fill text-primary me-2"></i>Tanggapan Admin
            </h6>
            <?php if (!empty($pengaduan['tanggapan'])): ?>
                <div class="p-3 rounded-3 bg-sky-soft border border-info-subtle text-navy" style="white-space: pre-line;">
                    <?= e($pengaduan['tanggapan']) ?>
                </div>
            <?php else: ?>
                <div class="text-muted fst-italic small">Belum ada tanggapan dari admin.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-clean p-4">
            <h6 class="fw-bold text-navy mb-4">
                <i class="bi bi-clock-history me-2"></i>Riwayat Status
            </h6>
            <?php if (empty($riwayatStatus)): ?>
                <p class="text-muted small mb-0">Belum ada riwayat status.</p>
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
