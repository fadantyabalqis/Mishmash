<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_logged = mysqli_fetch_assoc(mysqli_query($conn, "SELECT avatar FROM users WHERE id='$user_id'"));

$followers_query = mysqli_query($conn, "SELECT users.username FROM follows 
    JOIN users ON follows.follower_id = users.id 
    WHERE follows.following_id = '$user_id'");

$comments_query = mysqli_query($conn, "SELECT users.username, posts.id as post_id 
    FROM comments 
    JOIN posts ON comments.post_id = posts.id 
    JOIN users ON comments.user_id = users.id 
    WHERE posts.user_id = '$user_id' AND comments.user_id != '$user_id'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .notif-item { padding: 12px 16px; border-bottom: 1px solid var(--border-color); font-size: 14px; display: flex; align-items: center; gap: 12px; color: var(--text-color); }
        .notif-item i { color: var(--primary-color); font-size: 18px; }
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

    <div class="notif-list">
        <?php while ($f = mysqli_fetch_assoc($followers_query)): ?>
            <div class="notif-item">
                <i class="fa-solid fa-user-plus"></i>
                <div><strong>@<?= htmlspecialchars($f['username']); ?></strong> mulai mengikuti Anda.</div>
            </div>
        <?php endwhile; ?>

        <?php while ($c = mysqli_fetch_assoc($comments_query)): ?>
            <div class="notif-item">
                <i class="fa-regular fa-comment"></i>
                <div>
                    <strong>@<?= htmlspecialchars($c['username']); ?></strong> membalas postingan Anda.
                    <a href="post_detail.php?id=<?= $c['post_id']; ?>" style="color:var(--primary-color); text-decoration:none;">Lihat</a>
                </div>
            </div>
        <?php endwhile; ?>

        <?php if (mysqli_num_rows($followers_query) == 0 && mysqli_num_rows($comments_query) == 0): ?>
            <p style="text-align:center; color:var(--text-muted); margin-top:50px; font-size:14px;">Belum ada notifikasi baru.</p>
        <?php endif; ?>
    </div>

    <div class="bottom-toolbar">
        <a href="index.php"><i class="fa-solid fa-house"></i></a>
        <a href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a>
        <a href="notifications.php" class="active"><i class="fa-regular fa-bell"></i></a>
        <a href="chat.php"><i class="fa-regular fa-envelope"></i></a>
    </div>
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