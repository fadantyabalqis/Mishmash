<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Proses Update Profil (Foto & Bio saja)
if (isset($_POST['update_profile'])) {
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $avatar_name = time() . '_avatar.' . $ext;
        move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/' . $avatar_name);
        
        mysqli_query($conn, "UPDATE users SET avatar='$avatar_name', bio='$bio' WHERE id='$user_id'");
    } else {
        mysqli_query($conn, "UPDATE users SET bio='$bio' WHERE id='$user_id'");
    }

    header("Location: profile.php");
    exit;
}

$user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));

$total_posts = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM posts WHERE user_id='$user_id'"));
$total_followers = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM follows WHERE following_id='$user_id'"));
$total_following = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM follows WHERE follower_id='$user_id'"));

$my_posts = mysqli_query($conn, "SELECT * FROM posts WHERE user_id='$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-info {
            text-align: center;
            padding: 24px 16px 16px;
        }
        .avatar-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
            border: 2px solid var(--primary-color);
        }
        .avatar-default-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 32px;
            margin: 0 auto 10px;
        }

        .stats-box {
            display: flex;
            justify-content: space-around;
            padding: 14px 0;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            margin: 16px 0;
            text-align: center;
        }
        .stat-item .num { font-weight: bold; font-size: 16px; color: var(--text-color); }
        .stat-item .label { font-size: 12px; color: var(--text-muted); }

        .btn-edit-profile {
            background: transparent;
            color: var(--text-color);
            border: 1px solid var(--border-color);
            padding: 6px 18px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            margin-top: 10px;
        }

        /* Modal Popup Edit Profil */
        .modal-edit {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
            z-index: 2000;
            padding: 16px;
        }
        .modal-edit.active { display: flex; }
        .modal-edit-content {
            background: var(--card-bg);
            color: var(--text-color);
            width: 100%;
            max-width: 400px;
            border-radius: 16px;
            padding: 20px;
            position: relative;
        }
        .modal-edit-content input[type="file"], 
        .modal-edit-content textarea {
            width: 100%;
            margin-top: 8px;
            margin-bottom: 14px;
            padding: 10px;
            background: var(--input-bg);
            color: var(--text-color);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            outline: none;
            resize: none;
        }

        /* Video Vertikal HP Utuh (Tidak Terpotong) & Lebih Kecil */
        .profile-video {
            width: 100% !important;
            max-height: 380px !important; /* Dibatasi tingginya */
            object-fit: contain !important; /* Mencegah video ter-crop/terpotong */
            background-color: #000000; /* Latar belakang hitam manis */
            border-radius: 12px;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="app-container">

    <!-- Top Navbar Fixed Presisi -->
    <div class="top-navbar">
        <a href="index.php" style="color:var(--text-color); font-size:18px;"><i class="fa-solid fa-arrow-left"></i></a>

        <img src="logo-light.png" id="app-logo" alt="Mishmash Logo" class="logo">

        <div class="nav-right-group">
            <button id="theme-toggle" class="theme-toggle-btn">
                <i class="fa-regular fa-moon" id="theme-icon"></i>
            </button>
            <a href="logout.php" style="color:#ef4444; font-size:18px;" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
        </div>
    </div>

    <!-- Info Profil Ringkas -->
    <div class="profile-info">
        <?php if (!empty($user_data['avatar'])): ?>
            <img src="uploads/<?= $user_data['avatar']; ?>" class="avatar-large" alt="Avatar">
        <?php else: ?>
            <div class="avatar-default-large"><i class="fa-solid fa-user"></i></div>
        <?php endif; ?>

        <h3 style="color:var(--text-color);">@<?= htmlspecialchars($user_data['username']); ?></h3>
        <p style="color:var(--text-muted); font-size:14px; margin-top:4px;"><?= htmlspecialchars($user_data['bio'] ?: 'Belum ada bio.'); ?></p>

        <button class="btn-edit-profile" id="open-edit-btn">Edit Profil</button>
    </div>

    <!-- Statistik -->
    <div class="stats-box">
        <div class="stat-item">
            <div class="num"><?= $total_posts; ?></div>
            <div class="label">Post</div>
        </div>
        <div class="stat-item">
            <div class="num"><?= $total_followers; ?></div>
            <div class="label">Pengikut</div>
        </div>
        <div class="stat-item">
            <div class="num"><?= $total_following; ?></div>
            <div class="label">Mengikuti</div>
        </div>
    </div>

    <!-- Feed Postingan Saya -->
    <div class="feed" style="padding: 0 16px;">
        <h4 style="color:var(--text-color); margin-bottom: 12px; font-size: 15px;">Postingan Anda</h4>
        <?php if (mysqli_num_rows($my_posts) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($my_posts)): ?>
                <div class="post" style="border-bottom: 1px solid var(--border-color); padding: 12px 0;">
                    <div style="font-size:14px; color:var(--text-color);"><?= htmlspecialchars($row['content']); ?></div>
                    
                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/<?= $row['image']; ?>" style="width:100%; border-radius:10px; margin-top:8px;">
                    <?php endif; ?>

                    <?php if (!empty($row['video'])): ?>
                        <video class="profile-video" controls muted loop playsinline>
                            <source src="uploads/<?= $row['video']; ?>" type="video/mp4">
                        </video>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:var(--text-muted); margin-top:30px; font-size:13px;">Anda belum membuat postingan.</p>
        <?php endif; ?>
    </div>

    <!-- Bottom Toolbar -->
    <div class="bottom-toolbar">
        <a href="index.php"><i class="fa-solid fa-house"></i></a>
        <a href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a>
        <a href="notifications.php"><i class="fa-regular fa-bell"></i></a>
        <a href="chat.php"><i class="fa-regular fa-envelope"></i></a>
    </div>
</div>

<!-- Modal Pop-up Form Edit Profil -->
<div class="modal-edit" id="edit-modal">
    <div class="modal-edit-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h4 style="margin:0;">Edit Profil</h4>
            <button id="close-edit-btn" style="background:none; border:none; font-size:18px; color:var(--text-muted); cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <label style="font-size:12px; color:var(--text-muted);">Foto Profil Baru:</label>
            <input type="file" name="avatar" accept="image/*">

            <label style="font-size:12px; color:var(--text-muted);">Bio:</label>
            <textarea name="bio" rows="3"><?= htmlspecialchars($user_data['bio']); ?></textarea>

            <button type="submit" name="update_profile" class="btn-post" style="width:100%; margin-top:10px;">Simpan</button>
        </form>
    </div>
</div>

<script>
    const editModal = document.getElementById('edit-modal');
    document.getElementById('open-edit-btn').addEventListener('click', () => editModal.classList.add('active'));
    document.getElementById('close-edit-btn').addEventListener('click', () => editModal.classList.remove('active'));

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