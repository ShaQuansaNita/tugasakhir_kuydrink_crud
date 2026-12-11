<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host     = "localhost:3307";
$user     = "root";
$password = "";
$database = "db_kuydrink";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

function e($data)
{
    return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return "Rp " . number_format((int) $angka, 0, ',', '.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function cek_csrf()
{
    if (
        empty($_POST['csrf_token']) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Permintaan tidak valid (CSRF token mismatch)!");
    }
}

function set_pesan($pesan, $jenis = "success")
{
    $_SESSION['pesan'] = $pesan;
    $_SESSION['jenis_pesan'] = $jenis;
}

function kembali($halaman = "index.php")
{
    header("Location: " . $halaman);
    exit;
}

function wajib_login()
{
    if (empty($_SESSION['login_kuydrink'])) {
        set_pesan("Silakan login terlebih dahulu untuk mengakses KuyDrink.", "warning");
        kembali("login.php");
    }
}
