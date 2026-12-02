<?php
include 'config/koneksi.php';
cek_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_pesan("ID data tidak valid!", "danger");
    kembali();
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_karyawan WHERE id_karyawan = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$data) {
    set_pesan("Data karyawan tidak ditemukan!", "danger");
    kembali();
}

$kode_karyawan = $data['kode_karyawan'];
$nama          = $data['nama'];
$jabatan       = $data['jabatan'];
$alamat        = $data['alamat'];
$error         = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $kode_karyawan = trim($_POST['kode_karyawan'] ?? '');
    $nama          = trim($_POST['nama'] ?? '');
    $jabatan       = trim($_POST['jabatan'] ?? '');
    $alamat        = trim($_POST['alamat'] ?? '');

    if ($kode_karyawan === '' || $nama === '' || $jabatan === '' || $alamat === '') {
        $error = "Semua kolom wajib diisi!";
    } else {
        // Cek duplikat kode karyawan kecuali milik dirinya sendiri
        $cek = mysqli_prepare($koneksi, "SELECT id_karyawan FROM tb_karyawan WHERE kode_karyawan = ? AND id_karyawan != ?");
        mysqli_stmt_bind_param($cek, "si", $kode_karyawan, $id);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error = "ID Karyawan '$kode_karyawan' sudah digunakan karyawan lain!";
        } else {
            $sql = "UPDATE tb_karyawan SET kode_karyawan = ?, nama = ?, jabatan = ?, alamat = ? WHERE id_karyawan = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi", $kode_karyawan, $nama, $jabatan, $alamat, $id);

            if (mysqli_stmt_execute($stmt)) {
                set_pesan("Data karyawan berhasil diperbarui!");
                mysqli_stmt_close($stmt);
                kembali("karyawan.php");
            } else {
                $error = "Gagal memperbarui data karyawan.";
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($cek);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">Edit Data Karyawan</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger"><?= e($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']); ?>">
                        <div class="mb-3">
                            <label class="form-label">ID Karyawan</label>
                            <input type="text" name="kode_karyawan" class="form-control" maxlength="20" value="<?= e($kode_karyawan); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" maxlength="100" value="<?= e($nama); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <select name="jabatan" class="form-select" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <?php
                                $list_jabatan = ['Manager IT', 'HRD', 'Web Developer', 'UI/UX Designer', 'Staff Keuangan', 'Admin Gudang', 'Customer Service'];
                                foreach ($list_jabatan as $j):
                                ?>
                                    <option value="<?= $j; ?>" <?= ($jabatan === $j) ? 'selected' : ''; ?>><?= $j; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required><?= e($alamat); ?></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">Update Data</button>
                            <a href="karyawan.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>