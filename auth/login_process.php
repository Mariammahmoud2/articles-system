<?php
require_once '../db.php';

if (isset($_POST['Login'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

             if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../home.php");
            }
            exit();
        } else {
            echo "<script>alert('Invalid Email or Password!'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid Email or Password!'); window.location.href='login.php';</script>";
    }
}

mysqli_close($conn);
?>