<?php
require_once 'config/koneksi.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kembali("index.php");
}

cek_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_pesan("ID menu tidak valid!", "danger");
    kembali("index.php");
}

$cek_sql = "SELECT nama_minuman FROM menu_minuman WHERE id_minuman = ? LIMIT 1";
$cek_stmt = mysqli_prepare($koneksi, $cek_sql);
mysqli_stmt_bind_param($cek_stmt, "i", $id);
mysqli_stmt_execute($cek_stmt);
$cek_res = mysqli_stmt_get_result($cek_stmt);
$data = mysqli_fetch_assoc($cek_res);
mysqli_stmt_close($cek_stmt);

if (!$data) {
    set_pesan("Data menu minuman tidak ditemukan!", "danger");
    kembali("index.php");
}

$del_sql = "DELETE FROM menu_minuman WHERE id_minuman = ?";
$del_stmt = mysqli_prepare($koneksi, $del_sql);
mysqli_stmt_bind_param($del_stmt, "i", $id);

if (mysqli_stmt_execute($del_stmt)) {
    set_pesan("Menu '" . $data['nama_minuman'] . "' berhasil dihapus!");
} else {
    set_pesan("Gagal menghapus data menu minuman!", "danger");
}
mysqli_stmt_close($del_stmt);

kembali("index.php");
