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

$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($conn, $categories_query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدونتي - تعديل مقالة</title>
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
                👋 <?php echo htmlspecialchars($username); ?>
            </a>
            <a href="../auth/logout.php" class="btn btn-sm btn-error btn-outline rounded-xl">تسجيل الخروج</a>
        </div>
    </div>

     <main class="max-w-2xl w-full mx-auto px-6 py-10 flex-1">

        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-900">تعديل المقالة</h3>
            <a href="profile.php" class="text-sm text-gray-400 hover:text-black no-underline">
                &larr; رجوع لحسابي
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-8">

             <?php if (!empty($article['image'])): ?>
                <div class="mb-6">
                    <p class="text-sm text-gray-400 mb-2">الصورة الحالية</p>
                    <img src="../uploads/<?php echo htmlspecialchars($article['image']); ?>"
                         alt="صورة المقالة"
                         class="rounded-xl w-full max-h-56 object-cover border border-gray-200" />
                </div>
            <?php endif; ?>

            <form action="edit_process.php" method="POST" enctype="multipart/form-data" class="space-y-5">

                 <input type="hidden" name="article_id" value="<?php echo $article['id']; ?>" />

                 <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">عنوان المقالة</span>
                    </label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']); ?>"
                           class="input input-bordered w-full" required />
                </div>

                 <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">التصنيف</span>
                    </label>
                    <select name="category_id" class="select select-bordered w-full" required>
                        <?php while ($cat = mysqli_fetch_assoc($categories_result)): ?>
                            <option value="<?php echo $cat['id']; ?>"
                                <?php echo ($cat['id'] == $article['category_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                 <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">تغيير الصورة (اختياري)</span>
                    </label>
                    <input type="file" name="image" accept="image/*" class="file-input file-input-bordered w-full" />
                    <label class="label">
                        <span class="label-text-alt text-gray-400">سيبها فاضية لو مش عايز تغيّر الصورة الحالية</span>
                    </label>
                </div>

                 <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">محتوى المقالة</span>
                    </label>
                    <textarea name="content" rows="8" class="textarea textarea-bordered w-full" required><?php echo htmlspecialchars($article['content']); ?></textarea>
                </div>

                <div class="form-control pt-4">
                    <button type="submit" name="Update" class="btn btn-primary w-full rounded-xl">حفظ التعديلات</button>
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