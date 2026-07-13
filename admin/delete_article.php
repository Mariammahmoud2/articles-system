<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../home.php");
    exit();
}

require_once '../db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_articles.php");
    exit();
}

$article_id = intval($_GET['id']);

 $article_query = "SELECT image FROM articles WHERE id = $article_id";
$article_result = mysqli_query($conn, $article_query);
$article = mysqli_fetch_assoc($article_result);

$delete_query = "DELETE FROM articles WHERE id = $article_id";

if (mysqli_query($conn, $delete_query)) {
    $upload_dir = '../uploads/';
    if ($article && !empty($article['image']) && file_exists($upload_dir . $article['image'])) {
        unlink($upload_dir . $article['image']);
    }
}

header("Location: manage_articles.php");
exit();

mysqli_close($conn);
?>