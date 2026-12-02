<?php
include 'config/koneksi.php';
cek_login();

$kode_karyawan = '';
$nama          = '';
$jabatan       = '';
$alamat        = '';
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
        // Cek apakah ID Karyawan sudah ada
        $cek = mysqli_prepare($koneksi, "SELECT id_karyawan FROM tb_karyawan WHERE kode_karyawan = ?");
        mysqli_stmt_bind_param($cek, "s", $kode_karyawan);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error = "ID Karyawan '$kode_karyawan' sudah terdaftar!";
        } else {
            $sql = "INSERT INTO tb_karyawan (kode_karyawan, nama, jabatan, alamat) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $kode_karyawan, $nama, $jabatan, $alamat);

            if (mysqli_stmt_execute($stmt)) {
                set_pesan("Data karyawan berhasil ditambahkan!");
                kembali("karyawan.php");
            } else {
                $error = "Gagal menyimpan data karyawan.";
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
    <title>Tambah Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tambah Data Karyawan</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger"><?= e($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']); ?>">
                        <div class="mb-3">
                            <label class="form-label">ID Karyawan</label>
                            <input type="text" name="kode_karyawan" class="form-control" placeholder="Contoh: KRY-006" maxlength="20" value="<?= e($kode_karyawan); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama karyawan" maxlength="100" value="<?= e($nama); ?>" required>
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
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required><?= e($alamat); ?></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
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