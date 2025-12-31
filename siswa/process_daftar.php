<?php
session_start();
include '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    
    // Identitas Peserta Didik
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $jurusan_pilihan = mysqli_real_escape_string($conn, $_POST['jurusan_pilihan']);
    $agama = mysqli_real_escape_string($conn, $_POST['agama']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat_desa = mysqli_real_escape_string($conn, $_POST['alamat_desa']);
    $rt = mysqli_real_escape_string($conn, $_POST['rt']);
    $rw = mysqli_real_escape_string($conn, $_POST['rw']);
    $kecamatan = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $kode_pos = mysqli_real_escape_string($conn, $_POST['kode_pos']);
    $kabupaten_kota = mysqli_real_escape_string($conn, $_POST['kabupaten_kota']);
    $asal_sekolah = mysqli_real_escape_string($conn, $_POST['asal_sekolah']);
    $no_ijazah = mysqli_real_escape_string($conn, $_POST['no_ijazah'] ?? '');
    $jenis_transportasi = mysqli_real_escape_string($conn, $_POST['jenis_transportasi'] ?? '');
    $jenis_tinggal = mysqli_real_escape_string($conn, $_POST['jenis_tinggal'] ?? '');
    $telepon_rumah = mysqli_real_escape_string($conn, $_POST['telepon_rumah'] ?? '');
    $no_reg_akta_lahir = mysqli_real_escape_string($conn, $_POST['no_reg_akta_lahir'] ?? '');
    
    // Data Ayah
    $nama_ayah = mysqli_real_escape_string($conn, $_POST['nama_ayah']);
    $tanggal_lahir_ayah = mysqli_real_escape_string($conn, $_POST['tanggal_lahir_ayah']);
    $no_hp_ayah = mysqli_real_escape_string($conn, $_POST['no_hp_ayah']);
    $pekerjaan_ayah = mysqli_real_escape_string($conn, $_POST['pekerjaan_ayah']);
    $pendidikan_ayah = mysqli_real_escape_string($conn, $_POST['pendidikan_ayah']);
    $penghasilan_ayah = mysqli_real_escape_string($conn, $_POST['penghasilan_ayah']);
    
    // Data Ibu
    $nama_ibu = mysqli_real_escape_string($conn, $_POST['nama_ibu']);
    $tanggal_lahir_ibu = mysqli_real_escape_string($conn, $_POST['tanggal_lahir_ibu']);
    $no_hp_ibu = mysqli_real_escape_string($conn, $_POST['no_hp_ibu']);
    $pekerjaan_ibu = mysqli_real_escape_string($conn, $_POST['pekerjaan_ibu']);
    $pendidikan_ibu = mysqli_real_escape_string($conn, $_POST['pendidikan_ibu']);
    $penghasilan_ibu = mysqli_real_escape_string($conn, $_POST['penghasilan_ibu']);
    
    // Data Periodik
    $tinggi_badan = mysqli_real_escape_string($conn, $_POST['tinggi_badan']);
    $berat_badan = mysqli_real_escape_string($conn, $_POST['berat_badan']);
    $jarak_ke_sekolah = mysqli_real_escape_string($conn, $_POST['jarak_ke_sekolah']);
    $waktu_ke_sekolah = mysqli_real_escape_string($conn, $_POST['waktu_ke_sekolah']);

    // Cek apakah data sudah ada
    $check = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE user_id = '$user_id'");
    
    if (mysqli_num_rows($check) > 0) {
        // Update data yang sudah ada
        $sql = "UPDATE pendaftaran SET 
                nama_lengkap='$nama_lengkap', nisn='$nisn', nik='$nik', 
                tempat_lahir='$tempat_lahir', tanggal_lahir='$tanggal_lahir', 
                jenis_kelamin='$jenis_kelamin', jurusan_pilihan='$jurusan_pilihan', 
                agama='$agama', no_hp='$no_hp', alamat_desa='$alamat_desa', 
                rt='$rt', rw='$rw', kecamatan='$kecamatan', kode_pos='$kode_pos', 
                kabupaten_kota='$kabupaten_kota', asal_sekolah='$asal_sekolah', 
                no_ijazah='$no_ijazah', jenis_transportasi='$jenis_transportasi', 
                jenis_tinggal='$jenis_tinggal', telepon_rumah='$telepon_rumah', 
                no_reg_akta_lahir='$no_reg_akta_lahir',
                nama_ayah='$nama_ayah', tanggal_lahir_ayah='$tanggal_lahir_ayah', 
                no_hp_ayah='$no_hp_ayah', pekerjaan_ayah='$pekerjaan_ayah', 
                pendidikan_ayah='$pendidikan_ayah', penghasilan_ayah='$penghasilan_ayah',
                nama_ibu='$nama_ibu', tanggal_lahir_ibu='$tanggal_lahir_ibu', 
                no_hp_ibu='$no_hp_ibu', pekerjaan_ibu='$pekerjaan_ibu', 
                pendidikan_ibu='$pendidikan_ibu', penghasilan_ibu='$penghasilan_ibu',
                tinggi_badan='$tinggi_badan', berat_badan='$berat_badan', 
                jarak_ke_sekolah='$jarak_ke_sekolah', waktu_ke_sekolah='$waktu_ke_sekolah'
                WHERE user_id='$user_id'";
    } else {
        // Insert data baru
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
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>
