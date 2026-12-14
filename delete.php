<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $user_id = $_SESSION['user_id'];
    $post_id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM posts WHERE id='$post_id' AND user_id='$user_id'");
}
header("Location: index.php");
?>