<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../db.php';

if (!isset($_GET['comment_id']) || !isset($_GET['article_id'])) {
    header("Location: ../home.php");
    exit();
}

$comment_id = intval($_GET['comment_id']);
$article_id = intval($_GET['article_id']);

$username = $_SESSION['username'];
$user_query = "SELECT id FROM users WHERE username = '$username'";
$user_result = mysqli_query($conn, $user_query);
$user_id = mysqli_fetch_assoc($user_result)['id'];

$delete_query = "DELETE FROM comments WHERE id = $comment_id AND user_id = $user_id";
mysqli_query($conn, $delete_query);

header("Location: view.php?id=" . $article_id);
exit();

mysqli_close($conn);
?>