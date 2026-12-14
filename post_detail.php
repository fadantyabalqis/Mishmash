<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$post_id = $_GET['id'];

// Tambah Komentar Baru
if (isset($_POST['send_comment'])) {
    $comment_text = mysqli_real_escape_string($conn, $_POST['comment']);
    if (!empty($comment_text)) {
        mysqli_query($conn, "INSERT INTO comments (post_id, user_id, comment) VALUES ('$post_id', '$user_id', '$comment_text')");
        header("Location: post_detail.php?id=" . $post_id);
        exit;
    }
}

// Ambil Postingan Utama
$post_query = mysqli_query($conn, "SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = '$post_id'");
$post = mysqli_fetch_assoc($post_query);

if (!$post) {
    echo "Postingan tidak ditemukan.";
    exit;
}

// Ambil Daftar Komentar
$comments_query = mysqli_query($conn, "SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE comments.post_id = '$post_id' ORDER BY comments.created_at ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postingan @<?= htmlspecialchars($post['username']); ?> - Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: sans-serif; }
        body { background-color: #f4f4f5; display: flex; justify-content: center; }
        .app-container { width: 100%; max-width: 480px; background: #fff; min-height: 100vh; padding: 20px 16px 70px 16px; position: relative; }
        .header { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .header a { color: #111; font-size: 18px; text-decoration: none; }
        
        .main-post { border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .main-post .username { font-weight: bold; margin-bottom: 6px; font-size: 16px; }
        .main-post .content { font-size: 16px; margin-bottom: 10px; color: #222; }
        .main-post img { max-width: 100%; border-radius: 8px; margin-top: 8px; }

        .comment-form { display: flex; gap: 10px; margin-bottom: 20px; }
        .comment-form input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 20px; font-size: 14px; }
        .comment-form button { background: #8cc63f; color: #fff; border: none; padding: 10px 16px; border-radius: 20px; font-weight: bold; cursor: pointer; }

        .comment-item { border-bottom: 1px solid #f0f0f0; padding: 10px 0; }
        .comment-item .c-username { font-weight: bold; font-size: 13px; color: #111; }
        .comment-item .c-text { font-size: 14px; color: #444; margin-top: 2px; }
    </style>
</head>
<body>

<div class="app-container">
    <div class="header">
        <a href="index.php"><i class="fa-solid fa-arrow-left"></i></a>
        <h3>Postingan</h3>
    </div>

    <!-- Post Utama -->
    <div class="main-post">
        <div class="username">@<?= htmlspecialchars($post['username']); ?></div>
        <div class="content"><?= htmlspecialchars($post['content']); ?></div>
        <?php if (!empty($post['image'])): ?>
            <img src="uploads/<?= $post['image']; ?>" alt="Gambar Post">
        <?php endif; ?>
    </div>

    <!-- Form Komen -->
    <form class="comment-form" method="POST">
        <input type="text" name="comment" placeholder="Tulis balasan kamu..." required>
        <button type="submit" name="send_comment">Kirim</button>
    </form>

    <!-- Daftar Komentar -->
    <h4>Balasan</h4>
    <div class="comments-list">
        <?php if (mysqli_num_rows($comments_query) > 0): ?>
            <?php while ($c = mysqli_fetch_assoc($comments_query)): ?>
                <div class="comment-item">
                    <div class="c-username">@<?= htmlspecialchars($c['username']); ?></div>
                    <div class="c-text"><?= htmlspecialchars($c['comment']); ?></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:#aaa; font-size:13px; margin-top:15px; text-align:center;">Belum ada balasan. Jadilah yang pertama!</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>