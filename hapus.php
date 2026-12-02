<?php
include 'config/koneksi.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kembali();
}

cek_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_pesan("ID karyawan tidak valid!", "danger");
    kembali();
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM tb_karyawan WHERE id_karyawan = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    set_pesan("Data karyawan berhasil dihapus!");
} else {
    set_pesan("Gagal menghapus data karyawan!", "danger");
}

mysqli_stmt_close($stmt);
kembali("karyawan.php");
?>