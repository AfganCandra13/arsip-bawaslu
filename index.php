<?php
session_start();

// ANTI BACK-LOGOUT: Jika session masih aktif, tendang langsung ke dashboard masing-masing
if (isset($_SESSION['username']) && isset($_SESSION['role']) && $_SESSION['role'] === 'karyawan') {
    header("Location: dashboard-user.php");
    exit;
} else if (isset($_SESSION['username']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: dashboard-admin.php");
    exit;
}

include 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        if ($user['role'] === 'karyawan') {
            header("Location: dashboard-user.php");
            exit;
        } else {
            header("Location: dashboard-admin.php");
            exit;
        }
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Arsip BAWASLU</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: sans-serif; margin: 0;">

    <div style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; box-sizing: border-box;">
        <h2 style="text-align: center; color: #003366; margin-bottom: 10px;">E-Arsip BAWASLU</h2>
        <p style="text-align: center; color: #64748b; font-size: 14px; margin-bottom: 30px;">Silakan masuk ke akun Anda</p>

        <?php if (!empty($error)): ?>
            <div style="background: #fee2e2; color: #ef4444; padding: 10px; border-radius: 4px; font-size: 14px; margin-bottom: 20px; text-align: center; font-weight: 600;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #334155; font-size: 14px; font-weight: 600;">Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; color: #334155; font-size: 14px; font-weight: 600;">Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; background: #003366; color: white; border: none; padding: 12px; border-radius: 4px; font-size: 16px; font-weight: 600; cursor: pointer;">Masuk</button>
        </form>

        <p style="text-align: center; font-size: 14px; color: #64748b; margin-top: 25px; margin-bottom: 0;">
            Karyawan Baru? <a href="register.php" style="color: #22c55e; text-decoration: none; font-weight: 600;">Daftar Akun di Sini</a>
        </p>
    </div>

    <script>
        (function () {
            window.onpageshow = function (event) {
                // event.persisted bernilai true jika halaman dimuat dari memori cache browser (tombol back)
                if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                    window.location.reload();
                }
            };
        })();
    </script>

</body>
</html>