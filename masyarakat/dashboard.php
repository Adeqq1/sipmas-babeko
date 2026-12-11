<?php
$pageTitle = 'Dashboard Masyarakat';
require_once __DIR__ . '/_header.php';

$userId = (int) $_SESSION['user_id'];

// Statistik pengaduan milik pengguna yang sedang login
$stmtStat = $pdo->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
        SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) AS diproses,
        SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
    FROM pengaduan
    WHERE user_id = ?
");
$stmtStat->execute([$userId]);
$stat = $stmtStat->fetch() ?: ['total' => 0, 'menunggu' => 0, 'diproses' => 0, 'selesai' => 0];

// 5 pengaduan terbaru milik pengguna
$stmtRecent = $pdo->prepare("
    SELECT id, kode_pengaduan, judul, kategori, status, created_at
    FROM pengaduan
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 5
");
$stmtRecent->execute([$userId]);
$recentList = $stmtRecent->fetchAll();
?>

<!-- Banner Selamat Datang -->
<div class="card-clean p-4 mb-4 border-0 text-white" style="background: linear-gradient(135deg, #0b1f33 0%, #123456 65%, #1e4d7b 100%);">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h4 class="fw-bold mb-1">Selamat Datang, <?= e($_SESSION['user_nama']) ?>!</h4>
            <p class="mb-0 text-white-50">Sampaikan aspirasi dan pengaduan Anda untuk kemajuan bersama di Babeko.</p>
        </div>
        <a href="buat_pengaduan.php" class="btn btn-sky fw-semibold px-4 flex-shrink-0">
            <i class="bi bi-plus-circle me-1"></i>Buat Pengaduan Baru
        </a>
    </div>
</div>

<!-- Card Statistik -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-semibold">Total Pengaduan</div>
                <div class="fs-2 fw-bold text-navy mt-1"><?= (int) $stat['total'] ?></div>
            </div>
            <div class="stat-icon bg-sky-soft text-navy">
                <i class="bi bi-file-earmark-text"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-semibold">Menunggu</div>
                <div class="fs-2 fw-bold text-warning mt-1"><?= (int) $stat['menunggu'] ?></div>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-semibold">Diproses</div>
                <div class="fs-2 fw-bold text-info mt-1"><?= (int) $stat['diproses'] ?></div>
            </div>
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-arrow-repeat"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-semibold">Selesai</div>
                <div class="fs-2 fw-bold text-success mt-1"><?= (int) $stat['selesai'] ?></div>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Pengaduan Terbaru -->
<div class="card-clean">
    <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-navy mb-0">Daftar Pengaduan Terbaru</h6>
            <small class="text-muted">5 pengaduan terakhir yang Anda kirimkan</small>
        </div>
        <a href="riwayat.php" class="btn btn-sm btn-outline-primary">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Nomor Pengaduan</th>
                    <th>Judul Pengaduan</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentList)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada pengaduan. Klik <strong>Buat Pengaduan Baru</strong> untuk mengirim laporan pertama Anda.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentList as $row): ?>
                        <tr>
                            <td class="fw-semibold text-navy"><?= e($row['kode_pengaduan']) ?></td>
                            <td><?= e($row['judul']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($row['kategori']) ?></span></td>
                            <td class="small text-muted"><?= format_tanggal($row['created_at']) ?></td>
                            <td><?= status_badge($row['status']) ?></td>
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
