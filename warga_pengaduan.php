<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'warga') {
    header("Location: index.php");
    exit();
}

$nik_warga = $_SESSION['nik'];

// Proses Simpan Pengaduan Warga
if (isset($_POST['kirim_laporan'])) {
    $isi_pengaduan = $_POST['isi_pengaduan'];
    $tanggal = date('Y-m-d');
    $status = "Pending"; // Otomatis diset pending untuk divalidasi admin

    mysqli_query($conn, "INSERT INTO pengaduan (nik, isi_pengaduan, tanggal, status) VALUES ('$nik_warga', '$isi_pengaduan', '$tanggal', '$status')");
    header("Location: warga_pengaduan.php");
    exit();
}

// Mengambil data pengaduan khusus milik warga yang login saja
$data = mysqli_query($conn, "SELECT * FROM pengaduan WHERE nik='$nik_warga' ORDER BY id_pengaduan DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengaduan Warga</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard" style="width: 700px;">
    <h1>Layanan Pengaduan Warga</h1>
    <a href="dashboard_warga.php">Kembali ke Dashboard</a>
    
    <br><br>
    
    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; text-align: left; margin-bottom: 20px;">
        <h3 style="margin-top:0;">Tulis Laporan / Keluhan Baru:</h3>
        <form method="POST">
            <textarea name="isi_pengaduan" placeholder="Tuliskan detail laporan Anda di sini..." style="width:96%; height:80px; padding:10px; border-radius:6px; border:1px solid #ccc; font-family:Arial;" required></textarea><br><br>
            <button type="submit" name="kirim_laporan" style="padding: 10px 20px; background: #2ecc71; color: white; border: none; border-radius: 6px; cursor: pointer;">Kirim Laporan</button>
        </form>
    </div>

    <h3>Riwayat Laporan Anda:</h3>
    <table border="1" width="100%" cellpadding="10" style="border-collapse: collapse;">
        <tr style="background: #3498db; color: white;">
            <th>Tanggal</th>
            <th>Isi Laporan / Pengaduan</th>
            <th>Status Tindak Lanjut</th>
        </tr>
        <?php if(mysqli_num_rows($data) == 0) { ?>
            <tr><td colspan="3">Anda belum pernah mengirimkan laporan.</td></tr>
        <?php } ?>
        <?php while($d = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?php echo $d['tanggal']; ?></td>
            <td><?php echo $d['isi_pengaduan']; ?></td>
            <td>
                <span style="padding: 3px 8px; border-radius: 4px; font-weight: bold; background: #f39c12; color: white;">
                    <?php echo $d['status']; ?>
                </span>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>