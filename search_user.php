<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

// Proses Follow / Unfollow
if (isset($_GET['action']) && isset($_GET['target_id'])) {
    $target_id = $_GET['target_id'];
    if ($_GET['action'] == 'follow') {
        mysqli_query($conn, "INSERT INTO follows (follower_id, following_id) VALUES ('$user_id', '$target_id')");
    } elseif ($_GET['action'] == 'unfollow') {
        mysqli_query($conn, "DELETE FROM follows WHERE follower_id='$user_id' AND following_id='$target_id'");
    }
    header("Location: search_user.php?q=" . $search);
    exit;
}

// Carian pengguna
$query = "SELECT id, username FROM users WHERE id != '$user_id'";
if (!empty($search)) {
    $query .= " AND username LIKE '%$search%'";
}
$users = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Pengguna - Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: sans-serif; }
        body { background-color: #f4f4f5; display: flex; justify-content: center; }
        .app-container { width: 100%; max-width: 480px; background: #fff; min-height: 100vh; padding: 20px 16px 70px 16px; }
        .header { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
        .header a { color: #111; font-size: 18px; text-decoration: none; }
        .search-box { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-box input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
        .search-box button { padding: 10px 15px; background: #111; color: #fff; border: none; border-radius: 8px; }
        .user-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #eee; }
        .btn-follow { background: #8cc63f; color: #fff; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 13px; font-weight: bold; }
        .btn-unfollow { background: #e4e4e7; color: #333; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 13px; font-weight: bold; }
    </style>
</head>
<body>

<div class="app-container">
    <div class="header">
        <a href="index.php"><i class="fa-solid fa-arrow-left"></i></a>
        <h3>Cari Pengguna</h3>
    </div>

    <form class="search-box" method="GET">
        <input type="text" name="q" placeholder="Cari username..." value="<?= htmlspecialchars($search); ?>">
        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>

    <div class="user-list">
        <?php while ($row = mysqli_fetch_assoc($users)): 
            $target_id = $row['id'];
            $check_follow = mysqli_query($conn, "SELECT * FROM follows WHERE follower_id='$user_id' AND following_id='$target_id'");
            $is_following = mysqli_num_rows($check_follow) > 0;
        ?>
            <div class="user-item">
                <span>@<?= htmlspecialchars($row['username']); ?></span>
                <?php if ($is_following): ?>
                    <a href="search_user.php?action=unfollow&target_id=<?= $target_id; ?>&q=<?= $search; ?>" class="btn-unfollow">Mengikuti</a>
                <?php else: ?>
                    <a href="search_user.php?action=follow&target_id=<?= $target_id; ?>&q=<?= $search; ?>" class="btn-follow">+ Ikuti</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>