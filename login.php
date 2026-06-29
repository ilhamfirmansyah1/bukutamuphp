<?php
session_start();

// Jika admin sudah login sebelumnya, langsung lempar ke halaman admin dashboard
if (isset($_SESSION['login'])) {
    header("Location: admin.php");
    exit;
}

$error = false;

// Proses verifikasi saat tombol masuk diklik
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Credential Akun Admin Default
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['login'] = true; // Set session penanda login berhasil
        header("Location: admin.php");
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Sign In - Administrator System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Gaya khusus layout login agar berada tepat di tengah layar */
        .login-page-body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #0f172a; /* Latar gelap serasi dengan sidebar admin */
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card-container {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .login-logo-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-logo-header h2 {
            margin: 0;
            font-size: 20px;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .login-logo-header p {
            margin: 5px 0 0 0;
            font-size: 13px;
            color: #64748b;
        }

        .alert-danger-gov {
            background-color: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
            padding: 12px;
            font-size: 13px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .input-group-gov {
            margin-bottom: 20px;
        }

        .input-group-gov label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .input-gov-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            background-color: #f8fafc;
            transition: 0.2s;
        }

        .input-gov-control:focus {
            outline: none;
            border-color: #0284c7;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        .btn-gov-login {
            width: 100%;
            background-color: #0284c7;
            color: white;
            border: none;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 10px;
        }

        .btn-gov-login:hover {
            background-color: #0369a1;
        }
    </style>
</head>
<body class="login-page-body">

    <div class="login-card-container">
        <!-- Header Judul Box -->
        <div class="login-logo-header">
            <div style="font-size: 32px; margin-bottom: 5px;">🔒</div>
            <h2>Admin Console</h2>
            <p>Sistem Manajemen Buku Tamu & Kunjungan</p>
        </div>

        <!-- Notifikasi jika salah password -->
        <?php if ($error) : ?>
            <div class="alert-danger-gov">
                ⚠️ Otentikasi Gagal! Username atau password salah.
            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form action="" method="POST">
            <div class="input-group-gov">
                <label>Nama Pengguna (Username)</label>
                <input type="text" name="username" class="input-gov-control" required placeholder="Masukkan username admin" autofocus autocomplete="off">
            </div>

            <div class="input-group-gov" style="margin-bottom: 25px;">
                <label>Kata Sandi (Password)</label>
                <input type="password" name="password" class="input-gov-control" required placeholder="Masukkan kata sandi">
            </div>

            <button type="submit" name="login" class="btn-gov-login">Masuk ke Dashboard</button>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="index.php" style="font-size: 13px; color: #64748b; text-decoration: none; font-weight: 500;">← Kembali ke Beranda</a>
            </div>
        </form>
    </div>

</body>
</html>