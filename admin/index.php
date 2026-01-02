<?php
session_start();
include '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'];

    /* =========================
       VALIDASI & UPLOAD BERKAS
    ========================== */

    if (!isset($_FILES['berkas']) || $_FILES['berkas']['error'] !== 0) {
        die("Berkas wajib diupload.");
    }

    $allowed_ext  = ['pdf', 'jpg', 'jpeg', 'txt'];
    $allowed_mime = [
        'application/pdf',
        'image/jpeg',
        'text/plain'
    ];
    $max_size = 5 * 1024 * 1024; // 5MB

    $file_name = $_FILES['berkas']['name'];
    $file_size = $_FILES['berkas']['size'];
    $file_tmp  = $_FILES['berkas']['tmp_name'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_ext)) {
        die("Format file tidak diizinkan. Gunakan PDF / JPG / TXT.");
    }

    if ($file_size > $max_size) {
        die("Ukuran file maksimal 5MB.");
    }

    // Cek MIME (anti fake extension)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file_tmp);
    finfo_close($finfo);

    if (!in_array($mime, $allowed_mime)) {
        die("Tipe file tidak valid.");
    }

    // Folder upload
    $upload_dir = "../uploads/berkas/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Nama file FINAL (1 user = 1 file, overwrite)
    $new_name = "berkas_" . $user_id . "." . $file_ext;
    $target_file = $upload_dir . $new_name;

    // Hapus file lama jika ada
    if (file_exists($target_file)) {
        unlink($target_file);
    }

    if (!move_uploaded_file($file_tmp, $target_file)) {
        die("Gagal upload berkas.");
    }

    /* =========================
       AMBIL DATA FORM (ASLI LU)
    ========================== */

    function esc($v) {
        global $conn;
        return mysqli_real_escape_string($conn, $v ?? '');
    }

    $nama_lengkap = esc($_POST['nama_lengkap']);
    $nisn = esc($_POST['nisn']);
    $nik = esc($_POST['nik']);
    $tempat_lahir = esc($_POST['tempat_lahir']);
    $tanggal_lahir = esc($_POST['tanggal_lahir']);
    $jenis_kelamin = esc($_POST['jenis_kelamin']);
    $jurusan_pilihan = esc($_POST['jurusan_pilihan']);
    $agama = esc($_POST['agama']);
    $no_hp = esc($_POST['no_hp']);
    $alamat_desa = esc($_POST['alamat_desa']);
    $rt = esc($_POST['rt']);
    $rw = esc($_POST['rw']);
    $kecamatan = esc($_POST['kecamatan']);
    $kode_pos = esc($_POST['kode_pos']);
    $kabupaten_kota = esc($_POST['kabupaten_kota']);
    $asal_sekolah = esc($_POST['asal_sekolah']);
    $no_ijazah = esc($_POST['no_ijazah']);
    $jenis_transportasi = esc($_POST['jenis_transportasi']);
    $jenis_tinggal = esc($_POST['jenis_tinggal']);
    $telepon_rumah = esc($_POST['telepon_rumah']);
    $no_reg_akta_lahir = esc($_POST['no_reg_akta_lahir']);

    $nama_ayah = esc($_POST['nama_ayah']);
    $tanggal_lahir_ayah = esc($_POST['tanggal_lahir_ayah']);
    $no_hp_ayah = esc($_POST['no_hp_ayah']);
    $pekerjaan_ayah = esc($_POST['pekerjaan_ayah']);
    $pendidikan_ayah = esc($_POST['pendidikan_ayah']);
    $penghasilan_ayah = esc($_POST['penghasilan_ayah']);

    $nama_ibu = esc($_POST['nama_ibu']);
    $tanggal_lahir_ibu = esc($_POST['tanggal_lahir_ibu']);
    $no_hp_ibu = esc($_POST['no_hp_ibu']);
    $pekerjaan_ibu = esc($_POST['pekerjaan_ibu']);
    $pendidikan_ibu = esc($_POST['pendidikan_ibu']);
    $penghasilan_ibu = esc($_POST['penghasilan_ibu']);

    $tinggi_badan = esc($_POST['tinggi_badan']);
    $berat_badan = esc($_POST['berat_badan']);
    $jarak_ke_sekolah = esc($_POST['jarak_ke_sekolah']);
    $waktu_ke_sekolah = esc($_POST['waktu_ke_sekolah']);

    /* =========================
       INSERT / UPDATE (ASLI)
    ========================== */

    $check = mysqli_query($conn, "SELECT id FROM pendaftaran WHERE user_id='$user_id'");

    if (mysqli_num_rows($check) > 0) {

        $sql = "UPDATE pendaftaran SET
            nama_lengkap='$nama_lengkap',
            nisn='$nisn',
            nik='$nik',
            tempat_lahir='$tempat_lahir',
            tanggal_lahir='$tanggal_lahir',
            jenis_kelamin='$jenis_kelamin',
            jurusan_pilihan='$jurusan_pilihan',
            agama='$agama',
            no_hp='$no_hp',
            alamat_desa='$alamat_desa',
            rt='$rt',
            rw='$rw',
            kecamatan='$kecamatan',
            kode_pos='$kode_pos',
            kabupaten_kota='$kabupaten_kota',
            asal_sekolah='$asal_sekolah',
            no_ijazah='$no_ijazah',
            jenis_transportasi='$jenis_transportasi',
            jenis_tinggal='$jenis_tinggal',
            telepon_rumah='$telepon_rumah',
            no_reg_akta_lahir='$no_reg_akta_lahir',
            nama_ayah='$nama_ayah',
            tanggal_lahir_ayah='$tanggal_lahir_ayah',
            no_hp_ayah='$no_hp_ayah',
            pekerjaan_ayah='$pekerjaan_ayah',
            pendidikan_ayah='$pendidikan_ayah',
            penghasilan_ayah='$penghasilan_ayah',
            nama_ibu='$nama_ibu',
            tanggal_lahir_ibu='$tanggal_lahir_ibu',
            no_hp_ibu='$no_hp_ibu',
            pekerjaan_ibu='$pekerjaan_ibu',
            pendidikan_ibu='$pendidikan_ibu',
            penghasilan_ibu='$penghasilan_ibu',
            tinggi_badan='$tinggi_badan',
            berat_badan='$berat_badan',
            jarak_ke_sekolah='$jarak_ke_sekolah',
            waktu_ke_sekolah='$waktu_ke_sekolah'
            WHERE user_id='$user_id'";

    } else {

        $sql = "INSERT INTO pendaftaran (
            user_id, nama_lengkap, nisn, nik, tempat_lahir, tanggal_lahir,
            jenis_kelamin, jurusan_pilihan, agama, no_hp, alamat_desa, rt, rw,
            kecamatan, kode_pos, kabupaten_kota, asal_sekolah, no_ijazah,
            jenis_transportasi, jenis_tinggal, telepon_rumah, no_reg_akta_lahir,
            nama_ayah, tanggal_lahir_ayah, no_hp_ayah, pekerjaan_ayah,
            pendidikan_ayah, penghasilan_ayah,
            nama_ibu, tanggal_lahir_ibu, no_hp_ibu, pekerjaan_ibu,
            pendidikan_ibu, penghasilan_ibu,
            tinggi_badan, berat_badan, jarak_ke_sekolah, waktu_ke_sekolah
        ) VALUES (
            '$user_id', '$nama_lengkap', '$nisn', '$nik', '$tempat_lahir', '$tanggal_lahir',
            '$jenis_kelamin', '$jurusan_pilihan', '$agama', '$no_hp', '$alamat_desa', '$rt', '$rw',
            '$kecamatan', '$kode_pos', '$kabupaten_kota', '$asal_sekolah', '$no_ijazah',
            '$jenis_transportasi', '$jenis_tinggal', '$telepon_rumah', '$no_reg_akta_lahir',
            '$nama_ayah', '$tanggal_lahir_ayah', '$no_hp_ayah', '$pekerjaan_ayah',
            '$pendidikan_ayah', '$penghasilan_ayah',
            '$nama_ibu', '$tanggal_lahir_ibu', '$no_hp_ibu', '$pekerjaan_ibu',
            '$pendidikan_ibu', '$penghasilan_ibu',
            '$tinggi_badan', '$berat_badan', '$jarak_ke_sekolah', '$waktu_ke_sekolah'
        )";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: bukti_pendaftaran.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
