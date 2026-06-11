<?php
$host     = "localhost";
$username = "tiuinmtr_simdesa";
$password = "simdesa12345#";
$database = "tiuinmtr_sim_desa";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
