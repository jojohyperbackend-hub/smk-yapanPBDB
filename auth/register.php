<?php
session_start();
include '../config/config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../siswa/daftar.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak sesuai!";
    } else {
        // Cek username
        $check_username = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check_username) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Cek email
            $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
            if (mysqli_num_rows($check_email) > 0) {
                $error = "Email sudah digunakan!";
            } else {
                $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'siswa')";
                
                if (mysqli_query($conn, $sql)) {
                    $success = "Akun berhasil dibuat! Silakan login.";
                } else {
                    $error = "Terjadi kesalahan: " . mysqli_error($conn);
                }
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

<div class="row g-0 auth-wrapper">
    <!-- Left Side: Branding -->
    <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-center align-items-center auth-sidebar text-white p-5">
        <div class="text-center animate-fade-in-up">
            <img src="../assets/img/logo-sekolah.png" alt="Logo" width="120" class="mb-4 hover-scale drop-shadow">
            <h2 class="fw-bold mb-3">Bergabung Bersama Kami</h2>
            <p class="lead opacity-75">Daftarkan diri Anda sekarang untuk menjadi bagian dari<br>Siswa Baru Tahun Ajaran 2025/2026</p>
        </div>
        <div class="auth-shape"></div>
    </div>

    <!-- Right Side: Form -->
    <div class="col-lg-6 d-flex flex-column align-items-center justify-content-center py-5 px-4 auth-right-panel">
        <div class="w-100 p-4 p-md-5 auth-form-container animate-fade-in-up" style="max-width: 500px;">
            <div class="text-center d-lg-none mb-4">
                <img src="../assets/img/logo-sekolah.png" alt="Logo" width="60" class="mb-2">
            </div>

            <?php if ($error) echo "<div class='alert alert-danger py-2 rounded-3 border-0 shadow-sm mb-4'>$error</div>"; ?>
            <?php if ($success): ?>
                <div class='alert alert-success py-2 rounded-3 border-0 shadow-sm mb-4'><?php echo $success; ?></div>
                <div class="text-center mt-3">
                    <a href="login.php" class="btn btn-primary-custom w-100 py-3 rounded-pill shadow fw-bold">Ke Halaman Login</a>
                </div>
            <?php else: ?>

            <form action="" method="POST">
                <div class="form-floating mb-3">
                    <input type="text" name="username" class="form-control rounded-3 border-light bg-light" id="username" placeholder="Username" required>
                    <label for="username">Username</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control rounded-3 border-light bg-light" id="email" placeholder="Email" required>
                    <label for="email">Email</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" name="password" class="form-control rounded-3 border-light bg-light" id="password" placeholder="Password" required>
                    <label for="password">Password</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="password" name="confirm_password" class="form-control rounded-3 border-light bg-light" id="confirm_password" placeholder="Konfirmasi Password" required>
                    <label for="confirm_password">Konfirmasi Password</label>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill shadow fw-bold">Daftar Sekarang</button>
            </form>

            <div class="text-center mt-5">
                <p class="text-muted small mb-2">Sudah punya akun?</p>
                <a href="login.php" class="text-decoration-none fw-bold text-primary ls-1">LOGIN DISINI</a>
                <div class="mt-4 border-top pt-3">
                    <a href="../../index.php" class="text-decoration-none small text-secondary d-inline-flex align-items-center gap-1 hover-scale">
                        <span>&larr;</span> Kembali ke Beranda
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
