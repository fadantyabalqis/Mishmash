<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_logged = mysqli_fetch_assoc(mysqli_query($conn, "SELECT avatar FROM users WHERE id='$user_id'"));
$receiver_id = isset($_GET['to']) ? $_GET['to'] : null;

if (isset($_POST['send_msg']) && $receiver_id) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    if (!empty($msg)) {
        mysqli_query($conn, "INSERT INTO messages (sender_id, receiver_id, message) VALUES ('$user_id', '$receiver_id', '$msg')");
        header("Location: chat.php?to=" . $receiver_id);
        exit;
    }
}

$receiver_data = null;
if ($receiver_id) {
    $r_query = mysqli_query($conn, "SELECT username FROM users WHERE id='$receiver_id'");
    $receiver_data = mysqli_fetch_assoc($r_query);
}

$contacts = mysqli_query($conn, "SELECT id, username FROM users WHERE id != '$user_id'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan - Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .contact-item { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border-bottom: 1px solid var(--border-color); text-decoration: none; color: var(--text-color); }
        .contact-item .username { font-weight: bold; }
        .chat-box { display: flex; flex-direction: column; gap: 10px; padding: 16px; margin-bottom: 70px; }
        .bubble { max-width: 75%; padding: 10px 14px; border-radius: 16px; font-size: 14px; line-height: 1.4; }
        .bubble.me { align-self: flex-end; background: var(--primary-color); color: #fff; border-bottom-right-radius: 2px; }
        .bubble.them { align-self: flex-start; background: var(--bg-color); color: var(--text-color); border-bottom-left-radius: 2px; }
        .chat-form { position: fixed; bottom: 0; left: 50%; transform: translateX(-50%); width: 100%; max-width: 480px; background: var(--card-bg); padding: 10px 16px; border-top: 1px solid var(--border-color); display: flex; gap: 10px; z-index: 1000; }
        .chat-form input { flex: 1; padding: 10px 14px; border: 1px solid var(--border-color); background: var(--input-bg); color: var(--text-color); border-radius: 20px; outline: none; }
        .chat-form button { background: var(--primary-color); color: #fff; border: none; padding: 10px 16px; border-radius: 20px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

<div class="app-container" style="padding-top: 60px;">

    <!-- Top Navbar Fixed -->
    <div class="top-navbar">
        <a href="profile.php" class="user-avatar-btn">
            <?php if (!empty($user_logged['avatar'])): ?>
                <img src="uploads/<?= $user_logged['avatar']; ?>" alt="Profil">
            <?php else: ?>
                <i class="fa-regular fa-user"></i>
            <?php endif; ?>
        </a>

        <img src="logo-light.png" id="app-logo" alt="Mishmash Logo" class="logo">

        <div class="nav-right-group">
            <button id="theme-toggle" class="theme-toggle-btn">
                <i class="fa-regular fa-moon" id="theme-icon"></i>
            </button>
            <a href="search_user.php" style="color:var(--text-color); font-size:18px;"><i class="fa-solid fa-user-plus"></i></a>
        </div>
    </div>

    <?php if ($receiver_id && $receiver_data): ?>
        <div style="display:flex; align-items:center; gap:10px; padding:12px 16px; border-bottom:1px solid var(--border-color);">
            <a href="chat.php" style="color:var(--text-color);"><i class="fa-solid fa-arrow-left"></i></a>
            <h4 style="color:var(--text-color);">@<?= htmlspecialchars($receiver_data['username']); ?></h4>
        </div>

        <?php 
        $msgs_query = mysqli_query($conn, "SELECT * FROM messages 
            WHERE (sender_id='$user_id' AND receiver_id='$receiver_id') 
               OR (sender_id='$receiver_id' AND receiver_id='$user_id') 
            ORDER BY created_at ASC");
        ?>

        <div class="chat-box">
            <?php if (mysqli_num_rows($msgs_query) > 0): ?>
                <?php while ($m = mysqli_fetch_assoc($msgs_query)): ?>
                    <div class="bubble <?= $m['sender_id'] == $user_id ? 'me' : 'them'; ?>">
                        <?= htmlspecialchars($m['message']); ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; color:var(--text-muted); font-size:13px; margin-top:30px;">Belum ada pesan. Sapa pengguna ini!</p>
            <?php endif; ?>
        </div>

        <form class="chat-form" method="POST">
            <input type="text" name="message" placeholder="Tulis pesan..." required autocomplete="off">
            <button type="submit" name="send_msg"><i class="fa-solid fa-paper-plane"></i></button>
        </form>

    <?php else: ?>
        <div class="contact-list">
            <?php while ($c = mysqli_fetch_assoc($contacts)): ?>
                <a href="chat.php?to=<?= $c['id']; ?>" class="contact-item">
                    <span class="username">@<?= htmlspecialchars($c['username']); ?></span>
                    <i class="fa-solid fa-chevron-right" style="color:var(--text-muted); font-size:12px;"></i>
                </a>
            <?php endwhile; ?>
        </div>

        <div class="bottom-toolbar">
            <a href="index.php"><i class="fa-solid fa-house"></i></a>
            <a href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a>
            <a href="notifications.php"><i class="fa-regular fa-bell"></i></a>
            <a href="chat.php" class="active"><i class="fa-regular fa-envelope"></i></a>
        </div>
    <?php endif; ?>

</div>

<script>
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    const appLogo = document.getElementById('app-logo');

    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        themeIcon.classList.replace('fa-moon', 'fa-sun');
        appLogo.src = 'logo-dark.png';
    }

    themeToggleBtn.addEventListener('click', () => {
        let theme = document.documentElement.getAttribute('data-theme');
        if (theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'light');
            localStorage.setItem('theme', 'light');
            themeIcon.classList.replace('fa-sun', 'fa-moon');
            appLogo.src = 'logo-light.png';
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            themeIcon.classList.replace('fa-moon', 'fa-sun');
            appLogo.src = 'logo-dark.png';
        }
    });
</script>

</body>
</html>