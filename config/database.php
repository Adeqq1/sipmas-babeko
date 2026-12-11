    <?php
/**
 * Konfigurasi Database & Helper Umum
 * SIPMAS BABEKO (Sistem Informasi Pengaduan Masyarakat Babeko)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi koneksi MySQL (XAMPP default)
define('DB_HOST', 'localhost');
define('DB_NAME', 'pengaduan_babeko');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(
        '<div style="font-family:sans-serif;max-width:520px;margin:60px auto;padding:24px;border:1px solid #fecaca;background:#fef2f2;border-radius:10px;color:#991b1b;">'
        . '<h3 style="margin-top:0;">Koneksi Database Gagal</h3>'
        . '<p>Pastikan layanan MySQL di XAMPP sudah berjalan dan database <strong>pengaduan_babeko</strong> telah dibuat melalui <code>database.sql</code>.</p>'
        . '<small>Detail: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</small>'
        . '</div>'
    );
}

/**
 * Escape output HTML untuk mencegah XSS.
 */
function e(?string $str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

/**
 * Mengembalikan badge HTML Bootstrap 5 sesuai status pengaduan.
 */
function status_badge(string $status): string
{
    $map = [
        'Menunggu' => ['bg-warning text-dark', 'bi-hourglass-split'],
        'Diproses' => ['bg-info text-dark', 'bi-arrow-repeat'],
        'Selesai'  => ['bg-success text-white', 'bi-check-circle-fill'],
        'Ditolak'  => ['bg-danger text-white', 'bi-x-circle-fill'],
    ];

    $cfg = $map[$status] ?? ['bg-secondary text-white', 'bi-question-circle'];
    return '<span class="badge ' . $cfg[0] . ' px-3 py-2 rounded-pill fw-semibold">'
        . '<i class="bi ' . $cfg[1] . ' me-1"></i>' . e($status) . '</span>';
}

/**
 * Format tanggal ke format Indonesia (dd Bulan YYYY).
 */
function format_tanggal(?string $date, bool $with_time = false): string
{
    if (empty($date)) {
        return '-';
    }

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $ts = strtotime($date);
    if ($ts === false) {
        return e($date);
    }

    $tgl = date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    if ($with_time) {
        $tgl .= ', ' . date('H:i', $ts) . ' WIB';
    }
    return $tgl;
}

/**
 * Proteksi halaman khusus masyarakat.
 */
function require_masyarakat(): void
{
    if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'masyarakat') {
        header('Location: ../auth/login.php');
        exit;
    }
}

/**
 * Proteksi halaman khusus admin.
 */
function require_admin(): void
{
    if (empty($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ../auth/login.php');
        exit;
    }
}

/**
 * Daftar kategori pengaduan standar.
 */
function daftar_kategori(): array
{
    return [
        'Infrastruktur & Jalan',
        'Kebersihan & Lingkungan',
        'Pelayanan Publik',
        'Keamanan & Ketertiban',
        'Kesehatan & Sosial',
        'Air Bersih & Drainase',
        'Lainnya',
    ];
}
