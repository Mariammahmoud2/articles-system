<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../db.php';

 $username = $_SESSION['username'];
$user_query = "SELECT * FROM users WHERE username = '$username'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);
$user_id = $user['id'];

if (!isset($_GET['id'])) {
    header("Location: profile.php");
    exit();
}

$article_id = intval($_GET['id']);

 $article_query = "SELECT * FROM articles WHERE id = $article_id AND user_id = $user_id";
$article_result = mysqli_query($conn, $article_query);

if (mysqli_num_rows($article_result) === 0) {
    header("Location: profile.php");
    exit();
}

$article = mysqli_fetch_assoc($article_result);

 $new_status = ($article['status'] === 'active') ? 'archived' : 'active';

$update_query = "UPDATE articles SET status = '$new_status' WHERE id = $article_id AND user_id = $user_id";

if (mysqli_query($conn, $update_query)) {
    header("Location: profile.php");
    exit();
} else {
    die("Error: " . mysqli_error($conn));
}

mysqli_close($conn);
?>