<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PPDB 2025 | SMK YAPAN Parung</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/img/logo-sekolah.png">

    <!-- CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .navbar-custom {
            background-color: #007bff;
        }
        .navbar-custom .nav-link, .navbar-custom .navbar-brand {
            color: #fff;
        }
        .navbar-custom .nav-link:hover {
            color: #ffc107;
        }
        .btn-primary-custom {
            background-color: #ffc107;
            color: #007bff;
            font-weight: 600;
        }
        .section-title {
            font-size: 2rem;
        }
        .card-custom {
            border: 1px solid #ddd;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .card-custom:hover {
            transform: translateY(-5px);
        }
        footer {
            background-color: #007bff;
        }
        .wa-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #25D366;
            color: white;
            border-radius: 50%;
            padding: 15px;
            font-size: 24px;
            z-index: 100;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbar-scroll" data-bs-offset="80" tabindex="0">

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top" id="navbar-scroll">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <span class="fw-bold">SMK YAPAN Parung</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="#home" onclick="window.scrollTo(0,0)">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#jurusan">Jurusan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#alur">Alur</a>
        </li>
        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
          <a class="btn btn-primary-custom px-4" href="auth/register.php">Daftar PPDB</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ================= HERO ================= -->
<section class="container-fluid p-5 text-center bg-primary text-white" id="home">
    <div class="d-flex justify-content-center align-items-center" style="min-height: 300px;">
        <div>
            <h1 class="display-3 fw-bold">Welcome SMK YAPAN Parung</h1>
            <p class="lead mt-3">Sekolah Menengah Kejuruan unggulan, siap mencetak lulusan kompeten dan berkarakter.</p>
            <a href="auth/register.php" class="btn btn-warning fw-bold px-5 py-3 mt-3 rounded-pill shadow">Daftar Sekarang</a>
        </div>
    </div>
</section>

<!-- ================= JURUSAN ================= -->
<section class="py-5" id="jurusan">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold section-title text-primary">Program Keahlian</h2>
            <p>Pilihan jurusan terbaik untuk masa depanmu</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card card-custom h-100 text-center p-4">
                    <div class="card-body">
                        <h4 class="card-title fw-bold">DKV</h4>
                        <p class="card-text text-muted small">Desain Komunikasi Visual</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-custom h-100 text-center p-4">
                    <div class="card-body">
                        <h4 class="card-title fw-bold">AKL</h4>
                        <p class="card-text text-muted small">Akuntansi dan Keuangan Lembaga</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-custom h-100 text-center p-4">
                    <div class="card-body">
                        <h4 class="card-title fw-bold">BDP</h4>
                        <p class="card-text text-muted small">Bisnis Daring dan Pemasaran</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-custom h-100 text-center p-4">
                    <div class="card-body">
                        <h4 class="card-title fw-bold">MPLB</h4>
                        <p class="card-text text-muted small">Manajemen Perkantoran dan Layanan Bisnis</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= ALUR ================= -->
<section class="py-5 bg-light" id="alur">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Alur Pendaftaran</h2>
        </div>
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="bg-white p-4 rounded-circle shadow-sm d-inline-block" style="width: 120px; height: 120px;">
                    <i class="fas fa-user-plus fa-2x text-primary"></i>
                </div>
                <h5 class="mt-3 fw-bold">1. Daftar Online</h5>
            </div>
            <div class="col-md-3 mb-4">
                <div class="bg-white p-4 rounded-circle shadow-sm d-inline-block" style="width: 120px; height: 120px;">
                    <i class="fas fa-file-alt fa-2x text-primary"></i>
                </div>
                <h5 class="mt-3 fw-bold">2. Isi Formulir</h5>
            </div>
            <div class="col-md-3 mb-4">
                <div class="bg-white p-4 rounded-circle shadow-sm d-inline-block" style="width: 120px; height: 120px;">
                    <i class="fas fa-check-circle fa-2x text-primary"></i>
                </div>
                <h5 class="mt-3 fw-bold">3. Verifikasi Data</h5>
            </div>
            <div class="col-md-3 mb-4">
                <div class="bg-white p-4 rounded-circle shadow-sm d-inline-block" style="width: 120px; height: 120px;">
                    <i class="fas fa-bullhorn fa-2x text-primary"></i>
                </div>
                <h5 class="mt-3 fw-bold">4. Pengumuman</h5>
            </div>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="text-white pt-5 pb-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h5 class="text-uppercase fw-bold mb-3 ls-1">Tentang</h5>
                <p class="small text-white-50">
                    SMK YAPAN Parung adalah sekolah unggulan yang siap mencetak lulusan kompeten, berkarakter, dan siap bersaing di dunia kerja.
                </p>
            </div>
            <div class="col-lg-2 mb-4 mb-lg-0">
                <h5 class="text-uppercase fw-bold mb-3 ls-1">Jelajahi</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#home" class="text-white-50 text-decoration-none">Beranda</a></li>
                    <li class="mb-2"><a href="#jurusan" class="text-white-50 text-decoration-none">Program Keahlian</a></li>
                    <li class="mb-2"><a href="#alur" class="text-white-50 text-decoration-none">Alur Pendaftaran</a></li>
                    <li class="mb-2"><a href="auth/login.php" class="text-white-50 text-decoration-none">Login Siswa</a></li>
                </ul>
            </div>
            <div class="col-lg-3 mb-4 mb-lg-0">
                <h5 class="text-uppercase fw-bold mb-3 ls-1">Kontak</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><i class="fas fa-envelope me-2"></i> smkyapanparung@gmail.com</li>
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Jl. Raya Parung No 10, Parung</li>
                    <li class="mb-2"><i class="fas fa-phone me-2"></i> +62 812-3456-7890</li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5 class="text-uppercase fw-bold mb-3 ls-1">Social</h5>
                <div class="d-flex flex-column gap-2">
                    <a href="#" class="text-white text-decoration-none"><i class="fab fa-instagram me-2"></i> Instagram</a>
                    <a href="#" class="text-white text-decoration-none"><i class="fab fa-youtube me-2"></i> Youtube</a>
                </div>
            </div>
        </div>

        <hr class="my-4" style="border-color: rgba(255,255,255,0.15);">

        <div class="text-center small text-white-50">
            <p class="mb-0">© 2025 SMK YAPAN Parung. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- WhatsApp Floating -->
<a href="https://wa.me/6281234567890" class="wa-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
