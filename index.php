<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'untuk_anda';

$user_logged = mysqli_fetch_assoc(mysqli_query($conn, "SELECT avatar FROM users WHERE id='$user_id'"));

function convertHashtags($string) {
    $expression = "/#([\w]+)/u";
    return preg_replace($expression, '<a href="search.php?q=%23$1" style="color:#8cc63f; font-weight:bold; text-decoration:none;">#$1</a>', $string);
}

if ($tab == 'mengikuti') {
    $query = "SELECT posts.*, users.username, users.avatar FROM posts 
              JOIN users ON posts.user_id = users.id 
              JOIN follows ON follows.following_id = posts.user_id 
              WHERE follows.follower_id = '$user_id' 
              ORDER BY posts.created_at DESC";
} else {
    $query = "SELECT posts.*, users.username, users.avatar FROM posts 
              JOIN users ON posts.user_id = users.id 
              ORDER BY posts.created_at DESC";
}

$posts = mysqli_query($conn, $query);
$unread_notif = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM follows WHERE following_id = '$user_id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .post-card { display: flex; gap: 12px; padding: 14px 16px; border-bottom: 1px solid var(--border-color); }
        .post-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
        .post-avatar-default { width: 40px; height: 40px; border-radius: 50%; background: var(--border-color); display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 18px; flex-shrink: 0; }
        .post-main { flex: 1; min-width: 0; }
        .clickable-media { cursor: pointer; transition: opacity 0.2s; }
        .clickable-media:hover { opacity: 0.95; }
    </style>
</head>
<body>

<div class="app-container">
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

    <!-- Sub Navbar 2 Tab Simpel -->
    <div class="sub-navbar">
        <a href="index.php?tab=untuk_anda" class="<?= $tab == 'untuk_anda' ? 'active' : ''; ?>">Untuk Anda</a>
        <a href="index.php?tab=mengikuti" class="<?= $tab == 'mengikuti' ? 'active' : ''; ?>">Mengikuti</a>
    </div>

    <div class="feed" style="padding: 0;">
        <?php if (mysqli_num_rows($posts) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($posts)): 
                $post_id_item = $row['id'];
                
                $is_liked = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM likes WHERE user_id='$user_id' AND post_id='$post_id_item'")) > 0;
                $total_likes = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM likes WHERE post_id='$post_id_item'"));
                
                $is_bookmarked = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM bookmarks WHERE user_id='$user_id' AND post_id='$post_id_item'")) > 0;
                $is_remashed = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM remashes WHERE user_id='$user_id' AND post_id='$post_id_item'")) > 0;
                $total_remashes = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM remashes WHERE post_id='$post_id_item'"));
            ?>
                <div class="post-card">
                    <?php if (!empty($row['avatar'])): ?>
                        <img src="uploads/<?= $row['avatar']; ?>" class="post-avatar" alt="Avatar">
                    <?php else: ?>
                        <div class="post-avatar-default"><i class="fa-solid fa-user"></i></div>
                    <?php endif; ?>

                    <div class="post-main">
                        <div class="username" style="font-weight:700; color:var(--text-color); font-size:14px;">
                            @<?= htmlspecialchars($row['username']); ?>
                        </div>
                        
                        <div class="content" style="color:var(--text-color); margin: 6px 0; font-size:14px; line-height:1.4;">
                            <?= convertHashtags(htmlspecialchars($row['content'])); ?>
                        </div>
                        
                        <?php if (!empty($row['image'])): ?>
                            <img src="uploads/<?= $row['image']; ?>" class="clickable-media" style="width:100%; border-radius:12px; margin-top:8px;" alt="Gambar" onclick="openLightbox('image', 'uploads/<?= $row['image']; ?>')">
                        <?php endif; ?>

                       <!-- Video Autoplay dengan Tombol Suara (Controls) -->
                       <?php if (!empty($row['video'])): ?>
    <video class="feed-video" controls muted loop playsinline onclick="openLightbox('video', 'uploads/<?= $row['video']; ?>')">
        <source src="uploads/<?= $row['video']; ?>" type="video/mp4">
    </video>
<?php endif; ?>
                        
                        <div style="margin-top: 10px; display: flex; justify-content: space-between; font-size: 13px; color: var(--text-muted); max-width: 300px;">
                            <a href="post_detail.php?id=<?= $row['id']; ?>" style="text-decoration: none; color: var(--text-muted);">
                                <i class="fa-regular fa-comment"></i>
                            </a>

                            <a href="like_action.php?post_id=<?= $row['id']; ?>" style="text-decoration: none; color: <?= $is_liked ? '#ef4444' : 'var(--text-muted)'; ?>;">
                                <i class="<?= $is_liked ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i> <?= $total_likes > 0 ? $total_likes : ''; ?>
                            </a>

                            <a href="remash_action.php?post_id=<?= $row['id']; ?>" style="text-decoration: none; color: <?= $is_remashed ? '#8cc63f' : 'var(--text-muted)'; ?>;">
                                <i class="fa-solid fa-retweet"></i> <?= $total_remashes > 0 ? $total_remashes : ''; ?>
                            </a>

                            <a href="bookmark_action.php?post_id=<?= $row['id']; ?>" style="text-decoration: none; color: <?= $is_bookmarked ? '#8cc63f' : 'var(--text-muted)'; ?>;">
                                <i class="<?= $is_bookmarked ? 'fa-solid' : 'fa-regular'; ?> fa-bookmark"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:var(--text-muted); margin-top:50px; font-size:14px;">Belum ada postingan di tab ini.</p>
        <?php endif; ?>
    </div>

    <a href="create_post.php" class="fab-post">
        <i class="fa-solid fa-plus"></i>
    </a>

    <div class="bottom-toolbar">
        <a href="index.php" class="active"><i class="fa-solid fa-house"></i></a>
        <a href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a>
        <a href="notifications.php" class="icon-wrapper">
            <i class="fa-regular fa-bell"></i>
            <?php if ($unread_notif > 0): ?>
                <span style="position:absolute; top:-5px; right:-8px; background:#ef4444; color:#fff; font-size:10px; padding:2px 5px; border-radius:10px; font-weight:bold;"><?= $unread_notif; ?></span>
            <?php endif; ?>
        </a>
        <a href="chat.php"><i class="fa-regular fa-envelope"></i></a>
    </div>
</div>

<div class="lightbox-overlay" id="lightbox-modal">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <div id="lightbox-content"></div>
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

    function openLightbox(type, src) {
        const modal = document.getElementById('lightbox-modal');
        const content = document.getElementById('lightbox-content');
        if (type === 'image') {
            content.innerHTML = `<img src="${src}">`;
        } else if (type === 'video') {
            content.innerHTML = `<video src="${src}" controls autoplay style="max-width:90%; max-height:85vh; border-radius:8px;"></video>`;
        }
        modal.classList.add('active');
    }

    function closeLightbox() {
        const modal = document.getElementById('lightbox-modal');
        document.getElementById('lightbox-content').innerHTML = '';
        modal.classList.remove('active');
    }

    const videos = document.querySelectorAll('.feed-video');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.play().catch(()=>{});
            } else {
                entry.target.pause();
            }
        });
    }, { threshold: 0.6 });

    videos.forEach(video => observer.observe(video));
</script>

</body>
<!-- Modal Pop-up Balasan/Komentar -->
<div class="modal-reply" id="reply-modal">
    <div class="modal-reply-content">
        <div class="modal-header">
            <h4 style="margin:0; font-size:16px;">Balas Postingan</h4>
            <button id="close-reply-btn" class="close-btn"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Postingan Yang Dibalas -->
        <div class="target-post-preview">
            <strong id="modal-target-username">@user</strong>
            <p id="modal-target-content" style="margin-top:4px; font-size:14px; color:var(--text-color);"></p>
        </div>

        <!-- Form Kirim Balasan -->
        <form method="POST" action="kirim_balasan.php">
            <input type="hidden" name="post_id" id="modal-post-id">
            <textarea name="comment" placeholder="Tulis balasan kamu..." rows="3" required></textarea>
            <button type="submit" name="submit_comment" class="btn-post" style="width:100%; margin-top:8px;">Kirim</button>
        </form>

        <!-- Daftar Balasan Yang Sudah Ada -->
        <div class="existing-comments" id="modal-comments-list">
            <!-- Isi komentar akan dimuat otomatis lewat JavaScript -->
        </div>
    </div>
</div>
</html>