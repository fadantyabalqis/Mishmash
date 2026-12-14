<?php
session_start();
require 'koneksi.php';

$error = '';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .auth-card {
            background: var(--card-bg);
            width: 100%;
            max-width: 400px;
            padding: 32px 24px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid var(--border-color);
            text-align: center;
        }
        .auth-logo {
            height: 45px;
            width: auto;
            margin-bottom: 12px;
            object-fit: contain;
        }
        .auth-card h2 {
            font-size: 20px;
            color: var(--text-color);
            margin-bottom: 4px;
        }
        .auth-card p {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 14px;
            text-align: left;
        }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--input-bg);
            color: var(--text-color);
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
        }
        .btn-auth {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            border: none;
            background: var(--primary-color);
            color: #ffffff;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
        }
        .auth-footer {
            margin-top: 20px;
            font-size: 13px;
            color: var(--text-muted);
        }
        .auth-footer a {
            color: var(--primary-color);
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <!-- Menggunakan logo-light.png atau logo-dark.png sesuai file kamu -->
    <img src="logo-light.png" alt="Mishmash" class="auth-logo">

    <h2>Masuk ke Mishmash</h2>
    <p>Selamat datang kembali!</p>

    <?php if ($error): ?>
        <div style="background:#fee2e2; color:#ef4444; padding:8px 12px; border-radius:8px; font-size:12px; margin-bottom:14px; border:1px solid #fca5a5;">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" required autofocus>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" name="login" class="btn-auth">Login</button>
    </form>

    <div class="auth-footer">
        Belum punya akun? <a href="register.php">Daftar sekarang</a>
    </div>
</div>

<script>
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        document.querySelector('.auth-logo').src = 'logo-dark.png';
    }
</script>

</body>
</html>