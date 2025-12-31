<?php
session_start();
include '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $asal_sekolah = mysqli_real_escape_string($conn, $_POST['asal_sekolah']);
    $jurusan_pilihan = mysqli_real_escape_string($conn, $_POST['jurusan_pilihan']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    // Cek apakah data sudah ada
    $check = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE user_id = '$user_id'");
    if (mysqli_num_rows($check) > 0) {
        $sql = "UPDATE pendaftaran SET nisn='$nisn', asal_sekolah='$asal_sekolah', jurusan_pilihan='$jurusan_pilihan', alamat='$alamat', no_hp='$no_hp' WHERE user_id='$user_id'";
    } else {
        $sql = "INSERT INTO pendaftaran (user_id, nisn, asal_sekolah, jurusan_pilihan, alamat, no_hp) VALUES ('$user_id', '$nisn', '$asal_sekolah', '$jurusan_pilihan', '$alamat', '$no_hp')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: bukti_pendaftaran.php");
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>
