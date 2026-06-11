<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Update query untuk mengambil data role dan nik
    $data = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($data);

    if ($cek > 0) {
        $user = mysqli_fetch_array($data);
        
        // Menyimpan data penting ke session
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['nik']      = $user['nik']; // Penting untuk filter data warga nantinya

        // Alur pembagian halaman berdasarkan Level/Role
        if ($user['role'] == 'admin') {
            header("Location: dashboard.php");
            exit();
        } else if ($user['role'] == 'warga') {
            header("Location: dashboard_warga.php");
            exit();
        }
    } else {
        echo "<script>alert('Login Gagal, Username atau Password Salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Informasi Desa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
    <h2>Login Sistem Desa</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>