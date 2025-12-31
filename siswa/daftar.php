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
    <style>
        .section-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            margin-top: 2rem;
        }
        .section-header:first-of-type {
            margin-top: 0;
        }
        .section-header h5 {
            margin: 0;
            font-weight: 700;
        }
        .form-label {
            font-weight: 600;
            color: var(--primary-color);
        }
    </style>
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
        <span class="me-3 d-none d-md-block">Halo, <b><?php echo $_SESSION['username']; ?></b></span>
        <a href="../auth/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-custom p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold" style="color: var(--primary-color);">Formulir Pendaftaran Siswa Baru</h3>
                        <p class="text-muted">Silakan lengkapi data di bawah ini dengan benar dan lengkap.</p>
                    </div>

                    <?php if ($data): ?>
                    <div class="alert alert-info border-start border-5 border-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Anda sudah mendaftar. Anda dapat memperbarui data di bawah ini jika diperlukan, atau <a href="bukti_pendaftaran.php" class="fw-bold text-decoration-underline">Cetak Bukti Pendaftaran</a>.
                    </div>
                    <?php endif; ?>

                    <form action="process_daftar.php" method="POST">
                        
                        <!-- SECTION: Identitas Peserta Didik -->
                        <div class="section-header">
                            <h5><i class="fas fa-user me-2"></i>Identitas Peserta Didik</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $data['nama_lengkap'] ?? ''; ?>" required placeholder="Nama sesuai ijazah">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NISN</label>
                                <input type="text" name="nisn" class="form-control" value="<?php echo $data['nisn'] ?? ''; ?>" required placeholder="Nomor Induk Siswa Nasional">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIK</label>
                                <input type="text" name="nik" class="form-control" value="<?php echo $data['nik'] ?? ''; ?>" required placeholder="Nomor Induk Kependudukan">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?php echo $data['tempat_lahir'] ?? ''; ?>" required placeholder="Kota/Kabupaten">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo $data['tanggal_lahir'] ?? ''; ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" <?php echo ($data['jenis_kelamin'] ?? '') == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="Perempuan" <?php echo ($data['jenis_kelamin'] ?? '') == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jurusan Pilihan</label>
                                <select name="jurusan_pilihan" class="form-select" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    <option value="TKJ" <?php echo ($data['jurusan_pilihan'] ?? '') == 'TKJ' ? 'selected' : ''; ?>>Teknik Komputer & Jaringan (TKJ)</option>
                                    <option value="DKV" <?php echo ($data['jurusan_pilihan'] ?? '') == 'DKV' ? 'selected' : ''; ?>>Desain Komunikasi Visual (DKV)</option>
                                    <option value="TPM" <?php echo ($data['jurusan_pilihan'] ?? '') == 'TPM' ? 'selected' : ''; ?>>Teknik Pemesinan (TPM)</option>
                                    <option value="TKR" <?php echo ($data['jurusan_pilihan'] ?? '') == 'TKR' ? 'selected' : ''; ?>>Teknik Kendaraan Ringan (TKR)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Agama</label>
                                <select name="agama" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Islam" <?php echo ($data['agama'] ?? '') == 'Islam' ? 'selected' : ''; ?>>Islam</option>
                                    <option value="Kristen" <?php echo ($data['agama'] ?? '') == 'Kristen' ? 'selected' : ''; ?>>Kristen</option>
                                    <option value="Katolik" <?php echo ($data['agama'] ?? '') == 'Katolik' ? 'selected' : ''; ?>>Katolik</option>
                                    <option value="Hindu" <?php echo ($data['agama'] ?? '') == 'Hindu' ? 'selected' : ''; ?>>Hindu</option>
                                    <option value="Buddha" <?php echo ($data['agama'] ?? '') == 'Buddha' ? 'selected' : ''; ?>>Buddha</option>
                                    <option value="Konghucu" <?php echo ($data['agama'] ?? '') == 'Konghucu' ? 'selected' : ''; ?>>Konghucu</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. HP / WhatsApp</label>
                                <input type="text" name="no_hp" class="form-control" value="<?php echo $data['no_hp'] ?? ''; ?>" required placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Alamat Desa</label>
                                <input type="text" name="alamat_desa" class="form-control" value="<?php echo $data['alamat_desa'] ?? ''; ?>" required placeholder="Nama desa/kelurahan">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">RT</label>
                                <input type="text" name="rt" class="form-control" value="<?php echo $data['rt'] ?? ''; ?>" required placeholder="001">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">RW</label>
                                <input type="text" name="rw" class="form-control" value="<?php echo $data['rw'] ?? ''; ?>" required placeholder="001">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control" value="<?php echo $data['kecamatan'] ?? ''; ?>" required placeholder="Nama kecamatan">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-control" value="<?php echo $data['kode_pos'] ?? ''; ?>" required placeholder="64xxx">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kabupaten/Kota</label>
                                <input type="text" name="kabupaten_kota" class="form-control" value="<?php echo $data['kabupaten_kota'] ?? ''; ?>" required placeholder="Nama kabupaten/kota">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sekolah Asal</label>
                                <input type="text" name="asal_sekolah" class="form-control" value="<?php echo $data['asal_sekolah'] ?? ''; ?>" required placeholder="Nama sekolah SMP/MTs">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Ijazah <span class="text-muted">(opsional)</span></label>
                                <input type="text" name="no_ijazah" class="form-control" value="<?php echo $data['no_ijazah'] ?? ''; ?>" placeholder="Nomor ijazah">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jenis Transportasi <span class="text-muted">(opsional)</span></label>
                                <input type="text" name="jenis_transportasi" class="form-control" value="<?php echo $data['jenis_transportasi'] ?? ''; ?>" placeholder="Motor, Mobil, Angkot, dll">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jenis Tinggal <span class="text-muted">(opsional)</span></label>
                                <input type="text" name="jenis_tinggal" class="form-control" value="<?php echo $data['jenis_tinggal'] ?? ''; ?>" placeholder="Bersama orang tua, Kos, dll">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Telepon Rumah <span class="text-muted">(opsional)</span></label>
                                <input type="text" name="telepon_rumah" class="form-control" value="<?php echo $data['telepon_rumah'] ?? ''; ?>" placeholder="0354xxxxxx">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. Registrasi Akta Lahir <span class="text-muted">(opsional)</span></label>
                            <input type="text" name="no_reg_akta_lahir" class="form-control" value="<?php echo $data['no_reg_akta_lahir'] ?? ''; ?>" placeholder="Nomor registrasi akta kelahiran">
                        </div>

                        <!-- SECTION: Data Ayah Kandung -->
                        <div class="section-header">
                            <h5><i class="fas fa-male me-2"></i>Data Ayah Kandung</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" name="nama_ayah" class="form-control" value="<?php echo $data['nama_ayah'] ?? ''; ?>" required placeholder="Nama lengkap ayah">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir Ayah</label>
                                <input type="date" name="tanggal_lahir_ayah" class="form-control" value="<?php echo $data['tanggal_lahir_ayah'] ?? ''; ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">No. HP Ayah</label>
                                <input type="text" name="no_hp_ayah" class="form-control" value="<?php echo $data['no_hp_ayah'] ?? ''; ?>" required placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pekerjaan Ayah</label>
                                <input type="text" name="pekerjaan_ayah" class="form-control" value="<?php echo $data['pekerjaan_ayah'] ?? ''; ?>" required placeholder="Wiraswasta, PNS, dll">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pendidikan Terakhir Ayah</label>
                                <select name="pendidikan_ayah" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="SD" <?php echo ($data['pendidikan_ayah'] ?? '') == 'SD' ? 'selected' : ''; ?>>SD</option>
                                    <option value="SMP" <?php echo ($data['pendidikan_ayah'] ?? '') == 'SMP' ? 'selected' : ''; ?>>SMP</option>
                                    <option value="SMA/SMK" <?php echo ($data['pendidikan_ayah'] ?? '') == 'SMA/SMK' ? 'selected' : ''; ?>>SMA/SMK</option>
                                    <option value="D3" <?php echo ($data['pendidikan_ayah'] ?? '') == 'D3' ? 'selected' : ''; ?>>D3</option>
                                    <option value="S1" <?php echo ($data['pendidikan_ayah'] ?? '') == 'S1' ? 'selected' : ''; ?>>S1</option>
                                    <option value="S2" <?php echo ($data['pendidikan_ayah'] ?? '') == 'S2' ? 'selected' : ''; ?>>S2</option>
                                    <option value="S3" <?php echo ($data['pendidikan_ayah'] ?? '') == 'S3' ? 'selected' : ''; ?>>S3</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penghasilan Bulanan Ayah</label>
                            <select name="penghasilan_ayah" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="< Rp 1.000.000" <?php echo ($data['penghasilan_ayah'] ?? '') == '< Rp 1.000.000' ? 'selected' : ''; ?>>< Rp 1.000.000</option>
                                <option value="Rp 1.000.000 - Rp 2.000.000" <?php echo ($data['penghasilan_ayah'] ?? '') == 'Rp 1.000.000 - Rp 2.000.000' ? 'selected' : ''; ?>>Rp 1.000.000 - Rp 2.000.000</option>
                                <option value="Rp 2.000.000 - Rp 5.000.000" <?php echo ($data['penghasilan_ayah'] ?? '') == 'Rp 2.000.000 - Rp 5.000.000' ? 'selected' : ''; ?>>Rp 2.000.000 - Rp 5.000.000</option>
                                <option value="> Rp 5.000.000" <?php echo ($data['penghasilan_ayah'] ?? '') == '> Rp 5.000.000' ? 'selected' : ''; ?>>> Rp 5.000.000</option>
                            </select>
                        </div>

                        <!-- SECTION: Data Ibu Kandung -->
                        <div class="section-header">
                            <h5><i class="fas fa-female me-2"></i>Data Ibu Kandung</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" name="nama_ibu" class="form-control" value="<?php echo $data['nama_ibu'] ?? ''; ?>" required placeholder="Nama lengkap ibu">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir Ibu</label>
                                <input type="date" name="tanggal_lahir_ibu" class="form-control" value="<?php echo $data['tanggal_lahir_ibu'] ?? ''; ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">No. HP Ibu</label>
                                <input type="text" name="no_hp_ibu" class="form-control" value="<?php echo $data['no_hp_ibu'] ?? ''; ?>" required placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pekerjaan Ibu</label>
                                <input type="text" name="pekerjaan_ibu" class="form-control" value="<?php echo $data['pekerjaan_ibu'] ?? ''; ?>" required placeholder="Ibu Rumah Tangga, PNS, dll">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pendidikan Terakhir Ibu</label>
                                <select name="pendidikan_ibu" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="SD" <?php echo ($data['pendidikan_ibu'] ?? '') == 'SD' ? 'selected' : ''; ?>>SD</option>
                                    <option value="SMP" <?php echo ($data['pendidikan_ibu'] ?? '') == 'SMP' ? 'selected' : ''; ?>>SMP</option>
                                    <option value="SMA/SMK" <?php echo ($data['pendidikan_ibu'] ?? '') == 'SMA/SMK' ? 'selected' : ''; ?>>SMA/SMK</option>
                                    <option value="D3" <?php echo ($data['pendidikan_ibu'] ?? '') == 'D3' ? 'selected' : ''; ?>>D3</option>
                                    <option value="S1" <?php echo ($data['pendidikan_ibu'] ?? '') == 'S1' ? 'selected' : ''; ?>>S1</option>
                                    <option value="S2" <?php echo ($data['pendidikan_ibu'] ?? '') == 'S2' ? 'selected' : ''; ?>>S2</option>
                                    <option value="S3" <?php echo ($data['pendidikan_ibu'] ?? '') == 'S3' ? 'selected' : ''; ?>>S3</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penghasilan Bulanan Ibu</label>
                            <select name="penghasilan_ibu" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="< Rp 1.000.000" <?php echo ($data['penghasilan_ibu'] ?? '') == '< Rp 1.000.000' ? 'selected' : ''; ?>>< Rp 1.000.000</option>
                                <option value="Rp 1.000.000 - Rp 2.000.000" <?php echo ($data['penghasilan_ibu'] ?? '') == 'Rp 1.000.000 - Rp 2.000.000' ? 'selected' : ''; ?>>Rp 1.000.000 - Rp 2.000.000</option>
                                <option value="Rp 2.000.000 - Rp 5.000.000" <?php echo ($data['penghasilan_ibu'] ?? '') == 'Rp 2.000.000 - Rp 5.000.000' ? 'selected' : ''; ?>>Rp 2.000.000 - Rp 5.000.000</option>
                                <option value="> Rp 5.000.000" <?php echo ($data['penghasilan_ibu'] ?? '') == '> Rp 5.000.000' ? 'selected' : ''; ?>>> Rp 5.000.000</option>
                            </select>
                        </div>

                        <!-- SECTION: Data Periodik -->
                        <div class="section-header">
                            <h5><i class="fas fa-chart-line me-2"></i>Data Periodik</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tinggi Badan (cm)</label>
                                <input type="number" name="tinggi_badan" class="form-control" value="<?php echo $data['tinggi_badan'] ?? ''; ?>" required placeholder="170">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Berat Badan (kg)</label>
                                <input type="number" name="berat_badan" class="form-control" value="<?php echo $data['berat_badan'] ?? ''; ?>" required placeholder="60">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Jarak ke Sekolah (km)</label>
                                <input type="number" step="0.01" name="jarak_ke_sekolah" class="form-control" value="<?php echo $data['jarak_ke_sekolah'] ?? ''; ?>" required placeholder="5.5">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Waktu ke Sekolah (menit)</label>
                                <input type="number" name="waktu_ke_sekolah" class="form-control" value="<?php echo $data['waktu_ke_sekolah'] ?? ''; ?>" required placeholder="30">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary-custom btn-lg py-3">
                                <i class="fas fa-save me-2"></i>Simpan & Cetak Bukti Pendaftaran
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
