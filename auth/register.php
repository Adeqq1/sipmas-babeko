<?php
require_once __DIR__ . '/../config/database.php';

if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'masyarakat') {
    header('Location: ../masyarakat/dashboard.php');
    exit;
}

$errors = [];
$old = [
    'nama'     => '',
    'nik'      => '',
    'alamat'   => '',
    'no_hp'    => '',
    'username' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nama']     = trim($_POST['nama'] ?? '');
    $old['nik']      = trim($_POST['nik'] ?? '');
    $old['alamat']   = trim($_POST['alamat'] ?? '');
    $old['no_hp']    = trim($_POST['no_hp'] ?? '');
    $old['username'] = trim($_POST['username'] ?? '');
    $password        = $_POST['password'] ?? '';

    if ($old['nama'] === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    }
    if (!preg_match('/^\d{16}$/', $old['nik'])) {
        $errors[] = 'NIK harus terdiri dari 16 digit angka.';
    }
    if ($old['alamat'] === '') {
        $errors[] = 'Alamat wajib diisi.';
    }
    if ($old['no_hp'] === '' || !preg_match('/^[0-9+\-\s]{8,20}$/', $old['no_hp'])) {
        $errors[] = 'Nomor HP tidak valid.';
    }
    if ($old['username'] === '' || strlen($old['username']) < 4) {
        $errors[] = 'Username minimal 4 karakter.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if (empty($errors)) {
        // Cek apakah NIK atau Username sudah terdaftar
        $stmt = $pdo->prepare("SELECT id FROM users WHERE nik = ? OR username = ? LIMIT 1");
        $stmt->execute([$old['nik'], $old['username']]);
        if ($stmt->fetch()) {
            $errors[] = 'NIK atau Username sudah terdaftar. Silakan gunakan data lain atau login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("
                INSERT INTO users (nik, nama, alamat, no_hp, username, password)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $ins->execute([
                $old['nik'],
                $old['nama'],
                $old['alamat'],
                $old['no_hp'],
                $old['username'],
                $hash,
            ]);

            $_SESSION['flash_success'] = 'Registrasi berhasil! Silakan masuk menggunakan akun Anda.';
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Masyarakat - SIPMAS BABEKO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card auth-card-wide">
        <div class="auth-header">
            <div class="mb-2">
                <span class="bg-info bg-opacity-25 text-info rounded-3 px-2 py-1 fs-4">
                    <i class="bi bi-person-plus-fill"></i>
                </span>
            </div>
            <h4 class="fw-bold mb-1">Registrasi Masyarakat</h4>
            <p class="mb-0 small text-white-50">Daftar akun SIPMAS BABEKO untuk menyampaikan pengaduan</p>
        </div>

        <div class="p-4 p-md-5">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3 small">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="<?= e($old['nama']) ?>" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">NIK (16 Digit) <span class="text-danger">*</span></label>
                        <input type="text" name="nik" class="form-control" maxlength="16" value="<?= e($old['nik']) ?>" placeholder="16 digit angka" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap di Babeko" required><?= e($old['alamat']) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nomor HP <span class="text-danger">*</span></label>
                        <input type="text" name="no_hp" class="form-control" value="<?= e($old['no_hp']) ?>" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" value="<?= e($old['username']) ?>" placeholder="Minimal 4 karakter" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-navy w-100 py-2 fw-semibold mt-4">
                    <i class="bi bi-check-circle me-1"></i>Daftar Sekarang
                </button>
            </form>

            <div class="text-center mt-4 small">
                <span class="text-muted">Sudah memiliki akun?</span>
                <a href="login.php" class="text-decoration-none fw-semibold text-navy">Masuk di sini</a>
                <div class="mt-2">
                    <a href="../index.php" class="text-muted text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
