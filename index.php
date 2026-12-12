<?php
require_once __DIR__ . '/config/database.php';

// Ambil ringkasan statistik publik secara aman
$stats = [
    'total'    => 0,
    'diproses' => 0,
    'selesai'  => 0,
];

try {
    $stmt = $pdo->query("
        SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) AS diproses,
            SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
        FROM pengaduan
    ");
    $row = $stmt->fetch();
    if (is_array($row)) {
        $stats['total']    = isset($row['total']) ? (int) $row['total'] : 0;
        $stats['diproses'] = isset($row['diproses']) ? (int) $row['diproses'] : 0;
        $stats['selesai']  = isset($row['selesai']) ? (int) $row['selesai'] : 0;
    }
} catch (PDOException $e) {
    // Biarkan 0 jika tabel belum diisi
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPMAS BABEKO - Sistem Informasi Pengaduan Masyarakat Babeko</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-landing sticky-top border-bottom border-white border-opacity-10">
        <div class="container py-1">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
                <span class="bg-info bg-opacity-25 text-info rounded-3 px-2 py-1">
                    <i class="bi bi-megaphone-fill"></i>
                </span>
                <span>SIPMAS <span class="text-info">BABEKO</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navLanding">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navLanding">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="#fitur">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="#alur">Alur Pengaduan</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3 ms-lg-2" href="auth/login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sky btn-sm px-3 fw-semibold" href="auth/register.php">
                            <i class="bi bi-person-plus me-1"></i>Daftar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container position-relative">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-badge mb-3">
                        <i class="bi bi-shield-check"></i>
                        <span>Layanan Aspirasi &amp; Pengaduan Resmi Masyarakat Babeko</span>
                    </div>
                    <h1 class="display-5 fw-bold mb-3">
                        Sampaikan Pengaduan Anda dengan Mudah, Cepat, dan Transparan.
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        SIPMAS BABEKO hadir sebagai wadah komunikasi langsung antara masyarakat Babeko dan admin untuk menangani permasalahan lingkungan, infrastruktur, dan pelayanan publik.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <?php if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'masyarakat'): ?>
                            <a href="masyarakat/dashboard.php" class="btn btn-sky btn-lg px-4 fw-semibold">
                                <i class="bi bi-speedometer2 me-2"></i>Ke Dashboard Saya
                            </a>
                        <?php else: ?>
                            <a href="auth/register.php" class="btn btn-sky btn-lg px-4 fw-semibold">
                                <i class="bi bi-pencil-square me-2"></i>Buat Pengaduan Sekarang
                            </a>
                            <a href="auth/login.php" class="btn btn-outline-light btn-lg px-4">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login Masyarakat
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-card p-4">
                        <h5 class="fw-semibold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-bar-chart-fill text-info"></i>
                            Statistik Pengaduan Terkini
                        </h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="bg-white bg-opacity-10 rounded-3 p-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-white-50 d-block">Total Pengaduan Masuk</small>
                                        <span class="fs-3 fw-bold"><?= $stats['total'] ?></span>
                                    </div>
                                    <i class="bi bi-inbox-fill fs-2 text-info"></i>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-white bg-opacity-10 rounded-3 p-3">
                                    <small class="text-white-50 d-block">Sedang Diproses</small>
                                    <span class="fs-4 fw-bold"><?= $stats['diproses'] ?></span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-white bg-opacity-10 rounded-3 p-3">
                                    <small class="text-white-50 d-block">Telah Selesai</small>
                                    <span class="fs-4 fw-bold"><?= $stats['selesai'] ?></span>
                                </div>
                            </div>
                        </div>
                        <hr class="border-white border-opacity-25 my-3">
                        <div class="d-flex justify-content-between align-items-center small">
                            <span class="text-white-50">Petugas / Admin?</span>
                            <a href="auth/login.php" class="text-info text-decoration-none fw-semibold">
                                Login Admin <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur Unggulan -->
    <section id="fitur" class="py-5 bg-white">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="badge bg-sky-soft text-navy px-3 py-2 rounded-pill mb-2 fw-semibold">Keunggulan Layanan</span>
                <h2 class="fw-bold text-navy">Mengapa Menggunakan SIPMAS BABEKO?</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Dirancang agar setiap laporan masyarakat tercatat rapi, mudah dipantau, dan mendapatkan tanggapan yang jelas.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-clean p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-send-check"></i>
                        </div>
                        <h5 class="fw-bold text-navy">Pelaporan Praktis</h5>
                        <p class="text-muted mb-0">
                            Kirim pengaduan lengkap dengan lokasi, tanggal kejadian, dan foto bukti langsung dari laptop maupun smartphone.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-clean p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h5 class="fw-bold text-navy">Pantau Status Real-Time</h5>
                        <p class="text-muted mb-0">
                            Setiap laporan memiliki status jelas: Menunggu, Diproses, Selesai, atau Ditolak beserta riwayat perubahannya.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-clean p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-chat-left-text"></i>
                        </div>
                        <h5 class="fw-bold text-navy">Tanggapan Resmi Admin</h5>
                        <p class="text-muted mb-0">
                            Masyarakat dapat melihat tanggapan langsung dari admin pada halaman detail masing-masing pengaduan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Pengaduan -->
    <section id="alur" class="py-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="badge bg-sky-soft text-navy px-3 py-2 rounded-pill mb-2 fw-semibold">Cara Kerja</span>
                <h2 class="fw-bold text-navy">Alur Penyampaian Pengaduan</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card-clean p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="step-circle">1</span>
                            <h6 class="fw-bold text-navy mb-0">Registrasi &amp; Login</h6>
                        </div>
                        <p class="text-muted small mb-0">Daftar menggunakan NIK dan data diri yang valid, lalu masuk ke akun Anda.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card-clean p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="step-circle">2</span>
                            <h6 class="fw-bold text-navy mb-0">Tulis Pengaduan</h6>
                        </div>
                        <p class="text-muted small mb-0">Isi judul, kategori, kronologi, lokasi, tanggal kejadian, dan unggah foto bukti.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card-clean p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="step-circle">3</span>
                            <h6 class="fw-bold text-navy mb-0">Verifikasi Admin</h6>
                        </div>
                        <p class="text-muted small mb-0">Admin memeriksa laporan, memperbarui status, dan memberikan tanggapan tindak lanjut.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card-clean p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="step-circle">4</span>
                            <h6 class="fw-bold text-navy mb-0">Selesai &amp; Terpantau</h6>
                        </div>
                        <p class="text-muted small mb-0">Lihat hasil penyelesaian dan riwayat status langsung di menu Riwayat Pengaduan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 text-white text-center" style="background-color: var(--navy-dark);">
        <div class="container">
            <p class="mb-1 fw-semibold">SIPMAS BABEKO &mdash; Sistem Informasi Pengaduan Masyarakat Babeko</p>
            <small class="text-white-50">&copy; <?= date('Y') ?> Pemerintah / Layanan Pengaduan Masyarakat Babeko. All rights reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
