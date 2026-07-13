<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../db.php';

if (isset($_POST['Delete'])) {

     $username = $_SESSION['username'];
    $user_query = "SELECT * FROM users WHERE username = '$username'";
    $user_result = mysqli_query($conn, $user_query);
    $user = mysqli_fetch_assoc($user_result);
    $user_id = $user['id'];

    $article_id = intval($_POST['article_id']);

     $check_query = "SELECT * FROM articles WHERE id = $article_id AND user_id = $user_id";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) === 0) {
        die("مش مسموحلك تحذف المقالة دي.");
    }

    $article = mysqli_fetch_assoc($check_result);

     $delete_query = "DELETE FROM articles WHERE id = $article_id AND user_id = $user_id";

    if (mysqli_query($conn, $delete_query)) {

         $upload_dir = '../uploads/';
        if (!empty($article['image']) && file_exists($upload_dir . $article['image'])) {
            unlink($upload_dir . $article['image']);
        }

        header("Location: profile.php");
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }

} else {
    header("Location: profile.php");
    exit();
}

mysqli_close($conn);
?>