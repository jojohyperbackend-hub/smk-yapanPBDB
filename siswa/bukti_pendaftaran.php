<?php
session_start();
include '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT p.*, u.nama FROM pendaftaran p JOIN users u ON p.user_id = u.id WHERE p.user_id = '$user_id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: daftar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran - PPDB</title>
    <style>
        body { font-family: 'Times New Roman', serif; padding: 40px; }
        .card { width: 100%; max-width: 700px; margin: auto; border: 2px solid #000; padding: 30px; }
        .header { text-align: center; border-bottom: 2px double #000; padding-bottom: 20px; margin-bottom: 30px; }
        .header img { width: 80px; float: left; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header h3 { margin: 5px 0; font-weight: normal; }
        .content table { width: 100%; font-size: 16px; }
        .content table td { padding: 8px; vertical-align: top; }
        .footer { text-align: right; margin-top: 50px; }
        .btn-print { margin-top: 20px; display: block; width: 100%; padding: 10px; background: #007bff; color: white; text-align: center; text-decoration: none; border: none; font-size: 16px; cursor: pointer; }
        @media print {
            .btn-print, .back-link { display: none; }
            body { padding: 0; }
            .card { border: none; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="card">
    <div class="header">
        <!-- Pastikan path gambar benar atau hapus jika tidak ada -->
        <!-- <img src="../assets/img/logo-sekolah.png" alt="Logo"> -->
        <h1>BUKTI PENDAFTARAN PPDB 2025</h1>
        <h3>SMK PAWYATAN DAHA 3 KEDIRI</h3>
    </div>

    <div class="content">
        <table>
            <tr>
                <td width="200">ID Pendaftaran</td>
                <td>: <b>REG-<?php echo str_pad($data['id'], 5, '0', STR_PAD_LEFT); ?></b></td>
            </tr>
            <tr>
                <td>Nama Lengkap</td>
                <td>: <?php echo strtoupper($data['nama']); ?></td>
            </tr>
            <tr>
                <td>NISN</td>
                <td>: <?php echo $data['nisn']; ?></td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td>: <?php echo $data['asal_sekolah']; ?></td>
            </tr>
            <tr>
                <td>Jurusan Pilihan</td>
                <td>: <?php echo $data['jurusan_pilihan']; ?></td>
            </tr>
            <tr>
                <td>Tanggal Daftar</td>
                <td>: <?php echo date('d F Y', strtotime($data['tanggal_daftar'])); ?></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Kediri, <?php echo date('d F Y'); ?></p>
        <br><br><br>
        <p>( Panitia PPDB )</p>
    </div>
</div>

<a href="daftar.php" class="back-link" style="display:block; text-align:center; margin-top: 20px; color: blue;">Kembali</a>

</body>
</html>
