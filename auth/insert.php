<?php
require_once '../db.php';

if (isset($_POST['SignUp'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];

     $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        session_start();
        $_SESSION['username'] = $username;
        header("Location: ../home.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>