<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Amankan input dari serangan SQL Injection
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = mysqli_real_escape_string($koneksi, trim($_POST['password']));

    // Validasi input kosong
    if (empty($username) || empty($password)) {
        $_SESSION['error_reg'] = "Username dan password tidak boleh kosong!";
        header("Location: register.php");
        exit;
    }

    // CEK USERNAME: Pastikan username belum dipakai oleh orang lain
    $cek_username = mysqli_query($koneksi, "SELECT id FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_username) > 0) {
        // Jika username sudah terdaftar di database
        $_SESSION['error_reg'] = "Username '$username' sudah terpakai! Silakan cari nama lain.";
        header("Location: register.php");
        exit;
    } else {
        // Jika aman, masukkan data ke table users dengan role otomatis 'karyawan'
        // Catatan: Jika ingin lebih aman, ganti '$password' menjadi password_hash($password, PASSWORD_DEFAULT) jika sistem loginmu mendukung enkripsi.
        $query_daftar = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'karyawan')";
        
        if (mysqli_query($koneksi, $query_daftar)) {
            $_SESSION['success_reg'] = "Akun berhasil dibuat! Silakan masuk.";
            header("Location: register.php");
            exit;
        } else {
            $_SESSION['error_reg'] = "Gagal mendaftarkan akun: " . mysqli_error($koneksi);
            header("Location: register.php");
            exit;
        }
    }
} else {
    // Jika diakses ilegal tanpa form POST, lempar kembali ke halaman pendaftaran
    header("Location: register.php");
    exit;
}
?>