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
    header("Location: users.php");
    exit();
}

$user_id = intval($_GET['id']);

 $check_query = "SELECT username FROM users WHERE id = $user_id";
$check_result = mysqli_query($conn, $check_query);
$target_user = mysqli_fetch_assoc($check_result);

 if ($target_user && $target_user['username'] !== $_SESSION['username']) {
    $delete_query = "DELETE FROM users WHERE id = $user_id";
    mysqli_query($conn, $delete_query);
}

header("Location: users.php");
exit();

mysqli_close($conn);
?>