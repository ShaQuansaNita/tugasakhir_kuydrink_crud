<?php
require_once 'config/koneksi.php';

if (!empty($_SESSION['login_kuydrink'])) {
    kembali("index.php");
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi!";
    } else {
        $sql = "SELECT id_user, username, password, nama_lengkap FROM users WHERE username = ? LIMIT 1";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['login_kuydrink'] = true;
            $_SESSION['user_id']        = $user['id_user'];
            $_SESSION['username']       = $user['username'];
            $_SESSION['nama_lengkap']   = $user['nama_lengkap'];

            set_pesan("Selamat datang kembali di KuyDrink, " . $user['nama_lengkap'] . "!");
            kembali("index.php");
        } else {
            $error = "Username atau password salah!";
        }
    }
}

$pesan = $_SESSION['pesan'] ?? '';
$jenis = $_SESSION['jenis_pesan'] ?? 'info';
unset($_SESSION['pesan'], $_SESSION['jenis_pesan']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — KuyDrink Coffee Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="login-wrapper">
        <div class="card login-card">
            <div class="login-header">
                <h3 class="fw-bold mb-1">KuyDrink</h3>
                <p class="mb-0 small text-warning">Coffee Shop &amp; Beverage Menu Manager</p>
            </div>
            <div class="card-body p-4">
                <?php if ($pesan !== '') { ?>
                    <div class="alert alert-<?php echo e($jenis); ?> py-2 small">
                        <?php echo e($pesan); ?>
                    </div>
                <?php } ?>

                <?php if ($error !== '') { ?>
                    <div class="alert alert-danger py-2 small">
                        <?php echo e($error); ?>
                    </div>
                <?php } ?>

                <form method="POST" autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" value="<?php echo e($username); ?>" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-coffee w-100 py-2">Masuk ke Dashboard</button>
                </form>
                <div class="text-center mt-3 small text-muted">
                    Demo login: <strong>admin</strong> / <strong>admin123</strong>
                </div>
            </div>
        </div>
    </div>
</body>

</html>