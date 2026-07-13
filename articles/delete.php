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
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدونتي - حذف مقالة</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#fcfcfc] flex flex-col text-base-content">

    <!-- 🌐 شريط التنقل العلوي -->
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
                👋 <?php echo htmlspecialchars($username); ?>
            </a>
            <a href="../auth/logout.php" class="btn btn-sm btn-error btn-outline rounded-xl">تسجيل الخروج</a>
        </div>
    </div>

     <main class="flex-1 flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white rounded-2xl border border-gray-200 p-8 text-center space-y-4">

            <div class="text-5xl">🗑️</div>

            <h3 class="text-xl font-bold text-gray-900">
                هل أنت متأكد من حذف هذه المقالة؟
            </h3>

            <p class="text-gray-500 text-sm">
                مقالة "<span class="font-semibold text-gray-800"><?php echo htmlspecialchars($article['title']); ?></span>"
                هتتمسح نهائيًا ومش هينفع ترجعها تاني.
            </p>

            <div class="flex gap-3 pt-4">
                <a href="profile.php" class="btn btn-outline flex-1 rounded-xl no-underline">
                    إلغاء
                </a>

                <form action="delete_process.php" method="POST" class="flex-1">
                    <input type="hidden" name="article_id" value="<?php echo $article['id']; ?>" />
                    <button type="submit" name="Delete" class="btn btn-error w-full rounded-xl">
                        نعم، احذف
                    </button>
                </form>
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