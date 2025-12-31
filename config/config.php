<?php
// Konfigurasi Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'ppdb';

// Skip connection if defined (used by setup.php)
if (!defined('SkipDBConnection')) {
    // Coba koneksi ke database utama
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

    // Jika error (misal database belum ada), jalankan auto-setup
    if (!$conn) {
        // Cek apakah errornya karena unknown database (Code 1049)
        if (mysqli_connect_errno() == 1049) {
            // Auto-setup: Buat database dan tabel
            autoSetupDatabase($db_host, $db_user, $db_pass, $db_name);
            
            // Coba koneksi lagi setelah setup
            $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
            if (!$conn) {
                die("Koneksi database gagal setelah setup: " . mysqli_connect_error());
            }
        } else {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }
    } else {
        // Database ada, tapi cek apakah tabel-tabel sudah ada
        $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
        if (mysqli_num_rows($table_check) == 0) {
            // Tabel belum ada, jalankan setup
            mysqli_close($conn);
            autoSetupDatabase($db_host, $db_user, $db_pass, $db_name);
            $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
        }
    }
}

function autoSetupDatabase($host, $user, $pass, $dbname) {
    // Koneksi tanpa memilih database terlebih dahulu
    $setup_conn = mysqli_connect($host, $user, $pass);
    
    if (!$setup_conn) {
        die("Koneksi ke server database gagal: " . mysqli_connect_error());
    }
    
    // 1. Buat Database jika belum ada
    $sql_db = "CREATE DATABASE IF NOT EXISTS $dbname";
    mysqli_query($setup_conn, $sql_db);
    
    // Pilih database
    mysqli_select_db($setup_conn, $dbname);
    
    // 2. Buat Tabel Users
    $sql_users = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'siswa') DEFAULT 'siswa',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($setup_conn, $sql_users);
    
    // 3. Buat Default Users (Admin & Test User)
    $default_users = "INSERT IGNORE INTO users (username, email, password, role) VALUES 
                      ('admin', 'admin@ppdb.sch.id', 'admin', 'admin'),
                      ('parid', 'parid@example.com', 'parid', 'siswa')";
    mysqli_query($setup_conn, $default_users);
    
    // 4. Buat Tabel Pendaftaran dengan semua field baru
    $sql_pendaftaran = "CREATE TABLE IF NOT EXISTS pendaftaran (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        
        -- Identitas Peserta Didik
        nama_lengkap VARCHAR(100) NOT NULL,
        nisn VARCHAR(20) NOT NULL,
        nik VARCHAR(20) NOT NULL,
        tempat_lahir VARCHAR(50) NOT NULL,
        tanggal_lahir DATE NOT NULL,
        jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
        jurusan_pilihan VARCHAR(50) NOT NULL,
        agama ENUM('Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu') NOT NULL,
        no_hp VARCHAR(20) NOT NULL,
        alamat_desa VARCHAR(100) NOT NULL,
        rt VARCHAR(5) NOT NULL,
        rw VARCHAR(5) NOT NULL,
        kecamatan VARCHAR(50) NOT NULL,
        kode_pos VARCHAR(10) NOT NULL,
        kabupaten_kota VARCHAR(50) NOT NULL,
        asal_sekolah VARCHAR(100) NOT NULL,
        no_ijazah VARCHAR(50),
        jenis_transportasi VARCHAR(50),
        jenis_tinggal VARCHAR(50),
        telepon_rumah VARCHAR(20),
        no_reg_akta_lahir VARCHAR(50),
        
        -- Data Ayah Kandung
        nama_ayah VARCHAR(100) NOT NULL,
        tanggal_lahir_ayah DATE NOT NULL,
        no_hp_ayah VARCHAR(20) NOT NULL,
        pekerjaan_ayah VARCHAR(50) NOT NULL,
        pendidikan_ayah VARCHAR(50) NOT NULL,
        penghasilan_ayah VARCHAR(50) NOT NULL,
        
        -- Data Ibu Kandung
        nama_ibu VARCHAR(100) NOT NULL,
        tanggal_lahir_ibu DATE NOT NULL,
        no_hp_ibu VARCHAR(20) NOT NULL,
        pekerjaan_ibu VARCHAR(50) NOT NULL,
        pendidikan_ibu VARCHAR(50) NOT NULL,
        penghasilan_ibu VARCHAR(50) NOT NULL,
        
        -- Data Periodik
        tinggi_badan INT NOT NULL,
        berat_badan INT NOT NULL,
        jarak_ke_sekolah DECIMAL(5,2) NOT NULL,
        waktu_ke_sekolah INT NOT NULL,
        
        tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    mysqli_query($setup_conn, $sql_pendaftaran);
    
    mysqli_close($setup_conn);
}
?>
