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
    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="../assets/img/logo-sekolah.png" alt="Logo" width="40" class="me-2">
      <span>SMK PAWYATAN DAHA 3 KEDIRI</span>
    </a>
    <div class="ms-auto d-flex align-items-center">
        <span class="me-3 d-none d-md-block">Halo, <b><?php echo $_SESSION['nama']; ?></b></span>
        <a href="../auth/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-custom p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold" style="color: var(--primary-color);">Formulir Pendaftaran Siswa Baru</h3>
                        <p class="text-muted">Silakan lengkapi data di bawah ini dengan benar.</p>
                    </div>

                    <?php if ($data): ?>
                    <div class="alert alert-info border-start border-5 border-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Anda sudah mendaftar. Anda dapat memperbarui data di bawah ini jika diperlukan, atau <a href="bukti_pendaftaran.php" class="fw-bold text-decoration-underline">Cetak Bukti Pendaftaran</a>.
                    </div>
                    <?php endif; ?>

                    <form action="process_daftar.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">NISN</label>
                            <input type="text" name="nisn" class="form-control" value="<?php echo $data['nisn'] ?? ''; ?>" required placeholder="Masukkan NISN">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Asal Sekolah</label>
                            <input type="text" name="asal_sekolah" class="form-control" value="<?php echo $data['asal_sekolah'] ?? ''; ?>" required placeholder="Nama sekolah sebelumnya">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jurusan Pilihan</label>
                            <select name="jurusan_pilihan" class="form-select" required>
                                <option value="">-- Pilih Jurusan --</option>
                                <option value="TKJ" <?php echo ($data['jurusan_pilihan'] ?? '') == 'TKJ' ? 'selected' : ''; ?>>Teknik Komputer & Jaringan (TKJ)</option>
                                <option value="DKV" <?php echo ($data['jurusan_pilihan'] ?? '') == 'DKV' ? 'selected' : ''; ?>>Desain Komunikasi Visual (DKV)</option>
                                <option value="TPM" <?php echo ($data['jurusan_pilihan'] ?? '') == 'TPM' ? 'selected' : ''; ?>>Teknik Pemesinan (TPM)</option>
                                <option value="TKR" <?php echo ($data['jurusan_pilihan'] ?? '') == 'TKR' ? 'selected' : ''; ?>>Teknik Kendaraan Ringan (TKR)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="4" required placeholder="Alamat lengkap sesuai KK"><?php echo $data['alamat'] ?? ''; ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" value="<?php echo $data['no_hp'] ?? ''; ?>" required placeholder="08xxxxxxxxxx">
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary-custom btn-lg">Simpan & Cetak Bukti</button>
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
