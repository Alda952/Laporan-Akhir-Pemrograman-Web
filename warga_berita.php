<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'warga') {
    header("Location: index.php");
    exit();
}

$data = mysqli_query($conn, "SELECT * FROM berita ORDER BY id_berita DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Berita Desa Terbaru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard" style="width: 700px; text-align: left;">
    <h1 style="text-align: center;">Kabar Berita Desa</h1>
    <div style="text-align: center;">
        <a href="dashboard_warga.php">Kembali ke Dashboard</a>
    </div>
    
    <br><br>

    <?php if(mysqli_num_rows($data) == 0) { ?>
        <p style="text-align: center;">Belum ada berita desa terbaru yang diterbitkan.</p>
    <?php } ?>

    <?php while($d = mysqli_fetch_array($data)) { ?>
    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #3498db;">
        <h2 style="margin: 0 0 5px 0; color: #2c3e50;"><?php echo $d['judul']; ?></h2>
        <small style="color: #7f8c8d;">Diterbitkan pada: <?php echo $d['tanggal']; ?></small>
        <p style="line-height: 1.6; color: #34495e; margin-top: 15px;"><?php echo nl2br($d['isi']); ?></p>
    </div>
    <?php } ?>
</div>

</body>
</html>