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
$my_articles_query = "SELECT articles.*, categories.name AS category_name
                       FROM articles
                       JOIN categories ON articles.category_id = categories.id
                       WHERE articles.user_id = $user_id
                       ORDER BY articles.id DESC";
$my_articles_result = mysqli_query($conn, $my_articles_query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدونتي - حسابي</title>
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
            <a href="profile.php" class="text-sm font-medium text-black bg-gray-100 px-3 py-1.5 rounded-lg hidden sm:inline-block no-underline">
                👋 <?php echo htmlspecialchars($username); ?>
            </a>
            <a href="../auth/logout.php" class="btn btn-sm btn-error btn-outline rounded-xl">تسجيل الخروج</a>
        </div>
    </div>

     <main class="max-w-2xl w-full mx-auto px-6 py-10 flex-1 space-y-6">

        <h3 class="text-2xl font-bold text-gray-900">حسابي</h3>

         <div class="bg-white rounded-2xl border border-gray-200 p-8 space-y-4">

            <div class="flex items-center gap-4 pb-4 border-b border-gray-100">
                <div class="avatar placeholder">
                    <div class="bg-neutral text-neutral-content rounded-full w-16">
                        <span class="text-2xl">
                            <?php echo strtoupper(substr($username, 0, 1)); ?>
                        </span>
                    </div>
                </div>
                <div>
                    <p class="text-lg font-bold text-gray-900">
                        <?php echo htmlspecialchars($username); ?>
                    </p>
                    <p class="text-sm text-gray-400">
                        <?php echo htmlspecialchars($user['email']); ?>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">اسم المستخدم</p>
                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($username); ?></p>
                </div>
                <div>
                    <p class="text-gray-400">البريد الإلكتروني</p>
                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
            </div>

        </div>

         <a href="create.php" class="btn btn-primary w-full rounded-xl no-underline">
            + إضافة مقالة جديدة
        </a>

        <!-- 📋 جدول مقالاتي -->
        <div class="space-y-4">
            <h3 class="text-xl font-bold text-gray-900">مقالاتي</h3>

            <div class="bg-white rounded-2xl border border-gray-200 overflow-x-auto">
                <table class="table w-full">
                    <thead>
                        <tr class="text-gray-500 text-sm">
                            <th>العنوان</th>
                            <th>التصنيف</th>
                            <th>الحالة</th>
                            <th class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($my_articles_result) > 0): ?>
                            <?php while ($article = mysqli_fetch_assoc($my_articles_result)): ?>
                                <tr class="hover">
                                    <td class="font-medium text-gray-800">
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </td>
                                    <td class="text-gray-500">
                                        <?php echo htmlspecialchars($article['category_name']); ?>
                                    </td>
                                    <td>
                                        <?php if ($article['status'] === 'archived'): ?>
                                            <span class="badge badge-ghost">مؤرشفة</span>
                                        <?php else: ?>
                                            <span class="badge badge-success badge-outline">نشطة</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="flex justify-center gap-2">
                                            <!-- تعديل -->
                                            <a href="edit.php?id=<?php echo $article['id']; ?>"
                                               class="btn btn-xs btn-outline rounded-lg no-underline">
                                                تعديل
                                            </a>

                                            <!-- أرشفة / تفعيل -->
                                            <a href="toggle_status.php?id=<?php echo $article['id']; ?>"
                                               class="btn btn-xs btn-outline btn-warning rounded-lg no-underline">
                                                <?php echo $article['status'] === 'archived' ? 'تفعيل' : 'أرشفة'; ?>
                                            </a>

                                            <!-- حذف -->
                                            <a href="delete.php?id=<?php echo $article['id']; ?>"
                                               class="btn btn-xs btn-outline btn-error rounded-lg no-underline"
                                               onclick="return confirm('متأكد إنك عايز تحذف المقالة دي؟');">
                                                حذف
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-gray-400 py-8">
                                    لسه معملتش أي مقالة.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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