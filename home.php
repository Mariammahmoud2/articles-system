<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: auth/login.php");
    exit();
}

require_once 'db.php';

$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($conn, $categories_query);

$selected_category = isset($_GET['category']) ? intval($_GET['category']) : 0;

 $articles_per_page = 6;
$current_page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($current_page < 1) { $current_page = 1; }
$offset = ($current_page - 1) * $articles_per_page;

 $category_condition = $selected_category > 0 ? "AND articles.category_id = $selected_category" : "";

 $count_query = "SELECT COUNT(*) AS total 
                 FROM articles 
                 WHERE articles.status = 'active' $category_condition";
$count_result = mysqli_query($conn, $count_query);
$total_articles = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_articles / $articles_per_page);

 $articles_query = "SELECT articles.*, categories.name AS category_name, users.username AS author_name 
                   FROM articles 
                   JOIN categories ON articles.category_id = categories.id 
                   JOIN users ON articles.user_id = users.id
                   WHERE articles.status = 'active' $category_condition
                   ORDER BY articles.id DESC
                   LIMIT $articles_per_page OFFSET $offset";
$articles_result = mysqli_query($conn, $articles_query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدونتي - الرئيسية</title>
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
            <a href="home.php" class="text-2xl font-black text-neutral no-underline">مدونتي</a>
        </div>

         <div class="w-1/3 hidden md:flex justify-center">
            <div class="flex gap-8 text-sm font-medium text-gray-500">
                <a href="#" class="hover:text-black">بحث</a>
                <a href="#" class="hover:text-black">تصنيفات</a>
                <a href="home.php" class="text-black font-semibold">الرئيسية</a>
            </div>
        </div>

          <div class="w-1/3 flex justify-end gap-4">
     <a href="articles/profile.php" class="text-sm font-medium text-gray-600 bg-gray-100 px-3 py-1.5 rounded-lg hidden sm:inline-block hover:bg-gray-200 transition-colors no-underline">
        👋 <?php echo htmlspecialchars($_SESSION['username']); ?>
    </a>
    <a href="auth/logout.php" class="btn btn-sm btn-error btn-outline rounded-xl">تسجيل الخروج</a>
</div> 
    </div>

     <main class="max-w-5xl w-full mx-auto px-6 py-10 space-y-8 flex-1">

         <div class="flex flex-wrap gap-3 items-center">
             <a href="home.php" 
               class="px-5 py-2 text-sm font-medium rounded-full transition-colors duration-200 
               <?php echo $selected_category == 0 ? 'bg-black text-white' : 'bg-gray-50 text-gray-600 border border-gray-200 hover:bg-gray-100'; ?>">
               الكل
            </a>
            
             <?php while($cat = mysqli_fetch_assoc($categories_result)): ?>
                <a href="home.php?category=<?php echo $cat['id']; ?>" 
                   class="px-5 py-2 text-sm font-medium rounded-full transition-colors duration-200 
                   <?php echo $selected_category == $cat['id'] ? 'bg-black text-white' : 'bg-gray-50 text-gray-600 border border-gray-200 hover:bg-gray-100'; ?>">
                   <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endwhile; ?>
        </div>

         <div class="space-y-6">
            <h3 class="text-xl font-bold text-gray-900">أحدث المقالات</h3>
            
             <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php if(mysqli_num_rows($articles_result) > 0): ?>
                    <?php while($article = mysqli_fetch_assoc($articles_result)): ?>
                         <a href="articles/view.php?id=<?php echo $article['id']; ?>"
                            class="bg-white rounded-2xl border border-gray-200 p-6 flex flex-col justify-between min-h-[160px] hover:shadow-sm transition-shadow no-underline text-inherit">
                            <div>
                                <span class="text-sm font-medium text-blue-600 block mb-2">
                                    <?php echo htmlspecialchars($article['category_name']); ?>
                                </span>
                                <h4 class="text-lg font-bold text-gray-900 leading-snug">
                                    <?php echo htmlspecialchars($article['title']); ?>
                                </h4>
                            </div>
                            <div class="text-xs text-gray-400 mt-4">
                                <span><?php echo htmlspecialchars($article['author_name']); ?></span>
                                <span class="mx-1">•</span>
                                
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-1 md:col-span-3 text-center py-12 bg-white rounded-2xl border border-gray-200">
                        <p class="text-gray-400 text-sm">لا توجد مقالات في هذا القسم حالياً.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="flex justify-center items-center gap-2 pt-4">
            <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                <a href="home.php?page=<?php echo $page; ?><?php echo $selected_category > 0 ? '&category=' . $selected_category : ''; ?>"
                   class="w-10 h-10 flex items-center justify-center text-sm font-medium rounded-full transition-colors no-underline
                   <?php echo $page == $current_page ? 'bg-black text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-100'; ?>">
                    <?php echo $page; ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

    </main>

     <footer class="bg-white border-t border-gray-100 mt-10">
        <div class="max-w-5xl w-full mx-auto px-6 py-10 flex flex-wrap justify-between gap-8">
            <div>
                <a href="home.php" class="text-xl font-black text-neutral no-underline">مدونتي</a>
                <p class="text-sm text-gray-400 mt-2 max-w-[220px]">منصة مقالات مفتوحة لأي حد يحب يشارك أفكاره وتجاربه.</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-700 mb-3">روابط</p>
                <div class="flex flex-col gap-2 text-sm text-gray-500">
                    <a href="home.php" class="hover:text-black">الرئيسية</a>
                    <a href="#" class="hover:text-black">تصنيفات</a>
                </div>
            </div>
            <div>
    <p class="text-sm font-semibold text-gray-700 mb-3">حسابي</p>
    <div class="flex flex-col gap-2 text-sm text-gray-500">
         <a href="articles/profile.php" class="hover:text-black font-bold text-neutral transition-colors">
            <?php echo htmlspecialchars($_SESSION['username']); ?>
        </a>
        <a href="auth/logout.php" class="hover:text-black">تسجيل الخروج</a>
    </div>
</div>
</div>
        </div>
        <div class="border-t border-gray-100 py-4 text-center text-xs text-gray-400">
            جميع الحقوق محفوظة &copy; <?php echo date('Y'); ?> مدونتي
        </div>
    </footer>

</body>
</html>
<?php mysqli_close($conn); ?>