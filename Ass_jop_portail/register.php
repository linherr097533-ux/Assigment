<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Employer Registration | JobPortal</title>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Google Fonts: Inter -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols Outlined -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#1c74e9",
                        "background-light": "#f6f7f8",
                        "background-dark": "#111821",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark min-h-screen flex flex-col">
<!-- Header Component -->
<header class="sticky top-0 z-50 w-full bg-white/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-primary/10 px-6 lg:px-20 py-4">
<div class="max-w-7xl mx-auto flex items-center justify-between">
<div class="flex items-center gap-2 group cursor-pointer">
<div class="size-8 bg-primary rounded-lg flex items-center justify-center text-white">
<span class="material-symbols-outlined">work</span>
</div>
<h2 class="text-[#111418] dark:text-white text-xl font-bold leading-tight tracking-tight"><a href="dashboard.php">JobPortal</a></h2>
</div>
<div class="flex items-center gap-4">
<button class="hidden md:flex items-center text-sm font-semibold text-primary/80 hover:text-primary transition-colors">
                    Help Center
                </button>
<button class="flex min-w-[120px] cursor-pointer items-center justify-center rounded-lg h-10 px-5 bg-primary/10 text-primary text-sm font-bold hover:bg-primary/20 transition-all">
                    Contact Sales
                </button>
</div>
</div>
</header>
<main class="flex-grow flex flex-col lg:flex-row w-full max-w-7xl mx-auto p-4 lg:p-10 gap-10">
<!-- Left Section: Registration Form -->
<div class="w-full lg:w-3/5 bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-primary/5 p-8 lg:p-12">
<div class="max-w-md mx-auto">
<div class="mb-8">
<h1 class="text-[#111418] dark:text-white text-3xl font-black leading-tight tracking-tight mb-2">Start hiring today</h1>
<p class="text-slate-500 dark:text-slate-400 text-base">Create your employer account and find your next great hire.</p>
</div>
<form class="space-y-5">
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
<label class="flex flex-col gap-2">
<span class="text-[#111418] dark:text-slate-200 text-sm font-semibold">Company Name</span>
<input class="form-input w-full rounded-lg border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 h-12 px-4 placeholder:text-slate-400 text-sm" placeholder="e.g. Acme Corp" type="text"/>
</label>
<label class="flex flex-col gap-2">
<span class="text-[#111418] dark:text-slate-200 text-sm font-semibold">Industry</span>

<select class="form-select w-full rounded-lg border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 h-12 px-4 text-sm text-slate-700">
<option value="">Select Industry</option>
<option value="tech">Technology</option>
<option value="finance">Finance</option>
<option value="healthcare">Healthcare</option>
<option value="education">Education</option>
<option value="other">Other</option>
</select>
</label>
</div>
<label class="flex flex-col gap-2">
<span class="text-[#111418] dark:text-slate-200 text-sm font-semibold">Company Website</span>
<div class="relative">
<span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
<span class="material-symbols-outlined text-sm">language</span>
</span>
<input class="form-input w-full rounded-lg border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 h-12 pl-10 pr-4 placeholder:text-slate-400 text-sm" placeholder="https://company.com" type="url"/>
</div>
</label>
<label class="flex flex-col gap-2">
<span class="text-[#111418] dark:text-slate-200 text-sm font-semibold">Work Email</span>
<input class="form-input w-full rounded-lg border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 h-12 px-4 placeholder:text-slate-400 text-sm" placeholder="name@company.com" type="email"/>
</label>
<label class="flex flex-col gap-2">
<span class="text-[#111418] dark:text-slate-200 text-sm font-semibold">Password</span>
<input class="form-input w-full rounded-lg border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 h-12 px-4 placeholder:text-slate-400 text-sm" placeholder="At least 8 characters" type="password"/>
</label>
<div class="pt-4">
<button class="w-full bg-primary text-white rounded-lg h-14 text-base font-bold hover:bg-primary/90 transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2" type="submit">
                            Create Account
                            <span class="material-symbols-outlined">arrow_forward</span>
</button>
</div>
<p class="text-center text-slate-500 text-sm pt-4">
                        Already have an account? 
                        <a class="text-primary font-bold hover:underline" href="logIn.php">Log in</a>

<!-- Stats Mini Card -->

<p class="text-xs text-slate-500 font-semibold uppercase">Avg. Response</p>
</div>
</div>
</div>
</main>
<footer class="mt-auto py-10 px-6 border-t border-slate-100 bg-white">
<div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
<div class="flex items-center gap-2 opacity-50">
<div class="size-6 bg-slate-400 rounded flex items-center justify-center text-white">
<span class="material-symbols-outlined text-sm">work</span>
</div>
<h2 class="text-slate-600 text-sm font-bold">JobPortal</h2>
</div>
<div class="flex gap-8 text-sm text-slate-400 font-medium">
<a class="hover:text-primary transition-colors" href="#">Terms of Service</a>
<a class="hover:text-primary transition-colors" href="#">Privacy Policy</a>
<a class="hover:text-primary transition-colors" href="#">Cookies</a>
</div>
<p class="text-xs text-slate-400">© 2026 JobPortal By group-6.</p>
</div>
</footer>
</body></html>
