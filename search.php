<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_logged = mysqli_fetch_assoc(mysqli_query($conn, "SELECT avatar FROM users WHERE id='$user_id'"));

$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$posts = null;

if (!empty($search)) {
    $query = "SELECT posts.*, users.username FROM posts 
              JOIN users ON posts.user_id = users.id 
              WHERE posts.content LIKE '%$search%' 
              ORDER BY posts.created_at DESC";
    $posts = mysqli_query($conn, $query);
}

$all_posts = mysqli_query($conn, "SELECT content FROM posts ORDER BY created_at DESC LIMIT 50");
$hashtags = [];

while ($p = mysqli_fetch_assoc($all_posts)) {
    preg_match_all("/#([\w]+)/u", $p['content'], $matches);
    if (!empty($matches[1])) {
        foreach ($matches[1] as $tag) {
            $tag_lower = strtolower($tag);
            $hashtags[$tag_lower] = isset($hashtags[$tag_lower]) ? $hashtags[$tag_lower] + 1 : 1;
        }
    }
}
arsort($hashtags);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari - Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .trend-badge { display: inline-block; background: var(--bg-color); color: var(--text-color); padding: 6px 12px; border-radius: 16px; font-size: 13px; margin: 4px; text-decoration: none; font-weight: 600; }
        .trend-badge span { color: var(--primary-color); }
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

    <div style="padding: 16px;">
        <form class="create-post" method="GET" style="border:none; padding:0; margin-bottom:20px;">
            <div style="display:flex; gap:10px;">
                <input type="text" name="q" placeholder="Cari kata kunci atau #hashtag..." value="<?= htmlspecialchars($search); ?>" style="flex:1; padding:10px; border-radius:20px; border:1px solid var(--border-color); background:var(--input-bg); color:var(--text-color); outline:none;">
                <button type="submit" class="btn-post"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>

        <?php if (empty($search) && !empty($hashtags)): ?>
            <h4 style="margin-bottom:10px; color:var(--text-color);">🔥 Topik Hangat (Hashtags)</h4>
            <div style="margin-bottom: 20px;">
                <?php foreach (array_slice($hashtags, 0, 10) as $tag => $count): ?>
                    <a href="search.php?q=%23<?= urlencode($tag); ?>" class="trend-badge">
                        #<?= htmlspecialchars($tag); ?> <span>(<?= $count; ?>)</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="feed" style="padding:0;">
            <?php if ($posts && mysqli_num_rows($posts) > 0): ?>
                <h4 style="margin-bottom:10px; color:var(--text-color);">Hasil Carian untuk "<?= htmlspecialchars($search); ?>"</h4>
                <?php while ($row = mysqli_fetch_assoc($posts)): ?>
                    <div class="post">
                        <div class="username">@<?= htmlspecialchars($row['username']); ?></div>
                        <div class="content"><?= htmlspecialchars($row['content']); ?></div>
                    </div>
                <?php endwhile; ?>
            <?php elseif (!empty($search)): ?>
                <p style="text-align:center; color:var(--text-muted); margin-top:30px; font-size:14px;">Tidak ada postingan yang ditemukan.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="bottom-toolbar">
        <a href="index.php"><i class="fa-solid fa-house"></i></a>
        <a href="search.php" class="active"><i class="fa-solid fa-magnifying-glass"></i></a>
        <a href="notifications.php"><i class="fa-regular fa-bell"></i></a>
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