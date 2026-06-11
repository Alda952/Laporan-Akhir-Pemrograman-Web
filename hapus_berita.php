<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM berita WHERE id_berita='$id'");

header("Location: berita.php");
?>