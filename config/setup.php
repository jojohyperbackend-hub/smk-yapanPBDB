<?php
define('SkipDBConnection', true);
include 'config.php';

// Koneksi tanpa memilih database terlebih dahulu
$conn = mysqli_connect($db_host, $db_user, $db_pass);

if (!$conn) {
    die("Koneksi ke server database gagal: " . mysqli_connect_error());
}

// 1. Buat Database jika belum ada
$sql_db = "CREATE DATABASE IF NOT EXISTS $db_name";
if (mysqli_query($conn, $sql_db)) {
    echo "Database '$db_name' siap.<br>";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// Pilih database
mysqli_select_db($conn, $db_name);

// 2. Buat Tabel Users
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'siswa') DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql_users)) {
    echo "Tabel 'users' siap.<br>";
} else {
    echo "Error creating table users: " . mysqli_error($conn) . "<br>";
}

// 3. Buat Admin Default (Idempotent: Insert Ignore)
// Password: admin123
$admin_sql = "INSERT IGNORE INTO users (nama, username, password, role) VALUES 
              ('Administrator', 'admin', 'admin123', 'admin')";
mysqli_query($conn, $admin_sql);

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

if (mysqli_query($conn, $sql_pendaftaran)) {
    echo "Tabel 'pendaftaran' siap.<br>";
} else {
    echo "Error creating table pendaftaran: " . mysqli_error($conn) . "<br>";
}

echo "Setup selesai! Silakan <a href='../auth/login.php'>Login</a>.";
?>
