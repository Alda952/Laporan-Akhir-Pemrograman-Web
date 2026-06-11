<?php
session_start();
include 'koneksi.php';

// Proteksi Keamanan: Jika belum login ATAU yang login bukan warga, tolak akses
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'warga') {
    header("Location: index.php");
    exit();
}

$nik_warga = $_SESSION['nik'];

// Menghitung data khusus milik warga yang sedang login saja berdasarkan NIK
$surat_saya = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM surat WHERE nik='$nik_warga'"));
$pengaduan_saya = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE nik='$nik_warga'"));
$berita_desa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM berita"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Warga</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard" style="width: 600px;">
    <h1>Dashboard Warga</h1>
    <p>Selamat datang, <b><?php echo $_SESSION['username']; ?></b> (NIK: <?php echo $nik_warga; ?>)</p>

    <div class="card-box" style="display: flex; justify-content: center; gap: 10px; margin-bottom: 20px;">
        <div class="card" style="background: #e8f4f8; padding: 15px; border-radius: 6px; min-width: 120px;">Surat Saya <br><b><?php echo $surat_saya; ?></b></div>
        <div class="card" style="background: #e8f4f8; padding: 15px; border-radius: 6px; min-width: 120px;">Laporan Saya <br><b><?php echo $pengaduan_saya; ?></b></div>
        <div class="card" style="background: #e8f4f8; padding: 15px; border-radius: 6px; min-width: 120px;">Berita Desa <br><b><?php echo $berita_desa; ?></b></div>
    </div>

    <br>

    <h3>Layanan Mandiri Warga:</h3>
    <a href="warga_pengaduan.php">Pengaduan / Laporan</a>
    <a href="warga_surat.php">Permohonan Surat</a>
    <a href="warga_berita.php">Berita Desa</a>
    <a href="logout.php" style="background: #e74c3c;">Logout</a>

</div>

</body>
</html>