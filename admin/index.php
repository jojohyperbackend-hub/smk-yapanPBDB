<?php
session_start();
include '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* ======================
   HAPUS DATA
====================== */
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $q = mysqli_query($conn, "SELECT user_id FROM pendaftaran WHERE id='$id'");
    if ($d = mysqli_fetch_assoc($q)) {
        foreach (glob("../uploads/berkas/berkas_" . $d['user_id'] . "_*") as $f) {
            unlink($f);
        }
        mysqli_query($conn, "DELETE FROM pendaftaran WHERE id='$id'");
    }
    header("Location: index.php");
    exit;
}

/* ======================
   DETAIL DATA
====================== */
$detail = null;
if (isset($_GET['detail'])) {
    $id = intval($_GET['detail']);
    $q = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id='$id'");
    $detail = mysqli_fetch_assoc($q);
}

/* ======================
   LIST DATA
====================== */
$data = mysqli_query($conn, "SELECT * FROM pendaftaran ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin PPDB | SMK YAPAN</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
.navbar-yapan {
    background: linear-gradient(135deg,#0d6efd,#084298);
}
.section {
    background:#0d6efd;
    color:#fff;
    padding:8px 15px;
    border-radius:6px;
    margin-top:20px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-yapan navbar-dark sticky-top">
<div class="container-fluid px-4">
    <span class="navbar-brand fw-bold">ADMIN PPDB – SMK YAPAN</span>
    <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
</div>
</nav>

<div class="container py-4">

<?php if ($detail): ?>
<!-- ================= DETAIL ================= -->
<a href="index.php" class="btn btn-secondary mb-3">
    <i class="fa fa-arrow-left"></i> Kembali
</a>

<div class="card shadow">
<div class="card-body">

<h5 class="fw-bold text-primary mb-3">
    <i class="fa fa-user"></i> Detail Pendaftar
</h5>

<div class="section">Data Siswa</div>
<table class="table table-bordered mt-2">
<tr><th width="30%">Nama Lengkap</th><td><?= $detail['nama_lengkap']; ?></td></tr>
<tr><th>NISN</th><td><?= $detail['nisn']; ?></td></tr>
<tr><th>Tempat Lahir</th><td><?= $detail['tempat_lahir']; ?></td></tr>
<tr><th>Jenis Kelamin</th><td><?= $detail['jenis_kelamin']; ?></td></tr>
<tr><th>No HP</th><td><?= $detail['no_hp']; ?></td></tr>
</table>

<div class="section">Data Orang Tua</div>
<table class="table table-bordered mt-2">
<tr><th width="30%">Nama Ayah</th><td><?= $detail['nama_ayah']; ?></td></tr>
<tr><th>Nama Ibu</th><td><?= $detail['nama_ibu']; ?></td></tr>
</table>

<div class="section">Berkas Upload</div>
<?php
$files = glob("../uploads/berkas/berkas_" . $detail['user_id'] . "_*");
if ($files):
?>
<a href="<?= $files[0]; ?>" class="btn btn-primary mt-2" target="_blank">
    <i class="fa fa-download"></i> Download Berkas
</a>
<?php else: ?>
<p class="text-danger mt-2">Berkas tidak ditemukan</p>
<?php endif; ?>

</div>
</div>

<?php else: ?>
<!-- ================= LIST ================= -->
<div class="card shadow">
<div class="card-body">

<h5 class="fw-bold text-primary mb-3">
    <i class="fa fa-database"></i> Data Pendaftar
</h5>

<table class="table table-striped table-bordered align-middle">
<thead class="table-primary text-center">
<tr>
<th>No</th>
<th>Nama</th>
<th>NISN</th>
<th>Jenis Kelamin</th>
<th>No HP</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=mysqli_fetch_assoc($data)): ?>
<tr>
<td class="text-center"><?= $no++; ?></td>
<td><?= $r['nama_lengkap']; ?></td>
<td class="text-center"><?= $r['nisn']; ?></td>
<td class="text-center"><?= $r['jenis_kelamin']; ?></td>
<td><?= $r['no_hp']; ?></td>
<td class="text-center">
    <a href="?detail=<?= $r['id']; ?>" class="btn btn-info btn-sm">
        <i class="fa fa-eye"></i>
    </a>
    <a href="?hapus=<?= $r['id']; ?>" class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin hapus data ini?')">
        <i class="fa fa-trash"></i>
    </a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>
<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
