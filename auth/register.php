<?php
session_start();
include '../config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../siswa/daftar.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak sesuai!";
    } else {
        // Cek username
        $check = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $sql = "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$password', 'siswa')";
            
            if (mysqli_query($conn, $sql)) {
                $success = "Akun berhasil dibuat! Silakan login.";
            } else {
                $error = "Terjadi kesalahan: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - PPDB</title>
    <link rel="shortcut icon" href="../assets/img/logo-sekolah.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/index.css">
</head>
<body class="auth-bg">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card card-custom p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img src="../assets/img/logo-sekolah.png" alt="Logo" width="60" class="mb-2">
                        <h4 class="fw-bold" style="color: var(--primary-color);">Buat Akun Baru</h4>
                    </div>

                    <?php if ($error) echo "<div class='alert alert-danger py-2'>$error</div>"; ?>
                    <?php if ($success): ?>
                        <div class='alert alert-success py-2'><?php echo $success; ?></div>
                        <div class="text-center mt-3">
                            <a href="login.php" class="btn btn-primary-custom">Ke Halaman Login</a>
                        </div>
                    <?php else: ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Konfirmasi Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 mt-2">Daftar</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="login.php" class="text-decoration-none small">Sudah punya akun? Login</a><br>
                        <a href="../../index.php" class="text-decoration-none small text-muted">Kembali ke Beranda</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
