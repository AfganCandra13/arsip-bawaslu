<?php
session_start();

// Jika user sudah login, kunci agar tidak bisa masuk ke halaman register
if (isset($_SESSION['username'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard-admin.php");
    } else {
        header("Location: dashboard-user.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun - E-Arsip BAWASLU</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: sans-serif; margin: 0;">

    <div style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; box-sizing: border-box;">
        <h2 style="text-align: center; color: #003366; margin-bottom: 10px;">Daftar Akun Baru</h2>
        <p style="text-align: center; color: #64748b; font-size: 14px; margin-bottom: 30px;">Silakan isi data untuk mendaftarkan akun karyawan</p>

        <?php if (isset($_SESSION['error_reg'])): ?>
            <div style="background: #fee2e2; color: #ef4444; padding: 10px; border-radius: 4px; font-size: 14px; margin-bottom: 20px; text-align: center; font-weight: 600;">
                <?php 
                    echo $_SESSION['error_reg']; 
                    unset($_SESSION['error_reg']); // Hapus pesan setelah ditampilkan
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_reg'])): ?>
            <div style="background: #d1fae5; color: #059669; padding: 10px; border-radius: 4px; font-size: 14px; margin-bottom: 20px; text-align: center; font-weight: 600;">
                <?php 
                    echo $_SESSION['success_reg']; 
                    unset($_SESSION['success_reg']); 
                ?>
            </div>
        <?php endif; ?>

        <form action="register_proses.php" method="POST">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #334155; font-size: 14px; font-weight: 600;">Username Baru</label>
                <input type="text" name="username" placeholder="Buat username unik" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; color: #334155; font-size: 14px; font-weight: 600;">Password</label>
                <input type="password" name="password" placeholder="Buat password minimal 6 karakter" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; background: #22c55e; color: white; border: none; padding: 12px; border-radius: 4px; font-size: 16px; font-weight: 600; cursor: pointer; margin-bottom: 15px;">Daftar Sekarang</button>
            
            <p style="text-align: center; font-size: 14px; color: #64748b; margin: 0;">
                Sudah punya akun? <a href="index.php" style="color: #003366; text-decoration: none; font-weight: 600;">Login di sini</a>
            </p>
        </form>
    </div>

</body>
</html>