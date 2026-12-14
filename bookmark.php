<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil semua postingan yang di-bookmark oleh pengguna ini
$query = "SELECT posts.*, users.username FROM bookmarks 
          JOIN posts ON bookmarks.post_id = posts.id 
          JOIN users ON posts.user_id = users.id 
          WHERE bookmarks.user_id = '$user_id' 
          ORDER BY bookmarks.created_at DESC";

$bookmarks = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postingan Tersimpan - Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app-container">
    <div class="top-navbar">
        <a href="profile.php" class="nav-icon"><i class="fa-solid fa-arrow-left"></i></a>
        <h3>Tersimpan</h3>
        <span style="width: 18px;"></span>
    </div>

    <div class="feed">
        <?php if (mysqli_num_rows($bookmarks) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($bookmarks)): ?>
                <div class="post">
                    <div class="username">
                        @<?= htmlspecialchars($row['username']); ?>
                        <span class="category-tag"><?= htmlspecialchars($row['category']); ?></span>
                    </div>
                    <div class="content"><?= htmlspecialchars($row['content']); ?></div>
                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/<?= $row['image']; ?>" alt="Post Image">
                    <?php endif; ?>
                    
                    <div style="margin-top: 10px; display: flex; gap: 15px; font-size: 14px;">
                        <a href="bookmark_action.php?post_id=<?= $row['id']; ?>" style="color: #8cc63f; text-decoration: none;">
                            <i class="fa-solid fa-bookmark"></i> Hapus dari Simpanan
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:#a1a1aa; margin-top:50px; font-size:14px;">Belum ada postingan yang kamu simpan.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>