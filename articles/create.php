<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../db.php';

$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($conn, $categories_query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدونتي - إنشاء مقالة</title>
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

    <main class="max-w-2xl w-full mx-auto px-6 py-10 flex-1">

        <h3 class="text-2xl font-bold text-gray-900 mb-6">إنشاء مقالة جديدة</h3>

        <div class="bg-white rounded-2xl border border-gray-200 p-8">
            <form action="create_process.php" method="POST" enctype="multipart/form-data" class="space-y-5">

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">عنوان المقالة</span>
                    </label>
                    <input type="text" name="title" placeholder="اكتب عنوان المقالة هنا" class="input input-bordered w-full" required />
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">التصنيف</span>
                    </label>
                    <select name="category_id" class="select select-bordered w-full" required>
                        <option value="" disabled selected>اختر تصنيف المقالة</option>
                        <?php while ($cat = mysqli_fetch_assoc($categories_result)): ?>
                            <option value="<?php echo $cat['id']; ?>">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">صورة المقالة</span>
                    </label>
                    <input type="file" name="image" accept="image/*" class="file-input file-input-bordered w-full" />
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">محتوى المقالة</span>
                    </label>
                    <textarea name="content" rows="8" placeholder="اكتب تفاصيل المقالة هنا..." class="textarea textarea-bordered w-full" required></textarea>
                </div>

                <div class="form-control pt-4">
                    <button type="submit" name="Create" class="btn btn-primary w-full rounded-xl">نشر المقالة</button>
                </div>

            </form>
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