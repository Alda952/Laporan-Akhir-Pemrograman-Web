<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

if (isset($_POST['simpan'])) {

    mysqli_query($conn, "INSERT INTO berita (judul, isi, tanggal)
    VALUES (
        '$_POST[judul]',
        '$_POST[isi]',
        '$_POST[tanggal]'
    )");

    header("Location: berita.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Berita</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Tambah Data Berita</h1>

    <form method="POST">

        <input type="text" name="judul" placeholder="Judul Berita" required><br><br>

        <input type="text" name="isi" placeholder="Isi Berita" required><br><br>

        <input type="date" name="tanggal" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="berita.php">Kembali</a>

    </form>
</div>

</body>
</html>