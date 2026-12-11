<?php
$pageTitle = 'Data Pengaduan';
require_once __DIR__ . '/_header.php';

$statusFilter = trim($_GET['status'] ?? '');
$keyword = trim($_GET['q'] ?? '');

$sql = "
    SELECT p.id, p.kode_pengaduan, p.judul, p.kategori, p.status, p.created_at, u.nama AS nama_pelapor, u.nik
    FROM pengaduan p
    JOIN users u ON p.user_id = u.id
    WHERE 1=1
";
$params = [];

if (in_array($statusFilter, ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'], true)) {
    $sql .= " AND p.status = ?";
    $params[] = $statusFilter;
}

if ($keyword !== '') {
    $sql .= " AND (p.kode_pengaduan LIKE ? OR p.judul LIKE ? OR u.nama LIKE ?)";
    $like = '%' . $keyword . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pengaduanList = $stmt->fetchAll();
?>

<div class="card-clean mb-4 p-3 p-md-4">
    <form method="GET" action="" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Cari Pengaduan</label>
            <input type="text" name="q" class="form-control" value="<?= e($keyword) ?>" placeholder="Kode, judul, atau nama pelapor...">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Filter Status</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <?php foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $st): ?>
                    <option value="<?= $st ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-navy flex-grow-1">
                <i class="bi bi-search me-1"></i>Filter
            </button>
            <a href="pengaduan.php" class="btn btn-light border">Reset</a>
        </div>
    </form>
</div>

<div class="card-clean">
    <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-navy mb-0">Seluruh Data Pengaduan</h6>
            <small class="text-muted">Menampilkan <?= count($pengaduanList) ?> pengaduan</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Pelapor</th>
                    <th>Judul Pengaduan</th>
                    <th>Kategori</th>
                    <th>Tanggal Masuk</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pengaduanList)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            Tidak ada data pengaduan yang sesuai.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pengaduanList as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold text-navy"><?= e($row['kode_pengaduan']) ?></td>
                            <td>
                                <div class="fw-medium"><?= e($row['nama_pelapor']) ?></div>
                                <small class="text-muted">NIK: <?= e($row['nik']) ?></small>
                            </td>
                            <td><?= e($row['judul']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($row['kategori']) ?></span></td>
                            <td class="small text-muted"><?= format_tanggal($row['created_at'], true) ?></td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td class="text-end">
                                <a href="detail_pengaduan.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-navy">
                                    <i class="bi bi-eye me-1"></i>Detail &amp; Kelola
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
