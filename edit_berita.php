<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM berita WHERE id_berita='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {

    mysqli_query($conn, "UPDATE berita SET
        judul='$_POST[judul]',
        isi='$_POST[isi]',
        tanggal='$_POST[tanggal]'
        WHERE id_berita='$id'
    ");

    header("Location: berita.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Berita</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1>Edit Data Berita</h1>

    <form method="POST">

        <input type="text" name="judul" value="<?php echo $d['judul']; ?>" required><br><br>

        <input type="text" name="isi" value="<?php echo $d['isi']; ?>" required><br><br>

        <input type="date" name="tanggal" value="<?php echo $d['tanggal']; ?>" required><br><br>

        <button type="submit" name="update">Update</button>
        <a href="berita.php">Kembali</a>

    </form>
</div>

</body>
</html>