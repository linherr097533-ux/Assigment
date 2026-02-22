<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Corporate Platform | Sign In</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#1152d4",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
<style>
        body {
            font-family: 'Manrope', sans-serif;
        }
        .bg-pattern {
            background-color: #f6f6f8;
            background-image: radial-gradient(#1152d410 1px, transparent 1px);
            background-size: 32px 32px;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark min-h-screen flex items-center justify-center p-6 bg-pattern">
<div class="w-full max-w-[480px]">
<!-- Brand Logo & Header -->
<div class="flex flex-col items-center mb-8">
<div class="bg-primary p-3 rounded-xl mb-4 shadow-lg shadow-primary/20">
<svg class="w-8 h-8 text-white" fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path clip-rule="evenodd" d="M24 4H42V17.3333V30.6667H24V44H6V30.6667V17.3333H24V4Z" fill="currentColor" fill-rule="evenodd"></path>
</svg>
</div>
<h2 class="text-2xl font-extrabold text-[#0d121b] tracking-tight"><a href="dashboard.php">Jop Portal</a></h2>
</div>
<!-- Login Card -->
<div class="bg-white dark:bg-slate-900 rounded-xl shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 p-8 md:p-10">
<div class="text-center mb-8">
<h1 class="text-2xl font-bold text-[#0d121b] dark:text-white mb-2">Welcome back</h1>
<p class="text-slate-500 dark:text-slate-400 text-sm">Enter your credentials to access your dashboard.</p>
</div>
<form class="space-y-5">
<!-- Email Field -->
<div>
<label class="block text-sm font-semibold text-[#0d121b] dark:text-slate-200 mb-2" for="email">
                        Email Address
                    </label>
<div class="relative">
<input class="w-full h-12 px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-[#0d121b] dark:text-white placeholder:text-slate-400 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" id="email" placeholder="name@company.com" type="email"/>
</div>
</div>
<!-- Password Field -->
<div>
<label class="block text-sm font-semibold text-[#0d121b] dark:text-slate-200 mb-2" for="password">
                        Password
                    </label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-[#0d121b] dark:text-white placeholder:text-slate-400 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none pr-12" id="password" placeholder="••••••••" type="password"/>
<button class="absolute right-4 text-slate-400 hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<!-- Remember & Forgot -->
<div class="flex items-center justify-between py-1">
<label class="flex items-center gap-2 cursor-pointer group">
<input class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary cursor-pointer transition-all" type="checkbox"/>
<span class="text-sm text-slate-600 dark:text-slate-400 group-hover:text-slate-900 dark:group-hover:text-slate-200 transition-colors">Remember me</span>
</label>
<a class="text-sm font-semibold text-primary hover:text-primary/80 transition-colors" href="#">Forgot password?</a>
</div>
<!-- Sign In Button -->
<button class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3.5 px-4 rounded-lg shadow-lg shadow-primary/20 transition-all active:scale-[0.98]" type="submit">
                    Sign In
                </button>
</form>
<!-- Divider -->
<div class="relative my-8">
<div class="absolute inset-0 flex items-center">
<div class="w-full border-t border-slate-200 dark:border-slate-800"></div>
</div>
<div class="relative flex justify-center text-xs uppercase">
<span class="bg-white dark:bg-slate-900 px-4 text-slate-400 font-medium">Or continue with</span>
</div>
</div>
<!-- Social Login -->

<!-- Footer -->
<p class="text-center mt-8 text-slate-500 dark:text-slate-400 text-sm font-medium">
            New here? 
            <a class="text-primary font-bold hover:underline decoration-2 underline-offset-4 transition-all" href="register.php">Register</a>
</p>
<!-- Secondary Navigation / Legal -->
<div class="flex justify-center gap-6 mt-12">
<a class="text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors" href="#">Privacy Policy</a>
<a class="text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors" href="#">Terms of Service</a>
<a class="text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors" href="#">Help Center</a>
</div>
</div>
</body></html>