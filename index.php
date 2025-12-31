<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PPDB 2025 | SMK Pawyatan Daha 3 Kediri</title>
    <link rel="shortcut icon" href="assets/img/logo-sekolah.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/index.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body data-bs-spy="scroll" data-bs-target="#navbar-scroll" data-bs-offset="80" tabindex="0">

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top" id="navbar-scroll">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="assets/img/logo-sekolah.png" alt="Logo" width="40" class="me-2">
      <span class="d-none d-lg-block">SMK PAWYATAN DAHA 3 KEDIRI</span>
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
<!-- <section class="hero-section d-flex align-items-center" id="home">
    <div class="container">
        <div class="row align-items-center flex-column-reverse flex-lg-row">
            <div class="col-lg-6 text-center text-lg-start">
                <h2 class="display-4 fw-bold mb-2">TELAH DIBUKA!</h2>
                <h1 class="display-3 fw-bold mb-3">SPMB</h1>
                <p class="lead mb-4">
                    Sistem Penerimaan Murid Baru<br>
                    Tahun Pelajaran <b>2025 / 2026</b>
                </p>
                <a href="auth/register.php" class="btn btn-light text-primary fw-bold px-5 py-3 rounded-pill shadow">Daftar Sekarang</a>
            </div>
            <div class="col-lg-6 text-center mb-4 mb-lg-0">
                <img src="assets/img/poster.jpg" alt="Poster PPDB" class="img-fluid hero-img w-75 rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section> -->
<section class="container-fluid p-0 mb-5">
    <img src="assets/img/banner.png" alt="Banner PPDB" class="img-fluid w-100">
</section>

<!-- ================= KEUNGGULAN / JURUSAN ================= -->
<section class="py-5" id="jurusan">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold section-title" style="color: var(--primary-color);">Program Keahlian</h2>
            <p>Pilihan jurusan terbaik untuk masa depanmu</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card card-custom h-100 text-center p-4">
                    <div class="card-body">
                        <img src="assets/jurusan/TKJ.png" alt="TKJ" class="mb-3" style="height: 80px;">
                        <h4 class="card-title fw-bold">TKJ</h4>
                        <p class="card-text text-muted small">(teks pending, akan kita isi nanti)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-custom h-100 text-center p-4">
                    <div class="card-body">
                        <img src="assets/jurusan/DKV.png" alt="DKV" class="mb-3" style="height: 80px;">
                        <h4 class="card-title fw-bold">DKV</h4>
                        <p class="card-text text-muted small">(teks pending, akan kita isi nanti)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-custom h-100 text-center p-4">
                    <div class="card-body">
                        <img src="assets/jurusan/TPM.png" alt="TPM" class="mb-3" style="height: 80px;">
                        <h4 class="card-title fw-bold">TPM</h4>
                        <p class="card-text text-muted small">(teks pending, akan kita isi nanti)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-custom h-100 text-center p-4">
                    <div class="card-body">
                        <img src="assets/jurusan/TKR.png" alt="TKR" class="mb-3" style="height: 80px;">
                        <h4 class="card-title fw-bold">TKR</h4>
                        <p class="card-text text-muted small">(teks pending, akan kita isi nanti)</p>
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
            <h2 class="fw-bold" style="color: var(--primary-color);">Alur Pendaftaran</h2>
        </div>
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="bg-white p-4 rounded-circle shadow-sm d-inline-block d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                    <i class="fas fa-user-plus fa-2x text-primary"></i>
                </div>
                <h5 class="mt-3 fw-bold">1. Daftar Online</h5>
            </div>
            <div class="col-md-3 mb-4">
                <div class="bg-white p-4 rounded-circle shadow-sm d-inline-block d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                    <i class="fas fa-file-alt fa-2x text-primary"></i>
                </div>
                <h5 class="mt-3 fw-bold">2. Isi Formulir</h5>
            </div>
            <div class="col-md-3 mb-4">
                <div class="bg-white p-4 rounded-circle shadow-sm d-inline-block d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                    <i class="fas fa-check-circle fa-2x text-primary"></i>
                </div>
                <h5 class="mt-3 fw-bold">3. Verifikasi Data</h5>
            </div>
            <div class="col-md-3 mb-4">
                <div class="bg-white p-4 rounded-circle shadow-sm d-inline-block d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                    <i class="fas fa-bullhorn fa-2x text-primary"></i>
                </div>
                <h5 class="mt-3 fw-bold">4. Pengumuman</h5>
            </div>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="text-white pt-5 pb-4" style="background-color: var(--primary-color);">
    <div class="container">
        <div class="row">
            <!-- Col 1: Tentang (Wide) -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h5 class="text-uppercase fw-bold mb-3 ls-1">Tentang</h5>
                <p class="small text-white-50">
                    SMKS PAWYATAN DAHA 3 adalah Sekolah Menengah Kejuruan unggulan yang siap mencetak lulusan kompeten, berkarakter, dan siap bersaing di dunia kerja maupun industri.
                </p>
            </div>

            <!-- Col 2: Jelajahi (Narrow) -->
            <div class="col-lg-2 mb-4 mb-lg-0">
                <h5 class="text-uppercase fw-bold mb-3 ls-1">Jelajahi</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#home" class="text-white-50 text-decoration-none hover-scale">Beranda</a></li>
                    <li class="mb-2"><a href="#jurusan" class="text-white-50 text-decoration-none hover-scale">Program Keahlian</a></li>
                    <li class="mb-2"><a href="#alur" class="text-white-50 text-decoration-none hover-scale">Alur Pendaftaran</a></li>
                    <li class="mb-2"><a href="auth/login.php" class="text-white-50 text-decoration-none hover-scale">Login Siswa</a></li>
                </ul>
            </div>

            <!-- Col 3: Profile (Medium) -->
            <div class="col-lg-3 mb-4 mb-lg-0">
                <h5 class="text-uppercase fw-bold mb-3 ls-1">Profile</h5>
                <ul class="list-unstyled small">
                    <li class="mb-3">
                        <a href="mailto:smkdaha3kdr@gmail.com" class="text-white text-decoration-none">
                            <i class="fas fa-envelope me-2"></i> smkdaha3kdr@gmail.com
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="https://maps.google.com/?q=SMK+Pawyatan+Daha+3+Kediri" target="_blank" class="text-white text-decoration-none">
                            <i class="fas fa-map-marker-alt me-2"></i> Jl. Soekarno Hatta No 49B Sukorejo
                        </a>
                    </li>
                    <li class="mb-3">
                        <span class="text-white">
                            <i class="fas fa-phone me-2"></i> +62 857-3222-9557
                        </span>
                    </li>
                </ul>
            </div>

            <!-- Col 4: Social (Medium) -->
            <div class="col-lg-3">
                <h5 class="text-uppercase fw-bold mb-3 ls-1">Social</h5>
                <div class="d-flex flex-column gap-2">
                    <a href="https://www.tiktok.com/@pandaga_kediri" target="_blank" class="text-white text-decoration-none hover-scale">
                        <i class="fab fa-tiktok me-2" style="width: 20px;"></i> Tiktok
                    </a>
                    <a href="https://www.youtube.com/@smkpawyatandaha-3kedirioff464" target="_blank" class="text-white text-decoration-none hover-scale">
                        <i class="fab fa-youtube me-2" style="width: 20px;"></i> Youtube
                    </a>
                    <a href="https://www.instagram.com/pandaga_kediri/" target="_blank" class="text-white text-decoration-none hover-scale">
                        <i class="fab fa-instagram me-2" style="width: 20px;"></i> Instagram
                    </a>
                </div>
            </div>
        </div>
        
        <hr class="my-4" style="border-color: rgba(255,255,255,0.15);">
        
        <div class="text-center small text-white-50">
            <p class="mb-0">© 2025 SMK Pawyatan Daha 3 Kediri. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- ================= WHATSAPP FLOAT ================= -->
<a href="https://wa.me/6285732229557" class="wa-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Force scroll to top on reload to prevent jumping to sections
    if (history.scrollRestoration) {
        history.scrollRestoration = 'manual';
    } else {
        window.onbeforeunload = function () {
            window.scrollTo(0, 0);
        }
    }

    window.onload = function() {
        // Clear hash from URL without refreshing
        history.replaceState(null, null, ' ');
        window.scrollTo(0, 0);
    };
</script>
