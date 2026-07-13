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

 $users_query = "SELECT users.*, COUNT(articles.id) AS articles_count
                 FROM users
                 LEFT JOIN articles ON articles.user_id = users.id
                 GROUP BY users.id
                 ORDER BY users.id DESC";
$users_result = mysqli_query($conn, $users_query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارةالمستخدمين - لوحة التحكم</title>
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
                <a href="users.php" class="px-4 py-2.5 rounded-xl bg-black text-white no-underline">
                    👥  المستخدمين
                </a>
                <a href="manage_articles.php" class="px-4 py-2.5 rounded-xl text-gray-600 hover:bg-gray-100 no-underline">
                    📝 المقالات
                </a>
            </nav>
        </div>
        <a href="../auth/logout.php" class="px-4 py-2.5 rounded-xl text-red-500 hover:bg-red-50 no-underline text-sm font-medium">
            🚪 تسجيل الخروج
        </a>
    </aside>

     <main class="flex-1 p-8 space-y-6">

        <h1 class="text-2xl font-bold text-gray-900">إدارة المستخدمين  </h1>

        <div class="bg-white rounded-2xl border border-gray-200 overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr class="text-gray-500 text-sm">
                        <th>الاسم</th>
                        <th>الإيميل</th>
                        <th>الدور</th>
                        <th>عدد المقالات</th>
                        <th class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = mysqli_fetch_assoc($users_result)): ?>
                        <tr class="hover">
                            <td class="font-medium text-gray-800"><?php echo htmlspecialchars($u['username']); ?></td>
                            <td class="text-gray-500"><?php echo htmlspecialchars($u['email']); ?></td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge badge-neutral">أدمن</span>
                                <?php else: ?>
                                    <span class="badge badge-ghost">يوزر</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-gray-500"><?php echo $u['articles_count']; ?></td>
                            <td class="text-center">
                                <?php if ($u['username'] !== $_SESSION['username']): ?>
                                    <a href="delete_user.php?id=<?php echo $u['id']; ?>"
                                       class="btn btn-xs btn-outline btn-error rounded-lg no-underline"
                                       onclick="return confirm('متأكد إنك عايز تحذف اليوزر ده؟ هيتمسح كل مقالاته وتعليقاته كمان.');">
                                        حذف
                                    </a>
                                <?php else: ?>
                                    <span class="text-xs text-gray-300">(انت)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
<?php mysqli_close($conn); ?>