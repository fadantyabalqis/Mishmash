<?php
session_start();
require 'koneksi.php';

$error = '';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, strtolower(trim($_POST['username'])));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    $check_user  = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");

    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email sudah terdaftar!";
    } elseif (mysqli_num_rows($check_user) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

        if (mysqli_query($conn, $query)) {
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['username'] = $username;
            header("Location: index.php");
            exit;
        } else {
            $error = "Pendaftaran gagal!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Mishmash</title>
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
    <img src="logo-light.png" alt="Mishmash" class="auth-logo">

    <h2>Buat Akun Baru</h2>
    <p>Bergabung bersama Mishmash sekarang!</p>

    <?php if ($error): ?>
        <div style="background:#fee2e2; color:#ef4444; padding:8px 12px; border-radius:8px; font-size:12px; margin-bottom:14px; border:1px solid #fca5a5;">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="username" placeholder="Username" required autofocus>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" name="register" class="btn-auth">Daftar</button>
    </form>

    <div class="auth-footer">
        Sudah punya akun? <a href="login.php">Masuk sekarang</a>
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