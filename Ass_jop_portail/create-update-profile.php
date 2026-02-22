<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Candidate Profile Creation - JobPortal</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#1e3fae",
              "background-light": "#f6f6f8",
              "background-dark": "#121520",
            },
            fontFamily: {
              "display": ["Inter"]
            },
            borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
          },
        },
      }
    </script>
<style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-[#121317]">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
<div class="layout-container flex h-full grow flex-col">
<!-- Navigation Header -->
<header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-[#dcdee5] bg-white px-6 md:px-20 py-3">
<div class="flex items-center gap-4 text-[#121317]">
<div class="text-primary">
<span class="material-symbols-outlined text-3xl">work</span>
</div>
<h2 class="text-[#121317] text-lg font-bold leading-tight tracking-[-0.015em]">JobPortal</h2>
</div>
<div class="flex flex-1 justify-end gap-8 items-center">
<nav class="hidden md:flex items-center gap-9">
<a class="text-[#121317] text-sm font-medium leading-normal hover:text-primary transition-colors" href="#">Find Jobs</a>
<a class="text-[#121317] text-sm font-medium leading-normal hover:text-primary transition-colors" href="#">Companies</a>
<a class="text-[#121317] text-sm font-medium leading-normal hover:text-primary transition-colors" href="#">Salaries</a>
</nav>
<div class="flex items-center gap-4">
<button class="hidden md:flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors">
<span class="truncate">Save Changes</span>
</button>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 border border-[#dcdee5]" data-alt="Small circular user avatar preview" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBxubDEn5UhOouLFbD1bKc11v9fdeY6C_HXhK9CQDP88k9JwLSWbo7dmBO1gs4zIRnfwHSxhn_uGyDl4HKtdOENub_TR07zeNK9L3CDoRQ1N8vxs_00vGBe8MU11M_rfqPkhfaKqciaZukN08gt5rGvNizrSJZNt1sLnaC60psMMftseWl3gC0wYA53zYrG-L4exFOKRp1fZAeq8PtKqMVFdxAKf2ICDtxsoKnKet0jVxnqbMFHZy9N1A7YIGLpuMQvOJDXyL8ceYU");'></div>
</div>
</div>
</header>
<!-- Main Content Container -->
<main class="flex flex-1 justify-center py-8 px-4">
<div class="layout-content-container flex flex-col max-w-[800px] flex-1 gap-6">
<!-- Progress Card -->
<div class="bg-white rounded-xl border border-[#dcdee5] p-6 shadow-sm">
<div class="flex flex-col gap-3">
<div class="flex gap-6 justify-between items-center">
<h3 class="text-[#121317] text-lg font-bold leading-tight">Complete your profile</h3>
<p class="text-primary text-sm font-bold leading-normal">70% Complete</p>
</div>
<div class="rounded-full bg-[#dcdee5] h-2.5 overflow-hidden">
<div class="h-full rounded-full bg-primary" style="width: 70%;"></div>
</div>
<p class="text-[#656d86] text-sm font-normal leading-normal">Almost there! Add your professional bio to reach 100% and get noticed by top recruiters.</p>
</div>
</div>
<!-- Profile Image Section -->
<div class="bg-white rounded-xl border border-[#dcdee5] p-8 shadow-sm text-center">
<div class="flex flex-col items-center gap-4">
<div class="relative group">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full min-h-32 w-32 border-4 border-[#f0f1f4] shadow-inner" data-alt="Large professional portrait of the candidate" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCRgafn2ei5QOp2gQbF6_-brOXhCCN1Dqawa_i117yEfx73YBy813yI8AZG6UozcsitsdXEIZG0-KHWU4AiBT-DMyhwHsBezjOTqz54UKW1fHrP2z-kHmDTxLVo43qZ45QGMsuJmKiR2h0HuB2U-tJXDjOBS_BkffqALX4KMBGBBnCOibrdLL71Rt3knXAtcCescQ46efpFfdKspnTTgTRqvvqsgZfdWcWQZ6TuQsGRt6sXHaYiB-9nXL_jChLcLIeASlLfEpAd4Qw");'></div>
<button class="absolute bottom-1 right-1 bg-primary text-white rounded-full p-2 shadow-lg hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-sm">photo_camera</span>
</button>
</div>
<div class="flex flex-col items-center justify-center">
<h1 class="text-[#121317] text-2xl font-bold leading-tight tracking-[-0.015em]">Johnathon Doe</h1>
<p class="text-[#656d86] text-base font-normal leading-normal">Senior Product Designer</p>
</div>
<button class="flex min-w-[120px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-[#f0f1f4] text-[#121317] text-sm font-bold leading-normal tracking-[0.015em] hover:bg-[#e2e4e9] transition-colors">
<span class="truncate">Change Photo</span>
</button>
</div>
</div>
<!-- Personal Details Card -->
<div class="bg-white rounded-xl border border-[#dcdee5] p-8 shadow-sm">
<h2 class="text-[#121317] text-xl font-bold leading-tight tracking-[-0.015em] mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">person</span>
                            Personal Details
                        </h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<label class="flex flex-col gap-2">
<span class="text-[#121317] text-sm font-semibold leading-normal">Full Name</span>
<input class="form-input flex w-full rounded-lg text-[#121317] border border-[#dcdee5] bg-white h-12 px-4 text-base focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="e.g. John Doe" value="Johnathon Doe"/>
</label>
<label class="flex flex-col gap-2">
<span class="text-[#121317] text-sm font-semibold leading-normal">Desired Job Title</span>
<input class="form-input flex w-full rounded-lg text-[#121317] border border-[#dcdee5] bg-white h-12 px-4 text-base focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="e.g. Software Engineer" value="Senior Product Designer"/>
</label>
<label class="flex flex-col gap-2">
<span class="text-[#121317] text-sm font-semibold leading-normal">Location</span>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-3 text-[#656d86]">location_on</span>
<input class="form-input flex w-full rounded-lg text-[#121317] border border-[#dcdee5] bg-white h-12 pl-10 pr-4 text-base focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="City, Country" value="San Francisco, CA"/>
</div>
</label>
<label class="flex flex-col gap-2">
<span class="text-[#121317] text-sm font-semibold leading-normal">Phone Number</span>
<input class="form-input flex w-full rounded-lg text-[#121317] border border-[#dcdee5] bg-white h-12 px-4 text-base focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="+1 (555) 000-0000" value="+1 (415) 555-0123"/>
</label>
</div>
</div>
<!-- Professional Bio Card -->
<div class="bg-white rounded-xl border border-[#dcdee5] p-8 shadow-sm">
<h2 class="text-[#121317] text-xl font-bold leading-tight tracking-[-0.015em] mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">description</span>
                            Professional Bio
                        </h2>
<label class="flex flex-col gap-2">
<span class="text-[#121317] text-sm font-semibold leading-normal">About Me</span>
<textarea class="form-textarea flex w-full min-h-[160px] rounded-lg text-[#121317] border border-[#dcdee5] bg-white p-4 text-base focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none" placeholder="Share your experience, skills, and what makes you unique..."></textarea>
<div class="flex justify-end">
<span class="text-[#656d86] text-xs font-normal">0 / 1000 characters</span>
</div>
</label>
</div>
<!-- Resume Upload Card -->
<div class="bg-white rounded-xl border border-[#dcdee5] p-8 shadow-sm">
<h2 class="text-[#121317] text-xl font-bold leading-tight tracking-[-0.015em] mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">upload_file</span>
                            Documents
                        </h2>
<div class="border-2 border-dashed border-[#dcdee5] rounded-xl p-10 flex flex-col items-center justify-center gap-4 bg-[#f8fafc] hover:bg-primary/5 hover:border-primary transition-all cursor-pointer group">
<div class="size-16 rounded-full bg-white flex items-center justify-center text-primary shadow-sm group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-4xl">cloud_upload</span>
</div>
<div class="text-center">
<p class="text-[#121317] text-lg font-bold">Upload your resume</p>
<p class="text-[#656d86] text-sm">PDF, DOCX up to 10MB</p>
</div>
<button class="mt-2 text-primary text-sm font-bold hover:underline">Select from files</button>
</div>
<!-- File list preview (example) -->
<div class="mt-6 flex items-center justify-between p-4 bg-[#f0f1f4]/50 rounded-lg border border-[#dcdee5]">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary">picture_as_pdf</span>
<div class="flex flex-col">
<p class="text-sm font-semibold text-[#121317]">John_Doe_Resume_2024.pdf</p>
<p class="text-xs text-[#656d86]">1.2 MB • Uploaded Jan 24, 2024</p>
</div>
</div>
<button class="text-[#656d86] hover:text-red-500 transition-colors">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</div>
</div>
<!-- Social Links Card -->
<div class="bg-white rounded-xl border border-[#dcdee5] p-8 shadow-sm">
<h2 class="text-[#121317] text-xl font-bold leading-tight tracking-[-0.015em] mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">link</span>
                            Social &amp; Portfolio
                        </h2>
<div class="flex flex-col gap-4">
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
<span class="text-[#656d86] text-sm font-medium">linkedin.com/in/</span>
</div>
<input class="form-input flex w-full rounded-lg text-[#121317] border border-[#dcdee5] bg-white h-12 pl-[110px] pr-4 text-base focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="username" type="text"/>
</div>
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-[#656d86] text-lg">language</span>
</div>
<input class="form-input flex w-full rounded-lg text-[#121317] border border-[#dcdee5] bg-white h-12 pl-12 pr-4 text-base focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Portfolio URL (e.g. behance.net/johndoe)" type="text"/>
</div>
</div>
</div>
<!-- Form Footer Actions -->
<div class="flex items-center justify-end gap-4 pb-12">
<button class="flex min-w-[100px] cursor-pointer items-center justify-center rounded-lg h-12 px-6 bg-transparent text-[#656d86] text-sm font-bold leading-normal hover:bg-[#f0f1f4] transition-colors">
                            Cancel
                        </button>
<button class="flex min-w-[160px] cursor-pointer items-center justify-center rounded-lg h-12 px-6 bg-primary text-white text-base font-bold leading-normal shadow-lg shadow-primary/25 hover:bg-primary/90 transition-all active:scale-95">
                            Save Profile
                        </button>
</div>
</div>
</main>
<!-- Sticky Bottom Navigation for Mobile -->
<div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-[#dcdee5] px-6 py-4 flex items-center justify-between gap-4 z-50 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
<button class="flex-1 flex items-center justify-center rounded-lg h-12 bg-[#f0f1f4] text-[#121317] text-sm font-bold">
                    Save Draft
                </button>
<button class="flex-1 flex items-center justify-center rounded-lg h-12 bg-primary text-white text-sm font-bold">
                    Publish Profile
                </button>
</div>
</div>
</div>
</body></html>O