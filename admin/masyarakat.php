<?php
$pageTitle = 'Data Masyarakat';
require_once __DIR__ . '/_header.php';

$errors = [];
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit_masyarakat') {
    $id       = (int) ($_POST['id'] ?? 0);
    $nik      = trim($_POST['nik'] ?? '');
    $nama     = trim($_POST['nama'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');
    $noHp     = trim($_POST['no_hp'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($id <= 0) {
        $errors[] = 'ID masyarakat tidak valid.';
    }
    if ($nama === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    }
    if (!preg_match('/^\d{16}$/', $nik)) {
        $errors[] = 'NIK harus terdiri dari 16 digit angka.';
    }
    if ($alamat === '') {
        $errors[] = 'Alamat wajib diisi.';
    }
    if ($noHp === '' || !preg_match('/^[0-9+\-\s]{8,20}$/', $noHp)) {
        $errors[] = 'Nomor HP tidak valid.';
    }
    if ($username === '' || strlen($username) < 4) {
        $errors[] = 'Username minimal 4 karakter.';
    }
    if ($password !== '' && strlen($password) < 6) {
        $errors[] = 'Password baru minimal 6 karakter.';
    }

    if (empty($errors)) {
        $stmtCek = $pdo->prepare("SELECT id FROM users WHERE (nik = ? OR username = ?) AND id != ? LIMIT 1");
        $stmtCek->execute([$nik, $username, $id]);
        if ($stmtCek->fetch()) {
            $errors[] = 'NIK atau Username sudah digunakan oleh akun masyarakat lain.';
        } else {
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmtUpd = $pdo->prepare("
                    UPDATE users
                    SET nik = ?, nama = ?, alamat = ?, no_hp = ?, username = ?, password = ?
                    WHERE id = ?
                ");
                $stmtUpd->execute([$nik, $nama, $alamat, $noHp, $username, $hash, $id]);
            } else {
                $stmtUpd = $pdo->prepare("
                    UPDATE users
                    SET nik = ?, nama = ?, alamat = ?, no_hp = ?, username = ?
                    WHERE id = ?
                ");
                $stmtUpd->execute([$nik, $nama, $alamat, $noHp, $username, $id]);
            }
            $successMsg = 'Data masyarakat berhasil diperbarui.';
        }
    }
}

$users = $pdo->query("
    SELECT u.id, u.nik, u.nama, u.alamat, u.no_hp, u.username, u.created_at,
           COUNT(p.id) AS total_pengaduan
    FROM users u
    LEFT JOIN pengaduan p ON p.user_id = u.id
    GROUP BY u.id
    ORDER BY u.created_at DESC
")->fetchAll();
?>

<?php if ($successMsg !== ''): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-1"></i><?= e($successMsg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0 ps-3 small">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card-clean">
    <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-navy mb-0">Daftar Masyarakat Terdaftar</h6>
            <small class="text-muted">Total <?= count($users) ?> akun masyarakat terdaftar di sistem</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th class="text-center">Jumlah Pengaduan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada masyarakat yang melakukan registrasi.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $i => $u): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold text-navy"><?= e($u['nik']) ?></td>
                            <td class="fw-medium"><?= e($u['nama']) ?></td>
                            <td><code>@<?= e($u['username']) ?></code></td>
                            <td><?= e($u['no_hp']) ?></td>
                            <td class="small"><?= e($u['alamat']) ?></td>
                            <td class="text-center">
                                <span class="badge bg-sky-soft text-navy px-3 py-2 rounded-pill">
                                    <?= (int) $u['total_pengaduan'] ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary btn-edit-masyarakat"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editMasyarakatModal"
                                    data-id="<?= (int) $u['id'] ?>"
                                    data-nik="<?= e($u['nik']) ?>"
                                    data-nama="<?= e($u['nama']) ?>"
                                    data-username="<?= e($u['username']) ?>"
                                    data-nohp="<?= e($u['no_hp']) ?>"
                                    data-alamat="<?= e($u['alamat']) ?>"
                                >
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit Data Masyarakat -->
<div class="modal fade" id="editMasyarakatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: var(--navy-main);">
                <h6 class="modal-title fw-bold">
                    <i class="bi bi-person-gear me-2"></i>Ubah Data Masyarakat
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="edit_masyarakat">
                <input type="hidden" name="id" id="editId">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="editNama" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">NIK (16 Digit) <span class="text-danger">*</span></label>
                            <input type="text" name="nik" id="editNik" class="form-control" maxlength="16" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" id="editUsername" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor HP <span class="text-danger">*</span></label>
                            <input type="text" name="no_hp" id="editNoHp" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" id="editAlamat" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-navy fw-semibold">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-edit-masyarakat').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editId').value = this.dataset.id;
            document.getElementById('editNik').value = this.dataset.nik;
            document.getElementById('editNama').value = this.dataset.nama;
            document.getElementById('editUsername').value = this.dataset.username;
            document.getElementById('editNoHp').value = this.dataset.nohp;
            document.getElementById('editAlamat').value = this.dataset.alamat;
        });
    });
});
</script>

<?php require_once __DIR__ . '/_footer.php'; ?>
