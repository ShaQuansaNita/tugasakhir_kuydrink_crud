<?php
require_once 'config/koneksi.php';
wajib_login();

$pesan = $_SESSION['pesan'] ?? '';
$jenis = $_SESSION['jenis_pesan'] ?? 'success';
unset($_SESSION['pesan'], $_SESSION['jenis_pesan']);

$cari     = trim($_GET['cari'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');

$allowed_kategori = ['Kopi', 'Non-Kopi', 'Susu & Signature', 'Jus & Segar'];
if ($kategori !== '' && !in_array($kategori, $allowed_kategori, true)) {
    $kategori = '';
}

$sql    = "SELECT * FROM menu_minuman WHERE 1=1";
$types  = "";
$params = [];

if ($cari !== '') {
    $sql .= " AND (kode_minuman LIKE ? OR nama_minuman LIKE ?)";
    $like = "%" . $cari . "%";
    $types .= "ss";
    $params[] = $like;
    $params[] = $like;
}

if ($kategori !== '') {
    $sql .= " AND kategori = ?";
    $types .= "s";
    $params[] = $kategori;
}

$sql .= " ORDER BY id_minuman DESC";
$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$q_total = mysqli_query($koneksi, "SELECT COUNT(*) AS total_menu, COALESCE(SUM(stok), 0) AS total_stok, COALESCE(AVG(harga), 0) AS rata_harga FROM menu_minuman");
$stat = mysqli_fetch_assoc($q_total);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — KuyDrink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-coffee py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                KuyDrink <span class="badge bg-warning text-dark ms-1">Coffee Shop</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small d-none d-md-inline">
                    Halo, <strong><?php echo e($_SESSION['nama_lengkap'] ?? 'Admin'); ?></strong>
                </span>
                <a href="tambah.php" class="btn btn-caramel btn-sm">+ Tambah Menu</a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Dashboard Menu Minuman</h2>
                <p class="text-muted mb-0">Kelola katalog kopi, minuman segar, harga, dan stok KuyDrink.</p>
            </div>
            <a href="tambah.php" class="btn btn-coffee">+ Tambah Minuman Baru</a>
        </div>

        <?php if ($pesan !== '') { ?>
            <div class="alert alert-<?php echo e($jenis); ?> alert-dismissible fade show" role="alert">
                <?php echo e($pesan); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card card-coffee p-3">
                    <div class="text-muted small">Total Varian Minuman</div>
                    <h3 class="fw-bold mt-1 mb-0"><?php echo (int) $stat['total_menu']; ?> Menu</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-coffee p-3">
                    <div class="text-muted small">Total Stok Tersedia</div>
                    <h3 class="fw-bold mt-1 mb-0"><?php echo (int) $stat['total_stok']; ?> Porsi</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-coffee p-3">
                    <div class="text-muted small">Rata-rata Harga Menu</div>
                    <h3 class="fw-bold mt-1 mb-0"><?php echo e(rupiah($stat['rata_harga'])); ?></h3>
                </div>
            </div>
        </div>

        <div class="card card-coffee mb-4">
            <div class="card-body">
                <form method="GET" action="index.php" class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="cari" class="form-control" placeholder="Cari kode atau nama minuman..." value="<?php echo e($cari); ?>">
                    </div>
                    <div class="col-md-4">
                        <select name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($allowed_kategori as $kat) { ?>
                                <option value="<?php echo e($kat); ?>" <?php echo ($kategori === $kat) ? 'selected' : ''; ?>>
                                    <?php echo e($kat); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-coffee">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-coffee">
            <div class="card-header card-header-coffee">
                <h5 class="mb-0 fw-semibold">Daftar Menu KuyDrink</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="thead-coffee">
                            <tr>
                                <th width="55">No</th>
                                <th>Kode</th>
                                <th>Nama Minuman</th>
                                <th>Kategori</th>
                                <th>Penyajian</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th width="160">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><code><?php echo e($row['kode_minuman']); ?></code></td>
                                        <td class="fw-semibold"><?php echo e($row['nama_minuman']); ?></td>
                                        <td><span class="badge badge-kategori rounded-pill px-3 py-2"><?php echo e($row['kategori']); ?></span></td>
                                        <td><?php echo e($row['penyajian']); ?></td>
                                        <td class="fw-semibold"><?php echo e(rupiah($row['harga'])); ?></td>
                                        <td>
                                            <?php if ((int) $row['stok'] <= 5) { ?>
                                                <span class="badge bg-danger"><?php echo (int) $row['stok']; ?> (Menipis)</span>
                                            <?php } else { ?>
                                                <span class="badge bg-success"><?php echo (int) $row['stok']; ?></span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a href="edit.php?id=<?php echo (int) $row['id_minuman']; ?>" class="btn btn-caramel btn-sm">Edit</a>
                                            <form action="hapus.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu <?php echo e($row['nama_minuman']); ?>?')">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                                                <input type="hidden" name="id" value="<?php echo (int) $row['id_minuman']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Belum ada data menu minuman yang cocok.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>