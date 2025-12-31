<?php
session_start();
include '../config/config.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/index.php");
    } else {
        header("Location: ../siswa/daftar.php");
    }
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['username']; // Can be username or email
    $password = $_POST['password'];

    // Check if login is username or email
    $sql = "SELECT * FROM users WHERE username = '$login' OR email = '$login'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if ($password === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../siswa/daftar.php");
            }
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username atau email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PPDB</title>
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
            <h2 class="fw-bold mb-3">Selamat Datang di PPDB</h2>
            <p class="lead opacity-75">Penerimaan Peserta Didik Baru<br>Tahun Ajaran 2025/2026</p>
        </div>
        <div class="auth-shape"></div>
    </div>

    <!-- Right Side: Form -->
    <div class="col-lg-6 d-flex flex-column align-items-center justify-content-center py-5 px-4 auth-right-panel">
        <div class="w-100 p-4 p-md-5 auth-form-container animate-fade-in-up" style="max-width: 500px;">
            <div class="text-center d-lg-none mb-4">
                <img src="../assets/img/logo-sekolah.png" alt="Logo" width="60" class="mb-2">
            </div>

            <?php if ($error) echo "<div class='alert alert-danger py-2 rounded-3 border-0 shadow-sm mb-4'><i class='bi bi-exclamation-circle me-2'></i>$error</div>"; ?>

            <form action="" method="POST">
                <div class="form-floating mb-3">
                    <input type="text" name="username" class="form-control rounded-3 border-light bg-light" id="username" placeholder="Username atau Email" required>
                    <label for="username">Username atau Email</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="password" name="password" class="form-control rounded-3 border-light bg-light" id="password" placeholder="Password" required>
                    <label for="password">Password</label>
                </div>
                
                <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill shadow fw-bold">
                    Masuk Sekarang
                </button>
            </form>

            <div class="text-center mt-5">
                <p class="text-muted small mb-2">Belum terdaftar sebagai siswa?</p>
                <a href="register.php" class="text-decoration-none fw-bold text-primary ls-1">BUAT AKUN BARU</a>
                <div class="mt-4 border-top pt-3">
                    <a href="../../index.php" class="text-decoration-none small text-secondary d-inline-flex align-items-center gap-1 hover-scale">
                        <span>&larr;</span> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
