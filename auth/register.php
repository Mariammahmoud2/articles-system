<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
     <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-base-200 flex flex-col">
    <main class="flex flex-1 items-center justify-center px-4">
        <div class="card w-full max-w-sm bg-base-100 shadow-xl">
            <div class="card-body">
                 <h2 class="card-title justify-center text-2xl"> انشاء حساب </h2>
                <p class="text-center text-sm text-base-content/60">
                   الرجاء ادخال البيانات
                </p>
                
                 <form class="mt-4 space-y-4" action="insert.php" method="POST">
                    
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text">Name</span>
                        </label>
                         <input type="text" name="username" placeholder="Your Name" class="input input-bordered w-full" required />
                    </div>

                     <div class="form-control">
                        <label class="label">
                            <span class="label-text">Email</span>
                        </label>
                         <input type="email" name="email" placeholder="email@example.com" class="input input-bordered w-full" required />
                    </div>

                     <div class="form-control">
                        <label class="label">
                            <span class="label-text">Password</span>
                        </label>
                         <input type="password" name="password" placeholder="••••••••" class="input input-bordered w-full" required />
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text">Verify Password</span>
                        </label>
                        <input type="password" placeholder="••••••••" class="input input-bordered w-full" required />
                    </div>

                     <div class="form-control mt-6">
                         <button type="submit" name="SignUp" class="btn btn-primary w-full"> انشاء حساب</button>
                    </div>
                </form>

                 <div class="text-center mt-4 text-xs">
                    عندك حساب بالفعل ؟
                    <a href="login.php" class="link link-primary no-underline hover:underline"> تسحيل دخول</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>