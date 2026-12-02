<?php
session_start();

$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_karyawan";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

// Escape output HTML (mencegah XSS)
function e($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}

// Generate CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Validasi CSRF Token
function cek_csrf() {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Permintaan tidak valid (CSRF Token mismatch)!");
    }
}

// Cek status login
function cek_login() {
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header("Location: login.php");
        exit;
    }
}

// Flash message
function set_pesan($pesan, $jenis = "success") {
    $_SESSION['pesan'] = $pesan;
    $_SESSION['jenis_pesan'] = $jenis;
}

function kembali($halaman = "karyawan.php") {
    header("Location: " . $halaman);
    exit;
}
?>