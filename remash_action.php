<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];

    // Semak samada postingan telah di-remash
    $check = mysqli_query($conn, "SELECT * FROM remashes WHERE user_id='$user_id' AND post_id='$post_id'");
    
    if (mysqli_num_rows($check) == 0) {
        // Tambah ke remash
        mysqli_query($conn, "INSERT INTO remashes (user_id, post_id) VALUES ('$user_id', '$post_id')");
    } else {
        // Batal remash
        mysqli_query($conn, "DELETE FROM remashes WHERE user_id='$user_id' AND post_id='$post_id'");
    }
}

// Kembali ke halaman sebelumnya
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
header("Location: " . $redirect);
exit;
?>