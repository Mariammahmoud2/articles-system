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
<body class="min-h-screen bg-[#fcfcfc] flex flex-col">

     <header class="navbar bg-white px-6 py-4 border-b border-gray-100">
         <div class="flex-1">
            <a href="index.php" class="text-xl font-bold tracking-wide text-neutral">مدونتي</a>
        </div>
        
         <div class="flex-none gap-2">
             <a href="auth/login.php" class="btn btn-ghost btn-sm sm:btn-md">تسجيل الدخول</a>
            
             <a href="auth/register.php" class="btn btn-primary btn-sm sm:btn-md rounded-xl">إنشاء حساب</a>
        </div>
    </header>

     <main class="flex-1 flex items-center justify-center">
        <div class="text-center px-4">
            <h1 class="text-4xl font-extrabold mb-2 text-gray-900">أهلاً بيك في منصتنا</h1>
            <p class="text-gray-500">رحلتك بتبدأ من هنا. سجل دخول أو أنشئ حساب جديد.</p>
        </div>
    </main>

</body>
</html>