<?php
session_start();
include '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE user_id = '$user_id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Pendaftaran PPDB</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --primary:#0d6efd;
    --secondary:#084298;
}
.navbar-custom {
    background-color: var(--primary);
}
.navbar-custom span,
.navbar-brand {
    color:#fff;
    font-weight:600;
}
.section-header {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color:#fff;
    padding:1rem 1.25rem;
    border-radius:10px;
    margin:2rem 0 1.5rem;
}
.form-label {
    font-weight:600;
    color:var(--primary);
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
<div class="container">
    <span class="navbar-brand">SMK PAWYATAN DAHA 3 KEDIRI</span>
    <div class="ms-auto d-flex align-items-center">
        <span class="me-3 d-none d-md-block">
            Halo, <b><?= $_SESSION['username']; ?></b>
        </span>
        <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-lg-10">

<div class="card p-4">
<div class="card-body">

<h3 class="text-center text-primary fw-bold mb-4">
    Formulir Pendaftaran Siswa Baru
</h3>

<?php if ($data): ?>
<div class="alert alert-info">
    Data pendaftaran sudah ada. Silakan perbarui jika diperlukan.
</div>
<?php endif; ?>

<form action="process_daftar.php" method="POST" enctype="multipart/form-data">

<!-- DATA SISWA -->
<div class="section-header">
    <i class="fa fa-user me-2"></i>Data Diri Siswa
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">NISN</label>
        <input type="number" name="nisn" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jk" class="form-control" required>
            <option value="">-- Pilih --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="no_hp" class="form-control" required>
    </div>
</div>

<!-- ORANG TUA -->
<div class="section-header">
    <i class="fa fa-users me-2"></i>Data Orang Tua
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Ayah</label>
        <input type="text" name="nama_ayah" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Ibu</label>
        <input type="text" name="nama_ibu" class="form-control" required>
    </div>
</div>

<!-- UPLOAD -->
<div class="section-header">
    <i class="fa fa-upload me-2"></i>Upload Berkas
</div>

<div class="mb-3">
    <label class="form-label">Berkas Persyaratan</label>
    <input
        type="file"
        name="berkas"
        class="form-control"
        accept="application/pdf,application/zip"
        required
    >
    <div class="text-muted small mt-1">
        Format PDF atau ZIP (KK, Akta, Ijazah digabung). Maksimal 5MB.
    </div>
</div>

<div class="d-flex gap-3 mt-4">
    <button type="submit" class="btn btn-primary btn-lg w-100">
        <i class="fa fa-save me-2"></i>Simpan Pendaftaran
    </button>
    <button type="reset" class="btn btn-outline-secondary btn-lg w-100">
        Reset
    </button>
</div>

</form>

</div>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
