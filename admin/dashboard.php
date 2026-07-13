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

 $total_users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$total_articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM articles"))['total'];
$total_comments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM comments"))['total'];

 $category_stats_query = "SELECT categories.name, COUNT(articles.id) AS articles_count
                          FROM categories
                          LEFT JOIN articles ON articles.category_id = categories.id
                          GROUP BY categories.id, categories.name";
$category_stats_result = mysqli_query($conn, $category_stats_query);

$category_labels = [];
$category_counts = [];
while ($row = mysqli_fetch_assoc($category_stats_result)) {
    $category_labels[] = $row['name'];
    $category_counts[] = $row['articles_count'];
}

 $monthly_labels = [];
$monthly_counts = [];

for ($i = 5; $i >= 0; $i--) {
    $month_start = date('Y-m-01', strtotime("-$i months"));
    $month_label = date('Y-m', strtotime("-$i months"));

    $month_query = "SELECT COUNT(*) AS total FROM articles
                     WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month_label'";
    $month_result = mysqli_query($conn, $month_query);
    $month_total = mysqli_fetch_assoc($month_result)['total'];

    $monthly_labels[] = $month_label;
    $monthly_counts[] = $month_total;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - مدونتي</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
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
                <a href="dashboard.php" class="px-4 py-2.5 rounded-xl bg-black text-white no-underline">
                    📊 الرئيسية
                </a>
                <a href="users.php" class="px-4 py-2.5 rounded-xl text-gray-600 hover:bg-gray-100 no-underline">
                    👥المستخدمين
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

     <main class="flex-1 p-8 space-y-8">

        <h1 class="text-2xl font-bold text-gray-900">أهلاً، <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h1>

         <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <p class="text-sm text-gray-400 mb-2">  إجمالي المستخدمين  </p>
                <p class="text-3xl font-bold text-gray-900"><?php echo $total_users; ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <p class="text-sm text-gray-400 mb-2">إجمالي المقالات</p>
                <p class="text-3xl font-bold text-gray-900"><?php echo $total_articles; ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <p class="text-sm text-gray-400 mb-2">إجمالي التعليقات</p>
                <p class="text-3xl font-bold text-gray-900"><?php echo $total_comments; ?></p>
            </div>
        </div>

         <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-sm font-bold text-gray-700 mb-4">عدد المقالات حسب التصنيف</h3>
                <canvas id="categoryChart"></canvas>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-sm font-bold text-gray-700 mb-4">المقالات الجديدة آخر 6 شهور</h3>
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

    </main>

    <script>
         new Chart(document.getElementById('categoryChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($category_labels, JSON_UNESCAPED_UNICODE); ?>,
                datasets: [{
                    label: 'عدد المقالات',
                    data: <?php echo json_encode($category_counts); ?>,
                    backgroundColor: '#000000'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

         new Chart(document.getElementById('monthlyChart'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode($monthly_labels); ?>,
                datasets: [{
                    label: 'عدد المقالات',
                    data: <?php echo json_encode($monthly_counts); ?>,
                    borderColor: '#000000',
                    backgroundColor: 'rgba(0,0,0,0.05)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    </script>

</body>
</html>
<?php mysqli_close($conn); ?>