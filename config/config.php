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
        nama VARCHAR(100) NOT NULL,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'siswa') DEFAULT 'siswa',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($setup_conn, $sql_users);
    
    // 3. Buat Admin Default (Idempotent: Insert Ignore)
    $admin_sql = "INSERT IGNORE INTO users (nama, username, password, role) VALUES 
                  ('Administrator', 'admin', 'admin123', 'admin')";
    mysqli_query($setup_conn, $admin_sql);
    
    // 4. Buat Tabel Pendaftaran
    $sql_pendaftaran = "CREATE TABLE IF NOT EXISTS pendaftaran (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        nisn VARCHAR(20) NOT NULL,
        asal_sekolah VARCHAR(100) NOT NULL,
        jurusan_pilihan VARCHAR(50) NOT NULL,
        alamat TEXT NOT NULL,
        no_hp VARCHAR(20) NOT NULL,
        tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    mysqli_query($setup_conn, $sql_pendaftaran);
    
    mysqli_close($setup_conn);
}
?>
