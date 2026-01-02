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
        $check_username = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check_username) > 0) {
            $error = "Username sudah digunakan!";
        } else {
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
<title>Registrasi PPDB | SMK YapAn</title>
<link rel="shortcut icon" href="../assets/img/logo-sekolah.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --yapan-blue:#0d6efd;
    --yapan-dark:#084298;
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

.form-control{
    background:#f5f7fa;
    border:none;
}
.form-control:focus{
    box-shadow:0 0 0 .15rem rgba(13,110,253,.25);
}

.btn-yapan{
    background:var(--yapan-blue);
    color:#fff;
}
.btn-yapan:hover{
    background:var(--yapan-dark);
}
</style>
</head>

<body>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
<div class="col-lg-8 col-xl-6">
<div class="auth-card p-5">

<div class="text-center mb-4">
    <h4 class="fw-bold text-primary">Registrasi Akun</h4>
    <p class="text-muted small">Buat akun untuk melanjutkan pendaftaran</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger small"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success small"><?= $success ?></div>
    <a href="login.php" class="btn btn-yapan w-100 py-3 fw-bold rounded-pill mt-3">
        KE HALAMAN LOGIN
    </a>
<?php else: ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label fw-semibold">Username</label>
        <input type="text" name="username" class="form-control py-3" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control py-3" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control py-3" required>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Konfirmasi Password</label>
        <input type="password" name="confirm_password" class="form-control py-3" required>
    </div>

    <button class="btn btn-yapan w-100 py-3 fw-bold rounded-pill">
        DAFTAR SEKARANG
    </button>
</form>

<div class="text-center mt-4">
    <p class="small text-muted mb-1">Sudah punya akun?</p>
    <a href="login.php" class="fw-bold text-primary">LOGIN DISINI</a>
</div>

<div class="text-center mt-4">
    <a href="../../index.php" class="text-decoration-none small text-secondary">
        ← Kembali ke Beranda
    </a>
</div>

<?php endif; ?>

</div>
</div>
</div>

</body>
</html>
