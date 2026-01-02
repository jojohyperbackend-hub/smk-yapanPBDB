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
    $login = $_POST['username'];
    $password = $_POST['password'];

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
<title>Login PPDB | SMK YapAn</title>
<link rel="shortcut icon" href="../assets/img/logo-sekolah.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --yapan-blue:#0d6efd;
    --yapan-dark:#0b5ed7;
}

body{
    background:linear-gradient(135deg,var(--yapan-blue),var(--yapan-dark));
    min-height:100vh;
}

.auth-card{
    background:#fff;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,.15);
}

.btn-yapan{
    background:var(--yapan-blue);
    color:#fff;
}
.btn-yapan:hover{
    background:var(--yapan-dark);
}

.form-control{
    background:#f5f7fa;
    border:none;
}
.form-control:focus{
    box-shadow:0 0 0 .15rem rgba(13,110,253,.25);
}
</style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
<div class="col-lg-10 col-xl-9">
<div class="row auth-card overflow-hidden">

<!-- LEFT BRAND -->
<div class="col-lg-6 d-none d-lg-flex flex-column justify-content-center align-items-center text-white p-5"
     style="background:linear-gradient(135deg,#0d6efd,#084298)">
    <h3 class="fw-bold text-center">PPDB ONLINE</h3>
    <p class="text-center opacity-75 mt-2">
        SMK YapAn<br>Tahun Ajaran 2025 / 2026
    </p>
</div>

<!-- RIGHT FORM -->
<div class="col-lg-6 p-5">
    <div class="text-center mb-4">
        <h4 class="fw-bold text-primary">Login Akun</h4>
        <p class="text-muted small">Masuk untuk melanjutkan pendaftaran</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger small"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-semibold">Username / Email</label>
            <input type="text" name="username" class="form-control py-3" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password" class="form-control py-3" required>
        </div>

        <button class="btn btn-yapan w-100 py-3 fw-bold rounded-pill">
            MASUK
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="small text-muted mb-1">Belum punya akun?</p>
        <a href="register.php" class="fw-bold text-primary">DAFTAR AKUN</a>
    </div>

    <div class="text-center mt-4">
        <a href="../index.php" class="text-decoration-none small text-secondary">
            ← Kembali ke Beranda
        </a>
    </div>
</div>
    
</div>
</div>
</div>

</body>
</html>
