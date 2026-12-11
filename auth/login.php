<?php
require_once __DIR__ . '/../config/database.php';

// Jika sudah login, arahkan sesuai role
if (!empty($_SESSION['admin_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    header('Location: ../admin/dashboard.php');
    exit;
}
if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'masyarakat') {
    header('Location: ../masyarakat/dashboard.php');
    exit;
}

$error = '';
$flashSuccess = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // 1. Cek di tabel admins terlebih dahulu
        $stmtAdmin = $pdo->prepare("SELECT id, nama, username, password FROM admins WHERE username = ? LIMIT 1");
        $stmtAdmin->execute([$username]);
        $admin = $stmtAdmin->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']       = (int) $admin['id'];
            $_SESSION['admin_nama']     = $admin['nama'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['role']           = 'admin';

            header('Location: ../admin/dashboard.php');
            exit;
        }

        // 2. Cek di tabel users (masyarakat)
        $stmtUser = $pdo->prepare("SELECT id, nama, username, password FROM users WHERE username = ? LIMIT 1");
        $stmtUser->execute([$username]);
        $user = $stmtUser->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']       = (int) $user['id'];
            $_SESSION['user_nama']     = $user['nama'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['role']          = 'masyarakat';

            header('Location: ../masyarakat/dashboard.php');
            exit;
        }

        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPMAS BABEKO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <div class="mb-2">
                <span class="bg-info bg-opacity-25 text-info rounded-3 px-2 py-1 fs-4">
                    <i class="bi bi-megaphone-fill"></i>
                </span>
            </div>
            <h4 class="fw-bold mb-1">Login SIPMAS BABEKO</h4>
            <p class="mb-0 small text-white-50">Masuk ke akun Masyarakat atau Administrator</p>
        </div>

        <div class="p-4 p-md-5">
            <?php if ($flashSuccess !== ''): ?>
                <div class="alert alert-success small">
                    <i class="bi bi-check-circle me-1"></i><?= e($flashSuccess) ?>
                </div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger small">
                    <i class="bi bi-exclamation-triangle me-1"></i><?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" value="<?= e($username) ?>" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-navy w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                </button>
            </form>

            <div class="text-center mt-4 small">
                <span class="text-muted">Belum punya akun masyarakat?</span>
                <a href="register.php" class="text-decoration-none fw-semibold text-navy">Daftar di sini</a>
                <hr class="my-3">
                <a href="../index.php" class="text-muted text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
