<?php
include 'config/koneksi.php';
cek_login();

$q_total = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tb_karyawan");
$total_karyawan = mysqli_fetch_assoc($q_total)['total'];

$q_jabatan = mysqli_query($koneksi, "SELECT COUNT(DISTINCT jabatan) AS total_jabatan FROM tb_karyawan");
$total_jabatan = mysqli_fetch_assoc($q_jabatan)['total_jabatan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Manajemen Karyawan</title>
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
                    <a class="nav-link active" href="index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="karyawan.php">Data Karyawan</a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
                </li>
            </ul>
        </div>

        <!-- Konten Utama -->
        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-3 shadow-sm mb-4">
                <h5 class="mb-0 fw-bold">Dashboard</h5>
                <span class="text-muted">Halo, <strong><?= e($_SESSION['nama_user']); ?></strong></span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm bg-primary text-white">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase opacity-75">Total Karyawan</h6>
                            <h2 class="fw-bold mb-0"><?= $total_karyawan; ?> Orang</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm bg-success text-white">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase opacity-75">Divisi / Jabatan Aktif</h6>
                            <h2 class="fw-bold mb-0"><?= $total_jabatan; ?> Jabatan</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-primary">Informasi Sistem</h5>
                    <p class="text-muted mb-3">
                        Selamat datang di <strong>Aplikasi Manajemen Data Karyawan</strong>. Gunakan menu <em>Data Karyawan</em> di sebelah kiri untuk melihat, menambah, mengubah, atau menghapus data karyawan.
                    </p>
                    <a href="karyawan.php" class="btn btn-primary">Kelola Data Karyawan &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>