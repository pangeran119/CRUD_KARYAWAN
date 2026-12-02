<?php
include 'config/koneksi.php';
cek_login();

$pesan = $_SESSION['pesan'] ?? '';
$jenis = $_SESSION['jenis_pesan'] ?? 'success';
unset($_SESSION['pesan'], $_SESSION['jenis_pesan']);

$cari = trim($_GET['cari'] ?? '');
$sql = "SELECT * FROM tb_karyawan";
$param = [];

if ($cari !== '') {
    $sql .= " WHERE kode_karyawan LIKE ? OR nama LIKE ? OR jabatan LIKE ? OR alamat LIKE ?";
    $keyword = "%" . $cari . "%";
    $param = [$keyword, $keyword, $keyword, $keyword];
}
$sql .= " ORDER BY id_karyawan DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($param)) {
    mysqli_stmt_bind_param($stmt, "ssss", $param[0], $param[1], $param[2], $param[3]);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Karyawan - Manajemen Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar p-3">
            <h5 class="fw-bold text-center py-3 border-bottom border-secondary">HRD System</h5>
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="karyawan.php">Data Karyawan</a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
                </li>
            </ul>
        </div>

        <!-- Konten Utama -->
        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-3 shadow-sm mb-4">
                <h5 class="mb-0 fw-bold">Data Karyawan</h5>
                <a href="tambah.php" class="btn btn-primary">+ Tambah Karyawan</a>
            </div>

            <?php if ($pesan !== ''): ?>
                <div class="alert alert-<?= e($jenis); ?> alert-dismissible fade show">
                    <?= e($pesan); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <!-- Form Pencarian -->
                    <form method="GET" action="karyawan.php" class="row g-2 mb-3">
                        <div class="col-md-10">
                            <input type="text" name="cari" class="form-control" placeholder="Cari ID karyawan, nama, jabatan, atau alamat..." value="<?= e($cari); ?>">
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-outline-primary">Cari Data</button>
                        </div>
                    </form>

                    <!-- Tabel Data -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th width="50">No</th>
                                    <th>ID Karyawan</th>
                                    <th>Nama Lengkap</th>
                                    <th>Jabatan</th>
                                    <th>Alamat</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($result) > 0):
                                while ($row = mysqli_fetch_assoc($result)):
                            ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="fw-semibold text-center"><?= e($row['kode_karyawan']); ?></td>
                                    <td><?= e($row['nama']); ?></td>
                                    <td><span class="badge bg-info text-dark"><?= e($row['jabatan']); ?></span></td>
                                    <td><?= e($row['alamat']); ?></td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $row['id_karyawan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="hapus.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data karyawan ini?')">
                                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']); ?>">
                                            <input type="hidden" name="id" value="<?= $row['id_karyawan']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Data karyawan tidak ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>