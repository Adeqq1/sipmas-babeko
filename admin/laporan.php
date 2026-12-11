<?php
$pageTitle = 'Laporan Pengaduan';
require_once __DIR__ . '/_header.php';

$tglDari   = trim($_GET['dari'] ?? '');
$tglSampai = trim($_GET['sampai'] ?? '');
$status    = trim($_GET['status'] ?? '');

$sql = "
    SELECT p.kode_pengaduan, p.judul, p.kategori, p.lokasi, p.tanggal_kejadian, p.status, p.tanggapan, p.created_at,
           u.nama AS nama_pelapor, u.nik
    FROM pengaduan p
    JOIN users u ON p.user_id = u.id
    WHERE 1=1
";
$params = [];

if ($tglDari !== '') {
    $sql .= " AND DATE(p.created_at) >= ?";
    $params[] = $tglDari;
}
if ($tglSampai !== '') {
    $sql .= " AND DATE(p.created_at) <= ?";
    $params[] = $tglSampai;
}
if (in_array($status, ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'], true)) {
    $sql .= " AND p.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$laporanList = $stmt->fetchAll();
?>

<!-- Filter & Tombol Cetak -->
<div class="card-clean p-3 p-md-4 mb-4 no-print">
    <form method="GET" action="" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Dari Tanggal</label>
            <input type="date" name="dari" class="form-control" value="<?= e($tglDari) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Sampai Tanggal</label>
            <input type="date" name="sampai" class="form-control" value="<?= e($tglSampai) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <?php foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $st): ?>
                    <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-navy flex-grow-1">
                <i class="bi bi-funnel me-1"></i>Filter
            </button>
            <a href="laporan.php" class="btn btn-light border">Reset</a>
            <button type="button" onclick="window.print()" class="btn btn-sky fw-semibold">
                <i class="bi bi-printer-fill me-1"></i>Cetak
            </button>
        </div>
    </form>
</div>

<!-- Header Khusus Print -->
<div class="print-header text-center mb-4 pb-3 border-bottom border-dark">
    <h4 class="fw-bold mb-1">LAPORAN PENGADUAN MASYARAKAT BABEKO</h4>
    <p class="mb-1">SIPMAS BABEKO &mdash; Sistem Informasi Pengaduan Masyarakat Babeko</p>
    <small>
        Periode: <?= $tglDari !== '' ? format_tanggal($tglDari) : 'Semua' ?> s/d <?= $tglSampai !== '' ? format_tanggal($tglSampai) : 'Semua' ?>
        | Status: <?= $status !== '' ? e($status) : 'Semua Status' ?>
        | Dicetak: <?= format_tanggal(date('Y-m-d H:i:s'), true) ?>
    </small>
</div>

<!-- Tabel Laporan -->
<div class="card-clean">
    <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center no-print">
        <div>
            <h6 class="fw-bold text-navy mb-0">Data Laporan Pengaduan</h6>
            <small class="text-muted">Total data ditemukan: <?= count($laporanList) ?> pengaduan</small>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-printer me-1"></i>Cetak Laporan
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Tanggal Masuk</th>
                    <th>Pelapor (NIK)</th>
                    <th>Judul &amp; Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Tanggapan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($laporanList)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            Tidak ada data pengaduan sesuai filter yang dipilih.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($laporanList as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold text-navy"><?= e($row['kode_pengaduan']) ?></td>
                            <td class="small"><?= format_tanggal($row['created_at']) ?></td>
                            <td class="small">
                                <div class="fw-semibold"><?= e($row['nama_pelapor']) ?></div>
                                <span class="text-muted"><?= e($row['nik']) ?></span>
                            </td>
                            <td class="small">
                                <div class="fw-semibold"><?= e($row['judul']) ?></div>
                                <span class="text-muted"><?= e($row['kategori']) ?></span>
                            </td>
                            <td class="small"><?= e($row['lokasi']) ?></td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td class="small"><?= !empty($row['tanggapan']) ? e($row['tanggapan']) : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/_footer.php'; ?>
