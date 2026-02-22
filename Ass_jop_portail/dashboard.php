<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>JobPortal - Find Your Dream Career</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#1c74e9",
                        "background-light": "#a9bbcd",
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
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-size: 24px; 
        }  
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-[#111418] font-display">
<div class="relative flex min-h-screen w-full flex-col">
<!-- Navigation Bar -->
<header class="sticky top-0 z-50 flex items-center justify-between border-b border-solid border-[#dce0e5] bg-white px-6 md:px-20 py-4">
<div class="flex items-center gap-3">
<div class="text-primary">
<span class="material-symbols-outlined text-3xl font-bold">work</span>
</div>
<h2 class="text-xl font-bold tracking-tight">JobPortal</h2>
</div>
<nav class="hidden md:flex flex-1 justify-center gap-10">
<a class="text-sm font-medium hover:text-primary transition-colors" href="jopSeeker.php">Jop Seeker</a>
<a class="text-sm font-medium hover:text-primary transition-colors" href="employer_company.php">Employee/Company Features</a>
</nav>
<div class="flex items-center gap-3">
<button class="hidden sm:flex items-center justify-center rounded-lg h-10 px-4 bg-background-light text-[#111418] text-sm font-bold hover:bg-[#e2e5e9] transition-all">
                    <a href="logIn.php">Sign In</a>
<button class="flex items-center justify-center rounded-lg h-10 px-5 bg-primary text-white text-sm font-bold hover:bg-opacity-90 transition-all shadow-sm">
                    <a href="register.php">Register</a>
                </button>
</div>
</header>
<main class="flex-1">
<!-- Hero Section -->
<section class="relative w-full overflow-hidden bg-white">
<div class="flex min-h-[520px] flex-col items-center justify-center px-4 py-20 text-center relative">
<!-- Background Image with Overlay -->
<div class="absolute inset-0 z-0">
<div class="absolute inset-0 bg-white/80 z-10"></div>
<img alt="Modern office background" class="h-full w-full object-cover" data-alt="Modern bright open plan office interior" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAIzcpVQuXdhI_kjef-nYwmZiNaqvELr_rs3nqUptCzRyNYQEvyA7M7IIPBEWeFe5FmkMIj-LU9AxEv6_LwSR6XLFyZjUeJ_t0zBQNXzcN3vexEpinr4hLB3AcArM5GMOyNQ3kKphQ0ZzyJhhyATZvR7REuN1Pc98qvBgORCJLHwsSBFwL0abe1dj8ps4eHr0kjp4SgOouX1csXLjjx2U-MdXtNkOLO19V_8_XzuGjqOz3Cxltd-gpBdzhn-nMxn0UQOo7v9R4O3TcE"/>
</div>
<div class="relative z-20 max-w-4xl mx-auto flex flex-col gap-8">
<div class="flex flex-col gap-4">
<h1 class="text-4xl md:text-6xl font-black leading-tight tracking-tight text-[#111418]">
                                Your Next Opportunity <br/><span class="text-primary">Starts Here</span>
</h1>

<p class="text-lg md:text-xl text-[#637388] font-medium max-w-2xl mx-auto">
                                Browse thousands of high-paying jobs from world-class companies and startups.
                            </p>
</div>
<!-- Powerful Search Bar -->
<div class="w-full max-w-4xl bg-white p-2 rounded-xl shadow-2xl border border-[#dce0e5] flex flex-col md:flex-row gap-2">
<div class="flex-1 flex items-center px-4 border-b md:border-b-0 md:border-r border-[#f0f2f4]">
<span class="material-symbols-outlined text-[#637388] mr-2">search</span>
<input class="w-full border-none focus:ring-0 text-sm font-medium py-3" placeholder="Job title or keywords" type="text"/>
</div>
<div class="flex-1 flex items-center px-4 border-b md:border-b-0 md:border-r border-[#f0f2f4]">
<span class="material-symbols-outlined text-[#637388] mr-2">category</span>
<select class="w-full border-none focus:ring-0 text-sm font-medium py-3 bg-transparent text-[#637388]">
<option>All Categories</option>
<option>Tech</option>
<option>Marketing</option>
<option>Finance</option>
</select>
</div>
<div class="flex-1 flex items-center px-4">
<span class="material-symbols-outlined text-[#637388] mr-2">location_on</span>
<input class="w-full border-none focus:ring-0 text-sm font-medium py-3" placeholder="Location" type="text"/>
</div>
<button class="bg-primary text-white font-bold px-8 py-3 rounded-lg hover:bg-opacity-90 transition-all">
                                Search
                            </button>
</div>
</div>
</div>
</section>
<!-- Categories Section -->
<section class="max-w-[1200px] mx-auto px-6 py-16">
<div class="flex items-end justify-between mb-10">
<div>
<h2 class="text-2xl md:text-3xl font-bold text-[#111418]">Explore by Category</h2>
<p class="text-[#637388] mt-2">Find your niche in these popular industries</p>
</div>
<a class="text-primary font-bold text-sm hover:underline" href="#">View All Categories</a>
</div>
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
<!-- Category Item -->
<div class="flex flex-col items-center gap-4 rounded-xl border border-[#dce0e5] bg-white p-6 hover:shadow-lg hover:border-primary/30 transition-all cursor-pointer group">
<div class="p-3 rounded-full bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined">laptop_mac</span>
</div>
<h3 class="font-bold text-sm">Tech</h3>
</div>
<div class="flex flex-col items-center gap-4 rounded-xl border border-[#dce0e5] bg-white p-6 hover:shadow-lg hover:border-primary/30 transition-all cursor-pointer group">
<div class="p-3 rounded-full bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined">medical_services</span>
</div>
<h3 class="font-bold text-sm">Healthcare</h3>
</div>
<div class="flex flex-col items-center gap-4 rounded-xl border border-[#dce0e5] bg-white p-6 hover:shadow-lg hover:border-primary/30 transition-all cursor-pointer group">
<div class="p-3 rounded-full bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined">account_balance</span>
</div>
<h3 class="font-bold text-sm">Finance</h3>
</div>
<div class="flex flex-col items-center gap-4 rounded-xl border border-[#dce0e5] bg-white p-6 hover:shadow-lg hover:border-primary/30 transition-all cursor-pointer group">
<div class="p-3 rounded-full bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined">campaign</span>
</div>
<h3 class="font-bold text-sm">Marketing</h3>
</div>
<div class="flex flex-col items-center gap-4 rounded-xl border border-[#dce0e5] bg-white p-6 hover:shadow-lg hover:border-primary/30 transition-all cursor-pointer group">
<div class="p-3 rounded-full bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined">handshake</span>
</div>
<h3 class="font-bold text-sm">Sales</h3>
</div>

<div class="flex flex-col items-center gap-4 rounded-xl border border-[#dce0e5] bg-white p-6 hover:shadow-lg hover:border-primary/30 transition-all cursor-pointer group">
<div class="p-3 rounded-full bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-all">
<span class="material-symbols-outlined">palette</span>
</div>
<h3 class="font-bold text-sm">Design</h3>
</div>
</div>
</section>
<!-- Featured Jobs Section -->
<section class="bg-[#f0f2f4] py-16">
<div class="max-w-[1200px] mx-auto px-6">
<div class="flex items-end justify-between mb-10">
<div>
<h2 class="text-2xl md:text-3xl font-bold text-[#111418]">Featured Jobs</h2>
<p class="text-[#637388] mt-2">Recommended opportunities tailored for you</p>
</div>
<button class="bg-white border border-[#dce0e5] px-4 py-2 rounded-lg text-sm font-bold hover:bg-background-light">
                            Browse All
                        </button>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Job Card 1 -->
<div class="bg-white p-6 rounded-xl shadow-sm border border-[#dce0e5] hover:shadow-md transition-all">
<div class="flex justify-between items-start mb-4">
<div class="w-12 h-12 bg-[#f0f2f4] rounded-lg flex items-center justify-center overflow-hidden">
<img alt="Company logo" data-alt="Tech company abstract logo icon" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-ppOeRU9lbK7jwd32DAgFaYKfv1l8cO6UZCBc2yu4BE4mabrSgwm5D_E0pBIJqqB7Frn5PbamnFZX_D1pw_OQOiAgvptRl75iQ5AQ8XdU6wh-7XVxwLUzyKIfexwIOT9mnSQBM4_rmcaTNHXBggY7WWmNm0siFPvWPwhzt7U78f_vrfbYuEsue8-C5y1QrG_Zt7dzqQXmvbqRv9H0tqRW2_KfmC8ZIeqMnhgDdxwA9o2mO_Iw27fCA9Iap8tCZcpSABQUUjfsSwzm"/>
</div>
<span class="text-xs font-bold px-2 py-1 bg-green-100 text-green-700 rounded">Full-time</span>
</div>
<h3 class="text-lg font-bold mb-1">Senior Product Designer</h3>
<p class="text-sm text-[#637388] mb-4">Stripe • San Francisco, CA</p>
<div class="flex items-center gap-2 text-sm font-semibold text-[#111418] mb-6">
<span class="material-symbols-outlined text-base">payments</span>
                                $140k - $190k
                            </div>
<button class="w-full py-2.5 bg-primary text-white rounded-lg font-bold hover:bg-opacity-90 transition-all">Apply Now</button>
</div>
<!-- Job Card 2 -->
<div class="bg-white p-6 rounded-xl shadow-sm border border-[#dce0e5] hover:shadow-md transition-all">
<div class="flex justify-between items-start mb-4">
<div class="w-12 h-12 bg-[#f0f2f4] rounded-lg flex items-center justify-center overflow-hidden">
<img alt="Company logo" data-alt="Software agency logo symbol" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzjdb0NvWlY9dyEBM-nmH-r8Dk63UAQPepDkwW68Oszgcik9k4HPpMdN8knpHHQxwINze-MnrS7iK6dBNrf6ICX2KhalXcFl6_6esYHMTkduCM_K5Mog709RsrRuVIY9dM5vFvRQ2IMRl-4YCnAnxh1FrgSsXaqZEu-q386Vx6cKQjKk3B6q5RpGONsiT4Ku0OTkZp_e5Rh1P-_ODbhsAsNp8jnTtfGwicXUg5RsH_htskmZ5R5m6DfK1rZu1haJlR-ySOcnTfDOeg"/>
</div>
<span class="text-xs font-bold px-2 py-1 bg-primary/10 text-primary rounded">Remote</span>
</div>
<h3 class="text-lg font-bold mb-1">Backend Engineer (Go)</h3>
<p class="text-sm text-[#637388] mb-4">Vercel • Remote, USA</p>
<div class="flex items-center gap-2 text-sm font-semibold text-[#111418] mb-6">
<span class="material-symbols-outlined text-base">payments</span>
                                $160k - $210k
                            </div>
<button class="w-full py-2.5 bg-primary text-white rounded-lg font-bold hover:bg-opacity-90 transition-all">Apply Now</button>
</div>
<!-- Job Card 3 -->
<div class="bg-white p-6 rounded-xl shadow-sm border border-[#dce0e5] hover:shadow-md transition-all">
<div class="flex justify-between items-start mb-4">
<div class="w-12 h-12 bg-[#f0f2f4] rounded-lg flex items-center justify-center overflow-hidden">

<img alt="Company logo" data-alt="Healthcare brand logo icon" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDChbx7bXtqyKwPTVx-z_RPkAw5UI8obX4tFEPmLb2Ai5Fg7VdrIfFECbrFi819Qr7SJTIMIZAo8lk_RbcBVcsIKzGkNZQM1Ln44kRJMb-aaS-mp-3VFF96NJOKrSuJS3t35BVoW5lJafSG_SOQr3aPcomyqIHbWkSEGEsc6htt5n1sUPq5ngUp5vfOjLEfTnKxUm7Qvj7b0eyZzvQ3UDYAEl8e2p1aTbgdcxoNiXPm35TNe5LtwXCONEW0O5fvOULQ9evYhOhTYq6N"/>
</div>
<span class="text-xs font-bold px-2 py-1 bg-orange-100 text-orange-700 rounded">Contract</span>
</div>
<h3 class="text-lg font-bold mb-1">Marketing Lead</h3>
<p class="text-sm text-[#637388] mb-4">Airbnb • New York, NY</p>
<div class="flex items-center gap-2 text-sm font-semibold text-[#111418] mb-6">
<span class="material-symbols-outlined text-base">payments</span>
                                $120k - $160k
                            </div>
<button class="w-full py-2.5 bg-primary text-white rounded-lg font-bold hover:bg-opacity-90 transition-all">Apply Now</button>
</div>
</div>
</div>
</section>
<!-- Companies Section -->
<section class="py-16 bg-white overflow-hidden">
<div class="max-w-[1200px] mx-auto px-6 text-center">
<h2 class="text-lg font-bold text-[#637388] uppercase tracking-widest mb-10">Top Companies Hiring Now</h2>
<div class="flex flex-wrap justify-center items-center gap-8 md:gap-16 opacity-50 grayscale">
<img alt="Google" class="h-8" data-alt="Google logo grayscale" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC0SE4aVL9AY_bnLn1JbNGJCtqK9sV9bySDp3PY9uh7obFXqp40dEsdzsEDvk76TMc7DVJurHkqK2NL_iuvXCGbLGLEoS2prgrcTXEK7flAoQIDQ_tlmIRAQskr8OLDQqX3-BeMng1K9ZF4ze1lfDpQE3OV_Ca4h9hbGdvhOOOQgXE0krb509CNvABUxUG1RU4qPtI5zqiE7aqI7vEfXxnwhBZHHjKDskQkd0eS08QoRu4dfwCsCCi1dYYfLn-d9FrgqCC3bXPJFGGY"/>
<img alt="Amazon" class="h-8" data-alt="Amazon logo grayscale" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBaoCY5rWQqymj1VApTLPeVaGDzircfbmBWrPrGIMDumgu9vBdyhQYpUyio62tKJ9KcUTvvvNVuxuYjPCg6cNE3AvYVn7o1iTNXxIio_A1MIRKvTQIdY5wxdMOW6xeZX2njZhyUq8NAlwPTNfMt2QMt9T-icEWO1BrY-qf-iT81x6lA4stlmGjc855xxNq1_ybU2U21vWH7smdZL4W4tuwU9uvJiuCTVcOqy8_Qbv7xb3GCZ0B-XZ2usy4IxOEjASy-ubiQyeXqqpS5"/>
<img alt="Microsoft" class="h-8" data-alt="Microsoft logo grayscale" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBcpWyH-ftmH49kcxRgBmcr0PoxeZlDHNqy7JLOXjiBFQa_h9J3o5njOL_U_zI8ZmJojMwpm2pD6LuO92K6iKg3Am95JCbq7qeH_eZfaHtsfiZ_-LwZWviqj19aB_PR5ydSfAJCUGR-v8Gmv2-UcI1Xol5gw30JPvsBF3LMPqmBjDGHk22nU-1kCQcedzxyy7LBhMftBqxtFc4kgNdwmW-CQB99weBx3wBFayUh6XozP25ATIagc6tLL6gZ0PjSzGuG6wmBzCVakBaQ"/>
<img alt="Meta" class="h-8" data-alt="Meta logo grayscale" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD9_AIWB1bwVJFgJ0lzzXAtRGsr6t8dfUu_EcTQjRawoGiLXBjtZKUxgPRol6ob6EX7qD1P6EH-3YEa-pElK6NpuNUrlDNJQGOpaDkLi0W3LG-YffroOCekEaHMEyG9aeX5yPwa_sC7FBQb-t0XlXcwalOc6ztP5QfGTFdLHXZ1RynXaeyUrP1vAmqdFt5NamozX5_6kt5GiXxUNACbmAi7qRcbyS5HczzIRDCCyeAcXe3IuvKGS9IfDj5Ew7_xffbvlvHtMSHqKFwk"/>
<img alt="Apple" class="h-8" data-alt="Apple logo grayscale" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBMmgU1Ns48Rzb8vhnmiuP9C78NIctNJuGMi9DJaS0rzigjs3xOF15tRhDRWEeS921p8GA9Hd2hpSjj97JWsF8jPLYIPKBUoxFwF_gjTtsfOOYWy4e06eQVoCTwB3-BaNgcWA4end-53cQSiYqpSQDi-W9ghtfjCIbaHmzQ8RlFkFxckOeZ1sOSTiyuNHHOnAC03F2D19_OOqoX5AOuWAM1CouOcH_5w7G0ClRohIRehAmmD1vjl3tlteEjwWjA1apARAIm6AzFjFqf"/>
</div>
</div>
</section>
<!-- Employer CTA Section -->
<section class="max-w-[1200px] mx-auto px-6 py-12">
<div class="bg-primary rounded-2xl p-8 md:p-16 flex flex-col md:flex-row items-center justify-between gap-8 text-white">
<div class="max-w-xl text-center md:text-left">
<h2 class="text-3xl md:text-4xl font-black mb-4">Looking to Hire Top Talent?</h2>
<p class="text-white/80 text-lg">Post your job on our platform and reach millions of qualified candidates today.</p>
</div>
<div class="flex flex-col sm:flex-row gap-4">
<button class="bg-white text-primary px-8 py-4 rounded-xl font-bold text-lg hover:bg-opacity-90 transition-all shadow-lg">
                            Post a Job
                        </button>

<button class="bg-primary border-2 border-white/30 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/10 transition-all">
                            Learn More
                        </button>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-white border-t border-[#dce0e5] pt-16 pb-8">
<div class="max-w-[1200px] mx-auto px-6">
<div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
<div class="col-span-1 md:col-span-1">
<div class="flex items-center gap-3 mb-6">
<div class="text-primary">
<span class="material-symbols-outlined text-2xl font-bold">work</span>
</div>
<h2 class="text-xl font-bold tracking-tight">JobPortal</h2>
</div>
<p class="text-[#637388] text-sm leading-relaxed mb-6">
                            Building a bridge between talent and opportunity. The world's leading job marketplace.
                        </p>
<div class="flex gap-4">
<a class="w-10 h-10 rounded-full border border-[#dce0e5] flex items-center justify-center text-[#637388] hover:text-primary hover:border-primary transition-all" href="#">
<span class="material-symbols-outlined text-xl">share</span>
</a>
<a class="w-10 h-10 rounded-full border border-[#dce0e5] flex items-center justify-center text-[#637388] hover:text-primary hover:border-primary transition-all" href="#">
<span class="material-symbols-outlined text-xl">rss_feed</span>
</a>
</div>
</div>
<div>
<h3 class="font-bold text-[#111418] mb-6">For Candidates</h3>
<ul class="space-y-4 text-sm text-[#637388]">
<li><a class="hover:text-primary transition-colors" href="#">Browse Jobs</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Job Alerts</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Career Advice</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Resume Builder</a></li>
</ul>
</div>
<div>
<h3 class="font-bold text-[#111418] mb-6">For Employers</h3>
<ul class="space-y-4 text-sm text-[#637388]">
<li><a class="hover:text-primary transition-colors" href="#">Post a Job</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Browse Resumes</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Employer Solutions</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Hiring Blog</a></li>
</ul>
</div>
<div>
<h3 class="font-bold text-[#111418] mb-6">Support</h3>
<ul class="space-y-4 text-sm text-[#637388]">
<li><a class="hover:text-primary transition-colors" href="#">Help Center</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Contact Us</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Privacy Policy</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Terms of Service</a></li>
</ul>
</div>
</div>
<div class="border-t border-[#f0f2f4] pt-8 text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-4">
<p class="text-xs text-[#637388]">© 2026 JobPortal By group-6.</p>
<div class="flex gap-6">
<a class="text-xs text-[#637388] hover:text-primary" href="#">Cookies</a>
<a class="text-xs text-[#637388] hover:text-primary" href="#">Security</a>
<a class="text-xs text-[#637388] hover:text-primary" href="#">Sitemap</a>
</div>
</div>
</div>
</footer>
</div>
</body></html>
