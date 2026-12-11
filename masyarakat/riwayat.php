<?php
$pageTitle = 'Riwayat Pengaduan';
require_once __DIR__ . '/_header.php';

$userId = (int) $_SESSION['user_id'];
$flashSuccess = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

$stmt = $pdo->prepare("
    SELECT id, kode_pengaduan, judul, kategori, status, tanggapan, created_at
    FROM pengaduan
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$userId]);
$pengaduanList = $stmt->fetchAll();
?>

<?php if ($flashSuccess !== ''): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-1"></i><?= e($flashSuccess) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card-clean">
    <div class="p-3 p-md-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
        <div>
            <h6 class="fw-bold text-navy mb-0">Riwayat Pengaduan Saya</h6>
            <small class="text-muted">Pantau status dan tanggapan admin atas setiap pengaduan Anda</small>
        </div>
        <a href="buat_pengaduan.php" class="btn btn-navy btn-sm px-3">
            <i class="bi bi-plus-circle me-1"></i>Buat Pengaduan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Pengaduan</th>
                    <th>Judul Pengaduan</th>
                    <th>Tanggal Pengaduan</th>
                    <th>Status</th>
                    <th>Tanggapan Admin</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pengaduanList)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary"></i>
                            Anda belum memiliki riwayat pengaduan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pengaduanList as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold text-navy"><?= e($row['kode_pengaduan']) ?></td>
                            <td>
                                <div class="fw-medium"><?= e($row['judul']) ?></div>
                                <small class="text-muted"><?= e($row['kategori']) ?></small>
                            </td>
                            <td class="small text-muted"><?= format_tanggal($row['created_at'], true) ?></td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td class="small">
                                <?php if (!empty($row['tanggapan'])): ?>
                                    <span class="text-success fw-semibold"><i class="bi bi-chat-dots-fill me-1"></i>Sudah ditanggapi</span>
                                <?php else: ?>
                                    <span class="text-muted fst-italic">Belum ada tanggapan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="detail_pengaduan.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/_footer.php'; ?>
