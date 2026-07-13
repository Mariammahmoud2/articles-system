<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../db.php';

if (isset($_POST['Update'])) {

     $username = $_SESSION['username'];
    $user_query = "SELECT * FROM users WHERE username = '$username'";
    $user_result = mysqli_query($conn, $user_query);
    $user = mysqli_fetch_assoc($user_result);
    $user_id = $user['id'];

     $article_id  = intval($_POST['article_id']);
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $category_id = intval($_POST['category_id']);
    $content     = mysqli_real_escape_string($conn, $_POST['content']);

    if (empty($title) || empty($category_id) || empty($content)) {
        die("من فضلك املأ كل الحقول المطلوبة.");
    }

     $check_query = "SELECT * FROM articles WHERE id = $article_id AND user_id = $user_id";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) === 0) {
        die("مش مسموحلك تعدل على المقالة دي.");
    }

    $current_article = mysqli_fetch_assoc($check_result);

     $image_name = $current_article['image'];  

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        $upload_dir = '../uploads/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $original_name = $_FILES['image']['name'];
        $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        if (in_array($extension, $allowed_extensions)) {
            $new_image_name = uniqid('article_', true) . '.' . $extension;
            $target_path = $upload_dir . $new_image_name;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                 if (!empty($current_article['image']) && file_exists($upload_dir . $current_article['image'])) {
                    unlink($upload_dir . $current_article['image']);
                }
                $image_name = $new_image_name;
            } else {
                die("حصلت مشكلة في رفع الصورة.");
            }
        } else {
            die("امتداد الصورة غير مسموح. الامتدادات المسموحة: jpg, jpeg, png, gif, webp");
        }
    }

     $sql = "UPDATE articles
            SET title = '$title', category_id = $category_id, content = '$content', image = '$image_name'
            WHERE id = $article_id AND user_id = $user_id";

    if (mysqli_query($conn, $sql)) {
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