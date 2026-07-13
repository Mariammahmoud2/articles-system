<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../db.php';

 if (isset($_POST['Create'])) {

     $username = $_SESSION['username'];
    $user_query = "SELECT * FROM users WHERE username = '$username'";
    $user_result = mysqli_query($conn, $user_query);
    $user = mysqli_fetch_assoc($user_result);
    $user_id = $user['id'];

     $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $category_id = intval($_POST['category_id']);
    $content     = mysqli_real_escape_string($conn, $_POST['content']);

     if (empty($title) || empty($category_id) || empty($content)) {
        die("من فضلك املأ كل الحقول المطلوبة.");
    }

     $image_name = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        $upload_dir = '../uploads/';

         if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $original_name = $_FILES['image']['name'];
        $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        if (in_array($extension, $allowed_extensions)) {
             $image_name = uniqid('article_', true) . '.' . $extension;
            $target_path = $upload_dir . $image_name;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                die("حصلت مشكلة في رفع الصورة.");
            }
        } else {
            die("امتداد الصورة غير مسموح. الامتدادات المسموحة: jpg, jpeg, png, gif, webp");
        }
    }

     if ($image_name) {
        $sql = "INSERT INTO articles (user_id, category_id, title, content, image, status)
                VALUES ($user_id, $category_id, '$title', '$content', '$image_name', 'active')";
    } else {
        $sql = "INSERT INTO articles (user_id, category_id, title, content, status)
                VALUES ($user_id, $category_id, '$title', '$content', 'active')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: profile.php");
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }

} else {
    header("Location: create.php");
    exit();
}

mysqli_close($conn);
?>