<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$data = mysqli_query($conn, "SELECT * FROM berita");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Berita</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Data Berita</h1>

    <a href="tambah_berita.php">Tambah Berita</a>
    <a href="dashboard.php">Kembali</a>

    <br><br>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php while($d=mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?php echo $d['id_berita']; ?></td>
            <td><?php echo $d['judul']; ?></td>
            <td><?php echo $d['isi']; ?></td>
            <td><?php echo $d['tanggal']; ?></td>
            <td>
                <a href="edit_berita.php?id=<?php echo $d['id_berita']; ?>">Edit</a>
                <a href="hapus_berita.php?id=<?php echo $d['id_berita']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>