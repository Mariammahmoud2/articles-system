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

 $articles_query = "SELECT articles.*, categories.name AS category_name, users.username AS author_name
                    FROM articles
                    JOIN categories ON articles.category_id = categories.id
                    JOIN users ON articles.user_id = users.id
                    ORDER BY articles.id DESC";
$articles_result = mysqli_query($conn, $articles_query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المقالات - لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#fcfcfc] flex text-base-content">

     <aside class="w-64 bg-white border-l border-gray-100 min-h-screen p-6 flex flex-col justify-between">
        <div>
            <a href="dashboard.php" class="text-xl font-black text-neutral no-underline block mb-8">
                لوحة التحكم
            </a>
            <nav class="flex flex-col gap-2 text-sm font-medium">
                <a href="dashboard.php" class="px-4 py-2.5 rounded-xl text-gray-600 hover:bg-gray-100 no-underline">
                    📊 الرئيسية
                </a>
                <a href="users.php" class="px-4 py-2.5 rounded-xl text-gray-600 hover:bg-gray-100 no-underline">
                    👥 المستخدمين
                </a>
                <a href="manage_articles.php" class="px-4 py-2.5 rounded-xl bg-black text-white no-underline">
                    📝 المقالات
                </a>
            </nav>
        </div>
        <a href="../auth/logout.php" class="px-4 py-2.5 rounded-xl text-red-500 hover:bg-red-50 no-underline text-sm font-medium">
            🚪 تسجيل الخروج
        </a>
    </aside>

     <main class="flex-1 p-8 space-y-6">

        <h1 class="text-2xl font-bold text-gray-900">إدارة المقالات</h1>

        <div class="bg-white rounded-2xl border border-gray-200 overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr class="text-gray-500 text-sm">
                        <th>العنوان</th>
                        <th>الكاتب</th>
                        <th>التصنيف</th>
                        <th>الحالة</th>
                        <th class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($articles_result) > 0): ?>
                        <?php while ($article = mysqli_fetch_assoc($articles_result)): ?>
                            <tr class="hover">
                                <td class="font-medium text-gray-800">
                                    <a href="../articles/view.php?id=<?php echo $article['id']; ?>"
                                       class="hover:underline" target="_blank">
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </a>
                                </td>
                                <td class="text-gray-500"><?php echo htmlspecialchars($article['author_name']); ?></td>
                                <td class="text-gray-500"><?php echo htmlspecialchars($article['category_name']); ?></td>
                                <td>
                                    <?php if ($article['status'] === 'archived'): ?>
                                        <span class="badge badge-ghost">مؤرشفة</span>
                                    <?php else: ?>
                                        <span class="badge badge-success badge-outline">نشطة</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="flex justify-center gap-2">
                                        <a href="delete_article.php?id=<?php echo $article['id']; ?>"
                                           class="btn btn-xs btn-outline btn-error rounded-lg no-underline"
                                           onclick="return confirm('متأكد إنك عايز تحذف المقالة دي نهائيًا؟');">
                                            حذف
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-gray-400 py-8">لا توجد مقالات بعد.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
<?php mysqli_close($conn); ?>