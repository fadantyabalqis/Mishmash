<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['post'])) {
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    $image_name = null;
    $video_name = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . '_img_' . rand(100, 999) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image_name);
    }

    if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION);
        $video_name = time() . '_vid_' . rand(100, 999) . '.' . $ext;
        move_uploaded_file($_FILES['video']['tmp_name'], 'uploads/' . $video_name);
    }

    if (!empty($content) || $image_name != null || $video_name != null) {
        $query = "INSERT INTO posts (user_id, content, category, image, video) VALUES (
            '$user_id', 
            '$content', 
            'Umum', " . 
            ($image_name ? "'$image_name'" : "NULL") . ", " . 
            ($video_name ? "'$video_name'" : "NULL") . ")";
        
        mysqli_query($conn, $query);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postingan Baru - Mishmash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .create-page-header {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            position: relative;
        }
        .create-page-header a { color: var(--text-color); font-size: 18px; text-decoration: none; }
        .create-page-header h4 {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            margin: 0;
            color: var(--text-color);
            font-size: 16px;
        }
        .create-page-body { padding: 16px; }
        .create-page-body textarea {
            width: 100%;
            height: 180px;
            background: transparent;
            color: var(--text-color);
            border: none;
            outline: none;
            font-size: 16px;
            resize: none;
        }
        .media-preview-box { margin-top: 10px; display: none; position: relative; }
        .media-preview-box img, .media-preview-box video {
            width: 100%;
            max-height: 250px;
            border-radius: 12px;
            object-fit: cover;
        }
        .remove-preview {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(0,0,0,0.7);
            color: #fff;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            cursor: pointer;
        }
        /* Toolbar Bawah Sebaris dengan Tombol Posting */
        .bottom-action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            border-top: 1px solid var(--border-color);
            margin-top: 15px;
        }
        .media-icons {
            display: flex;
            gap: 20px;
        }
        .attach-btn {
            color: var(--primary-color);
            font-size: 22px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="app-container" style="padding-top: 0;">
    <form method="POST" enctype="multipart/form-data">
        <!-- Header Atas Bersih -->
        <div class="create-page-header">
            <a href="index.php"><i class="fa-solid fa-xmark"></i></a>
            <h4>Postingan Baru</h4>
        </div>

        <div class="create-page-body">
            <textarea name="content" placeholder="Apa yang sedang terjadi? Tulis #hashtag kamu di sini..." autofocus></textarea>

            <div id="image-preview-container" class="media-preview-box">
                <button type="button" class="remove-preview" onclick="removeMedia('image')"><i class="fa-solid fa-xmark"></i></button>
                <img id="image-preview" src="#">
            </div>

            <div id="video-preview-container" class="media-preview-box">
                <button type="button" class="remove-preview" onclick="removeMedia('video')"><i class="fa-solid fa-xmark"></i></button>
                <video id="video-preview" controls></video>
            </div>
        </div>

        <!-- Toolbar Bawah: Ikon Media di Kiri & Tombol Posting di Kanan -->
        <div class="bottom-action-bar">
            <div class="media-icons">
                <label for="img-input" class="attach-btn" title="Unggah Foto">
                    <i class="fa-regular fa-image"></i>
                </label>
                <input type="file" name="image" id="img-input" accept="image/*" style="display:none;" onchange="previewMedia(this, 'image')">

                <label for="vid-input" class="attach-btn" title="Unggah Video">
                    <i class="fa-solid fa-film"></i>
                </label>
                <input type="file" name="video" id="vid-input" accept="video/mp4,video/mkv,video/webm" style="display:none;" onchange="previewMedia(this, 'video')">
            </div>

            <button type="submit" name="post" class="btn-post">Posting</button>
        </div>
    </form>
</div>

<script>
    function previewMedia(input, type) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (type === 'image') {
                    document.getElementById('image-preview').src = e.target.result;
                    document.getElementById('image-preview-container').style.display = 'block';
                } else if (type === 'video') {
                    document.getElementById('video-preview').src = e.target.result;
                    document.getElementById('video-preview-container').style.display = 'block';
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeMedia(type) {
        if (type === 'image') {
            document.getElementById('img-input').value = '';
            document.getElementById('image-preview-container').style.display = 'none';
        } else if (type === 'video') {
            document.getElementById('vid-input').value = '';
            document.getElementById('video-preview-container').style.display = 'none';
        }
    }

    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
</script>

</body>
</html>