<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Contact Us - Nasi Goreng Specialist</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#ec6d13",
                        "background-light": "#f8f7f6",
                        "background-dark": "#221810",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
<style>
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
        }
        .form-input:focus {
            border-color: #ec6d13 !important;
            box-shadow: 0 0 0 1px #ec6d13 !important;
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-background-light dark:bg-background-dark text-[#221810] dark:text-white min-h-screen">
<header class="sticky top-0 z-10 flex items-center bg-background-light/95 dark:bg-background-dark/95 backdrop-blur-sm p-4 border-b border-gray-200 dark:border-[#332419]">
<div class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 dark:hover:bg-[#332419] cursor-pointer">
<span class="material-symbols-outlined text-2xl">arrow_back_ios_new</span>
</div>
<h1 class="flex-1 text-center text-lg font-bold mr-10">Contact Us</h1>
</header>
<main class="max-w-[480px] mx-auto pb-10">
<div class="px-4 pt-6">
<h2 class="text-xl font-bold tracking-tight">Send us a message</h2>
<p class="text-sm opacity-70 mt-1">Have a question or craving? Let us know!</p>
</div>
<form class="mt-4 space-y-1">
<div class="px-4 py-2">
<label class="flex flex-col">
<p class="text-sm font-semibold pb-1.5 opacity-90">Name</p>
<input class="form-input flex w-full rounded-xl text-black dark:text-white border border-gray-300 dark:border-[#674832] bg-white dark:bg-[#332419] h-14 placeholder:text-gray-400 dark:placeholder:text-[#c9a992] px-4 text-base" placeholder="Enter your full name" type="text"/>
</label>
</div>
<div class="px-4 py-2">
<label class="flex flex-col">
<p class="text-sm font-semibold pb-1.5 opacity-90">Email</p>
<input class="form-input flex w-full rounded-xl text-black dark:text-white border border-gray-300 dark:border-[#674832] bg-white dark:bg-[#332419] h-14 placeholder:text-gray-400 dark:placeholder:text-[#c9a992] px-4 text-base" placeholder="yourname@example.com" type="email"/>
</label>
</div>
<div class="px-4 py-2">
<label class="flex flex-col">
<p class="text-sm font-semibold pb-1.5 opacity-90">Subject</p>
<input class="form-input flex w-full rounded-xl text-black dark:text-white border border-gray-300 dark:border-[#674832] bg-white dark:bg-[#332419] h-14 placeholder:text-gray-400 dark:placeholder:text-[#c9a992] px-4 text-base" placeholder="How can we help?" type="text"/>
</label>
</div>
<div class="px-4 py-2">
<label class="flex flex-col">
<p class="text-sm font-semibold pb-1.5 opacity-90">Message</p>
<textarea class="form-input flex w-full min-h-[120px] rounded-xl text-black dark:text-white border border-gray-300 dark:border-[#674832] bg-white dark:bg-[#332419] placeholder:text-gray-400 dark:placeholder:text-[#c9a992] p-4 text-base resize-none" placeholder="Write your message here..."></textarea>
</label>
</div>
<div class="px-4 py-4">
<button class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 rounded-xl transition-colors shadow-lg shadow-primary/20" type="submit">
                    Send Message
                </button>
</div>
</form>
<div class="px-4 py-6">
<div class="h-px bg-gray-200 dark:bg-[#332419]"></div>
</div>
<div class="px-4 space-y-6">
<h3 class="text-lg font-bold">Other ways to reach us</h3>
<div class="grid grid-cols-1 gap-4">
<div class="flex items-center gap-4 p-4 rounded-xl bg-white dark:bg-[#332419] border border-gray-200 dark:border-[#674832]">
<div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary">
<span class="material-symbols-outlined">call</span>
</div>
<div>
<p class="text-xs opacity-60 uppercase font-bold tracking-wider">Phone</p>
<p class="font-semibold">+62 812-3456-7890</p>
</div>
</div>
<div class="flex items-center gap-4 p-4 rounded-xl bg-white dark:bg-[#332419] border border-gray-200 dark:border-[#674832]">
<div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary">
<span class="material-symbols-outlined">location_on</span>
</div>
<div>
<p class="text-xs opacity-60 uppercase font-bold tracking-wider">Address</p>
<p class="font-semibold">Jl. Sambal Pedas No. 42, Jakarta</p>
</div>
</div>
</div>
</div>
<div class="px-4 mt-6">
<div class="relative w-full h-48 rounded-xl overflow-hidden border border-gray-200 dark:border-[#674832]">
<img class="w-full h-full object-cover grayscale brightness-75 contrast-125" data-alt="Modern dark themed map of Jakarta showing restaurant location" data-location="Jakarta" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA2hc72w8mL8oYoPZ5tSurdW7yeDQhihFuaRsieVoO8iVUxPfAI5AoKUUm2VSILUYKZxQxD7ujTc7HN-_nTmxtDIDPU3yPYDDopLy8uNltXaf4iCBo7ZTLorrQAxAK6--APUrH0GDxPWUiYB0A3B6sNXIoq81XMXJ9Jm9gze96ya2g0v6F3O2dxKJGvtriqdGSC5gaRreFFTxa91E-a1rOrMvUEqgReOclOgFfNlxEJfr3rWxMGDc3dOLP-7qWrFSkzTnlAQ7wR5r6K"/>
<div class="absolute inset-0 flex items-center justify-center">
<div class="flex size-10 items-center justify-center rounded-full bg-primary text-white animate-pulse shadow-lg">
<span class="material-symbols-outlined">restaurant</span>
</div>
</div>
</div>
</div>
<div class="px-4 py-8 text-center">
<p class="text-sm font-semibold opacity-60 mb-4 uppercase tracking-widest">Follow our kitchen</p>
<div class="flex justify-center gap-6">
<a class="size-12 rounded-full bg-white dark:bg-[#332419] flex items-center justify-center border border-gray-200 dark:border-[#674832] text-primary hover:bg-primary hover:text-white transition-all" href="#">
<span class="material-symbols-outlined">public</span>
</a>
<a class="size-12 rounded-full bg-white dark:bg-[#332419] flex items-center justify-center border border-gray-200 dark:border-[#674832] text-primary hover:bg-primary hover:text-white transition-all" href="#">
<span class="material-symbols-outlined">chat</span>
</a>
<a class="size-12 rounded-full bg-white dark:bg-[#332419] flex items-center justify-center border border-gray-200 dark:border-[#674832] text-primary hover:bg-primary hover:text-white transition-all" href="#">
<span class="material-symbols-outlined">photo_camera</span>
</a>
</div>
</div>
</main>
<div class="h-10"></div>
</body></html>