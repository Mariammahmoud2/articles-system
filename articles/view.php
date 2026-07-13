<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../db.php';

if (!isset($_GET['id'])) {
    header("Location: ../home.php");
    exit();
}

$article_id = intval($_GET['id']);

$article_query = "SELECT articles.*, categories.name AS category_name, users.username AS author_name
                   FROM articles
                   JOIN categories ON articles.category_id = categories.id
                   JOIN users ON articles.user_id = users.id
                   WHERE articles.id = $article_id";
$article_result = mysqli_query($conn, $article_query);

if (mysqli_num_rows($article_result) === 0) {
    header("Location: ../home.php");
    exit();
}

$article = mysqli_fetch_assoc($article_result);

 if (isset($_POST['AddComment'])) {
    $username = $_SESSION['username'];
    $user_query = "SELECT * FROM users WHERE username = '$username'";
    $user_result = mysqli_query($conn, $user_query);
    $current_user = mysqli_fetch_assoc($user_result);
    $current_user_id = $current_user['id'];

    $comment_text = mysqli_real_escape_string($conn, trim($_POST['comment_text']));

    if (!empty($comment_text)) {
        $insert_comment = "INSERT INTO comments (article_id, user_id, comment_text)
                            VALUES ($article_id, $current_user_id, '$comment_text')";
        mysqli_query($conn, $insert_comment);
    }

     header("Location: view.php?id=" . $article_id);
    exit();
}

 $comments_query = "SELECT comments.*, users.username
                    FROM comments
                    JOIN users ON comments.user_id = users.id
                    WHERE comments.article_id = $article_id
                    ORDER BY comments.created_at DESC";
$comments_result = mysqli_query($conn, $comments_query);

 $current_username = $_SESSION['username'];
$current_user_query = "SELECT id FROM users WHERE username = '$current_username'";
$current_user_result = mysqli_query($conn, $current_user_query);
$logged_in_user_id = mysqli_fetch_assoc($current_user_result)['id'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['title']); ?> - مدونتي</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#fcfcfc] flex flex-col text-base-content">

     <div class="navbar bg-white border-b border-gray-100 px-8 py-3 flex justify-between items-center w-full">

        <div class="w-1/3 flex justify-start">
            <a href="../home.php" class="text-2xl font-black text-neutral no-underline">مدونتي</a>
        </div>

        <div class="w-1/3 hidden md:flex justify-center">
            <div class="flex gap-8 text-sm font-medium text-gray-500">
                <a href="../home.php" class="hover:text-black">الرئيسية</a>
                <a href="#" class="hover:text-black">تصنيفات</a>
            </div>
        </div>

        <div class="w-1/3 flex justify-end gap-4">
            <a href="profile.php" class="text-sm font-medium text-gray-600 bg-gray-100 px-3 py-1.5 rounded-lg hidden sm:inline-block hover:bg-gray-200 transition-colors no-underline">
                👋 <?php echo htmlspecialchars($_SESSION['username']); ?>
            </a>
            <a href="../auth/logout.php" class="btn btn-sm btn-error btn-outline rounded-xl">تسجيل الخروج</a>
        </div>
    </div>

     <main class="max-w-3xl w-full mx-auto px-6 py-10 flex-1">

        <a href="../home.php" class="text-sm text-gray-400 hover:text-black no-underline">&larr; الرئيسية</a>

        <article class="bg-white rounded-2xl border border-gray-200 p-8 mt-4">

            <span class="text-sm font-medium text-blue-600 block mb-2">
                <?php echo htmlspecialchars($article['category_name']); ?>
            </span>

            <h1 class="text-3xl font-extrabold text-gray-900 leading-snug mb-4">
                <?php echo htmlspecialchars($article['title']); ?>
            </h1>

            <div class="flex items-center gap-2 text-xs text-gray-400 mb-6 pb-6 border-b border-gray-100">
                <span><?php echo htmlspecialchars($article['author_name']); ?></span>
                <span>•</span>
                <span><?php echo date('Y-m-d', strtotime($article['created_at'])); ?></span>
            </div>

            <?php if (!empty($article['image'])): ?>
                <img src="../uploads/<?php echo htmlspecialchars($article['image']); ?>"
                     alt="<?php echo htmlspecialchars($article['title']); ?>"
                     class="rounded-xl w-full max-h-96 object-cover mb-6" />
            <?php endif; ?>

            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                <?php echo htmlspecialchars($article['content']); ?>
            </div>

        </article>

         <div class="bg-white rounded-2xl border border-gray-200 p-8 mt-6 space-y-6">

            <h3 class="text-lg font-bold text-gray-900">
                التعليقات (<?php echo mysqli_num_rows($comments_result); ?>)
            </h3>

             <form action="view.php?id=<?php echo $article_id; ?>" method="POST" class="space-y-3">
                <textarea name="comment_text" rows="3" placeholder="اكتب تعليقك هنا..."
                          class="textarea textarea-bordered w-full" required></textarea>
                <button type="submit" name="AddComment" class="btn btn-primary btn-sm rounded-xl">
                    إرسال التعليق
                </button>
            </form>

             <div class="space-y-4 pt-4 border-t border-gray-100">
                <?php if (mysqli_num_rows($comments_result) > 0): ?>
                    <?php while ($comment = mysqli_fetch_assoc($comments_result)): ?>
                        <div class="flex justify-between items-start gap-4 pb-4 border-b border-gray-50">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-sm font-bold text-gray-900">
                                        <?php echo htmlspecialchars($comment['username']); ?>
                                    </span>
                                    <span class="text-xs text-gray-400">
                                        <?php echo date('Y-m-d', strtotime($comment['created_at'])); ?>
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600">
                                    <?php echo htmlspecialchars($comment['comment_text']); ?>
                                </p>
                            </div>

                            <?php if ($comment['user_id'] == $logged_in_user_id): ?>
                                <a href="delete_comment.php?comment_id=<?php echo $comment['id']; ?>&article_id=<?php echo $article_id; ?>"
                                   class="text-xs text-red-500 hover:underline flex-shrink-0"
                                   onclick="return confirm('متأكد إنك عايز تحذف تعليقك؟');">
                                    حذف
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-sm text-gray-400 text-center py-4">
                        لسه مفيش تعليقات، كن أول من يعلق!
                    </p>
                <?php endif; ?>
            </div>

        </div>

    </main>

    <footer class="bg-white border-t border-gray-100 mt-10">
        <div class="border-t border-gray-100 py-4 text-center text-xs text-gray-400">
            جميع الحقوق محفوظة &copy; <?php echo date('Y'); ?> مدونتي
        </div>
    </footer>

</body>
</html>
<?php mysqli_close($conn); ?>