<?php
require_once 'config/koneksi.php';
wajib_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_pesan("ID menu tidak valid!", "danger");
    kembali("index.php");
}

$sql = "SELECT * FROM menu_minuman WHERE id_minuman = ? LIMIT 1";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    set_pesan("Data menu minuman tidak ditemukan!", "danger");
    kembali("index.php");
}

$kode      = $data['kode_minuman'];
$nama      = $data['nama_minuman'];
$kategori  = $data['kategori'];
$penyajian = $data['penyajian'];
$harga     = $data['harga'];
$stok      = $data['stok'];
$error     = '';

$opsi_kategori  = ['Kopi', 'Non-Kopi', 'Susu & Signature', 'Jus & Segar'];
$opsi_penyajian = ['Hot', 'Ice', 'Hot / Ice'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $kode      = strtoupper(trim($_POST['kode_minuman'] ?? ''));
    $nama      = trim($_POST['nama_minuman'] ?? '');
    $kategori  = trim($_POST['kategori'] ?? '');
    $penyajian = trim($_POST['penyajian'] ?? '');
    $harga     = trim($_POST['harga'] ?? '');
    $stok      = trim($_POST['stok'] ?? '');

    if ($kode === '' || $nama === '' || $kategori === '' || $penyajian === '' || $harga === '' || $stok === '') {
        $error = "Semua kolom wajib diisi!";
    } elseif (!in_array($kategori, $opsi_kategori, true)) {
        $error = "Kategori minuman tidak valid!";
    } elseif (!in_array($penyajian, $opsi_penyajian, true)) {
        $error = "Pilihan penyajian tidak valid!";
    } elseif (!ctype_digit((string) $harga) || (int) $harga < 1000) {
        $error = "Harga harus berupa angka minimal Rp 1.000!";
    } elseif (!ctype_digit((string) $stok) || (int) $stok < 0) {
        $error = "Stok harus berupa angka minimal 0!";
    } else {
        $cek_sql = "SELECT id_minuman FROM menu_minuman WHERE kode_minuman = ? AND id_minuman != ? LIMIT 1";
        $cek_stmt = mysqli_prepare($koneksi, $cek_sql);
        mysqli_stmt_bind_param($cek_stmt, "si", $kode, $id);
        mysqli_stmt_execute($cek_stmt);
        $cek_res = mysqli_stmt_get_result($cek_stmt);
        $ada_kode = mysqli_fetch_assoc($cek_res);
        mysqli_stmt_close($cek_stmt);

        if ($ada_kode) {
            $error = "Kode minuman '$kode' sudah dipakai menu lain!";
        } else {
            $sql = "UPDATE menu_minuman SET kode_minuman = ?, nama_minuman = ?, kategori = ?, penyajian = ?, harga = ?, stok = ? WHERE id_minuman = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            $harga_int = (int) $harga;
            $stok_int  = (int) $stok;
            mysqli_stmt_bind_param($stmt, "ssssiii", $kode, $nama, $kategori, $penyajian, $harga_int, $stok_int, $id);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                set_pesan("Data menu '$nama' berhasil diperbarui!");
                kembali("index.php");
            } else {
                $error = "Gagal memperbarui data menu minuman.";
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Menu — KuyDrink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card card-coffee">
                    <div class="card-header card-header-coffee">
                        <h4 class="mb-0">Edit Menu Minuman — KuyDrink</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error !== '') { ?>
                            <div class="alert alert-danger"><?php echo e($error); ?></div>
                        <?php } ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Kode Minuman</label>
                                <input type="text" name="kode_minuman" class="form-control" maxlength="20" value="<?php echo e($kode); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Minuman</label>
                                <input type="text" name="nama_minuman" class="form-control" maxlength="100" value="<?php echo e($nama); ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Kategori</label>
                                    <select name="kategori" class="form-select" required>
                                        <?php foreach ($opsi_kategori as $kat) { ?>
                                            <option value="<?php echo e($kat); ?>" <?php echo ($kategori === $kat) ? 'selected' : ''; ?>><?php echo e($kat); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Penyajian</label>
                                    <select name="penyajian" class="form-select" required>
                                        <?php foreach ($opsi_penyajian as $p) { ?>
                                            <option value="<?php echo e($p); ?>" <?php echo ($penyajian === $p) ? 'selected' : ''; ?>><?php echo e($p); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" min="1000" step="500" value="<?php echo e($harga); ?>" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">Stok</label>
                                    <input type="number" name="stok" class="form-control" min="0" value="<?php echo e($stok); ?>" required>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-caramel">Update Menu</button>
                                <a href="index.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>