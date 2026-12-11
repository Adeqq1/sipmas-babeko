<?php
$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/_header.php';

$stat = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
        SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) AS diproses,
        SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
    FROM pengaduan
")->fetch() ?: ['total' => 0, 'menunggu' => 0, 'diproses' => 0, 'selesai' => 0];

$totalMasyarakat = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$recentList = $pdo->query("
    SELECT p.id, p.kode_pengaduan, p.judul, p.kategori, p.status, p.created_at, u.nama AS nama_pelapor
    FROM pengaduan p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
    LIMIT 6
")->fetchAll();
?>

<!-- Card Statistik Admin -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-semibold">Total Pengaduan</div>
                <div class="fs-2 fw-bold text-navy mt-1"><?= (int) $stat['total'] ?></div>
            </div>
            <div class="stat-icon bg-sky-soft text-navy">
                <i class="bi bi-inbox-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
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
    <div class="col-sm-6 col-xl">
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
    <div class="col-sm-6 col-xl">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-semibold">Selesai</div>
                <div class="fs-2 fw-bold text-success mt-1"><?= (int) $stat['selesai'] ?></div>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-xl">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-semibold">Total Masyarakat</div>
                <div class="fs-2 fw-bold text-primary mt-1"><?= $totalMasyarakat ?></div>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Pengaduan Terbaru -->
<div class="card-clean">
    <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-navy mb-0">Daftar Pengaduan Terbaru</h6>
            <small class="text-muted">Laporan terbaru yang masuk dari masyarakat Babeko</small>
        </div>
        <a href="pengaduan.php" class="btn btn-sm btn-navy">
            Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelapor</th>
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
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada data pengaduan masuk.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentList as $row): ?>
                        <tr>
                            <td class="fw-semibold text-navy"><?= e($row['kode_pengaduan']) ?></td>
                            <td><?= e($row['nama_pelapor']) ?></td>
                            <td><?= e($row['judul']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($row['kategori']) ?></span></td>
                            <td class="small text-muted"><?= format_tanggal($row['created_at']) ?></td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td class="text-end">
                                <a href="detail_pengaduan.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>Kelola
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
