<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ServerList') }} — Discover Premium Communities</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .glass-navbar {
            background: rgba(11, 15, 26, 0.7);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .bg-noise {
            background-image: radial-gradient(rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>

<body class="bg-[#0B0F1A] text-slate-200 antialiased overflow-x-hidden">

<div class="fixed inset-0 -z-10 overflow-hidden bg-noise">

    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[400px] bg-gradient-to-b from-cyan-500/10 to-transparent"></div>

    <div class="absolute top-[20%] -left-[10%] w-[400px] h-[400px] bg-cyan-500/10 blur-[120px] rounded-full"></div>

    <div class="absolute bottom-[10%] -right-[10%] w-[500px] h-[500px] bg-blue-500/10 blur-[140px] rounded-full"></div>

</div>

<nav class="sticky top-0 z-[60] border-b border-white/[0.06] glass-navbar">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

        <a href="/servers" class="group flex items-center gap-3">
            <div class="w-10 h-10 bg-cyan-500 rounded-xl flex items-center justify-center shadow-lg shadow-cyan-500/20 group-hover:scale-105 transition">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <span class="text-lg font-bold text-white tracking-tight">
                Server<span class="text-cyan-400">List</span>
            </span>
        </a>

        <div class="flex items-center gap-6">

            <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="/servers" class="text-slate-400 hover:text-white transition">Explore</a>
                <a href="#" class="text-slate-400 hover:text-white transition">Categories</a>
            </div>

            <div class="h-6 w-[1px] bg-white/10 hidden md:block"></div>

            <div class="flex items-center gap-4">
                @auth

                    <a href="/add-server" class="btn-primary flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Server
                    </a>

                    <div class="relative">
                        <button id="userMenuBtn"
                            class="flex items-center gap-3 bg-white/[0.04] border border-white/10 px-3 py-1.5 rounded-xl hover:bg-white/[0.08] transition">

                            <div class="w-8 h-8 rounded-lg bg-slate-700 flex items-center justify-center text-xs font-bold text-white uppercase">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>

                            <span class="text-sm font-medium text-slate-300">{{ auth()->user()->name }}</span>

                            <svg class="w-4 h-4 text-slate-500 transition-transform" id="arrowIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div id="userMenu"
                            class="hidden absolute right-0 mt-3 w-52 bg-[#121826] border border-white/10 rounded-2xl shadow-2xl shadow-black/50 overflow-hidden py-2">

                            <a href="/dashboard" class="block px-4 py-2.5 text-sm text-slate-300 hover:bg-white/[0.05] hover:text-white transition">
                                Dashboard
                            </a>

                            <div class="h-[1px] bg-white/5 my-1"></div>

                            <form method="POST" action="/logout">
                                @csrf
                                <button class="w-full text-left px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 transition">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                @else
                    <a href="/login" class="text-sm font-medium text-slate-400 hover:text-white transition">
                        Login
                    </a>

                    <a href="/register" class="btn-primary">
                        Get Started
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto px-6 py-12 relative">
    {{ $slot }}
</main>

<script>
    const btn = document.getElementById('userMenuBtn');
    const menu = document.getElementById('userMenu');
    const arrow = document.getElementById('arrowIcon');

    if (btn) {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            menu.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        });

        document.addEventListener('click', (e) => {
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }
        });
    }
</script>

</body>
</html>