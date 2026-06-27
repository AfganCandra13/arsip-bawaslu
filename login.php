<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Mencari user di database sesuai input
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Menyimpan data login ke dalam Session browser
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];

        // Mengarahkan halaman sesuai Role aktor
        if ($row['role'] == 'admin') {
            header("Location: dashboard-admin.php");
        } else {
            header("Location: dashboard-user.php");
        }
        exit;
    } else {
        echo "<script>alert('Username atau Password salah!'); window.location.href='index.php';</script>";
    }
}
?>