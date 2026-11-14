@php
    $siteProfile = $siteProfile ?? ($profile ?? \App\Models\Profile::first());
@endphp
<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portofolio') | Apri Mahardika</title>

    <script>
        (function () {
            var stored = localStorage.getItem('theme');
            if (stored === 'light') {
                document.documentElement.classList.remove('dark');
            } else {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <script>
        (function () {
            try {
                if (sessionStorage.getItem('page-transition') === '1') {
                    document.documentElement.classList.add('page-transitioning');
                    sessionStorage.removeItem('page-transition');
                }
            } catch (error) {}
        })();
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        .glass-nav {
            background: rgba(248, 250, 252, 0.85);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }
        .dark .glass-nav {
            background: rgba(11, 15, 26, 0.75);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .neon-glow { text-shadow: 0 0 12px rgba(34, 197, 94, 0.55); }

        @keyframes pageIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .page-enter { animation: pageIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .page-leaving {
            opacity: 0;
            transform: translateY(-4px) scale(0.998);
            transition: opacity 0.16s ease, transform 0.16s ease;
            pointer-events: none;
        }

        #pageTransition {
            position: fixed;
            inset: 0;
            z-index: 90;
            pointer-events: none;
            opacity: 0;
            visibility: hidden;
            background: rgba(248, 250, 252, 0.82);
            -webkit-backdrop-filter: blur(0);
            backdrop-filter: blur(0);
            transition: opacity 0.2s ease, visibility 0.2s ease, -webkit-backdrop-filter 0.2s ease, backdrop-filter 0.2s ease;
        }
        .dark #pageTransition {
            background: rgba(11, 15, 26, 0.82);
        }
        .page-transitioning #pageTransition {
            opacity: 1;
            visibility: visible;
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
        }

        @media (prefers-reduced-motion: reduce) {
            .page-enter { animation: none; }
            .page-leaving { transition: none; }
            #pageTransition { transition: none; }
        }

        .skill-bar { width: 0; transition: width 1.1s cubic-bezier(0.22, 1, 0.36, 1); }

        #scrollProgress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0;
            background: linear-gradient(90deg, #22c55e, #4ade80);
            z-index: 100;
            transition: width 0.1s linear;
        }

        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #22c55e55; border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: #22c55e; }

        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; color: #000000 !important; }
            .print-card { border: 1px solid #d1d5db !important; box-shadow: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-700 dark:bg-[#0b0f1a] dark:text-slate-300 transition-colors duration-300">

    <div id="scrollProgress"></div>
    <div id="pageTransition" class="no-print" aria-hidden="true"></div>

    <nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 py-5 glass-nav">
        <div class="container mx-auto px-5 md:px-10 flex justify-between items-center gap-4">
            <a href="{{ route('home') }}" class="text-lg md:text-xl font-extrabold text-slate-900 dark:text-white tracking-tighter whitespace-nowrap">
                APRI<span class="text-green-600 dark:text-green-500 neon-glow">MAHARDIKA</span>
            </a>

            <div class="hidden xl:flex items-center gap-5 text-[11px] font-semibold uppercase tracking-widest">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-green-600 dark:text-green-400' : 'text-slate-600 dark:text-slate-300' }} hover:text-green-600 dark:hover:text-green-400 transition">About</a>
                <a href="{{ route('skills') }}" class="{{ request()->routeIs('skills') ? 'text-green-600 dark:text-green-400' : 'text-slate-600 dark:text-slate-300' }} hover:text-green-600 dark:hover:text-green-400 transition">Skills</a>
                <a href="{{ route('projects') }}" class="{{ request()->routeIs('projects*') ? 'text-green-600 dark:text-green-400' : 'text-slate-600 dark:text-slate-300' }} hover:text-green-600 dark:hover:text-green-400 transition">Projects</a>
                <a href="{{ route('certificates') }}" class="{{ request()->routeIs('certificates') ? 'text-green-600 dark:text-green-400' : 'text-slate-600 dark:text-slate-300' }} hover:text-green-600 dark:hover:text-green-400 transition">Sertifikat</a>
                <a href="{{ route('experiences') }}" class="{{ request()->routeIs('experiences') ? 'text-green-600 dark:text-green-400' : 'text-slate-600 dark:text-slate-300' }} hover:text-green-600 dark:hover:text-green-400 transition">Pengalaman</a>
                <a href="{{ route('testimonials') }}" class="{{ request()->routeIs('testimonials') ? 'text-green-600 dark:text-green-400' : 'text-slate-600 dark:text-slate-300' }} hover:text-green-600 dark:hover:text-green-400 transition">Testimoni</a>
                <a href="{{ route('blog') }}" class="{{ request()->routeIs('blog*') ? 'text-green-600 dark:text-green-400' : 'text-slate-600 dark:text-slate-300' }} hover:text-green-600 dark:hover:text-green-400 transition">Blog</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-green-600 dark:text-green-400' : 'text-slate-600 dark:text-slate-300' }} hover:text-green-600 dark:hover:text-green-400 transition">Contact</a>
            </div>

            <div class="flex items-center gap-2 md:gap-3">
                <button id="themeToggle" type="button" title="Ganti mode terang/gelap"
                        class="p-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-green-600 dark:hover:text-green-400 hover:border-green-500 transition">
                    <svg id="iconSun" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg id="iconMoon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex px-4 py-2.5 rounded-xl bg-green-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-green-500 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 hover:border-green-500 hover:text-green-600 dark:hover:text-green-400 transition">Login</a>
                @endauth

                <button id="menuBtn" type="button" class="xl:hidden p-2.5 rounded-xl text-green-600 dark:text-green-400 border border-slate-300 dark:border-slate-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobileMenu" class="hidden xl:hidden bg-slate-50/95 dark:bg-[#0b0f1a]/95 backdrop-blur-lg border-b border-slate-200 dark:border-white/5 px-6 py-4 space-y-2">
            <a href="{{ route('home') }}" class="block text-slate-600 dark:text-slate-300 hover:text-green-600 dark:hover:text-green-400 py-2 transition">About</a>
            <a href="{{ route('skills') }}" class="block text-slate-600 dark:text-slate-300 hover:text-green-600 dark:hover:text-green-400 py-2 transition">Skills</a>
            <a href="{{ route('projects') }}" class="block text-slate-600 dark:text-slate-300 hover:text-green-600 dark:hover:text-green-400 py-2 transition">Projects</a>
            <a href="{{ route('certificates') }}" class="block text-slate-600 dark:text-slate-300 hover:text-green-600 dark:hover:text-green-400 py-2 transition">Sertifikat & Prestasi</a>
            <a href="{{ route('experiences') }}" class="block text-slate-600 dark:text-slate-300 hover:text-green-600 dark:hover:text-green-400 py-2 transition">Pengalaman</a>
            <a href="{{ route('testimonials') }}" class="block text-slate-600 dark:text-slate-300 hover:text-green-600 dark:hover:text-green-400 py-2 transition">Testimoni</a>
            <a href="{{ route('blog') }}" class="block text-slate-600 dark:text-slate-300 hover:text-green-600 dark:hover:text-green-400 py-2 transition">Blog Pengembang</a>
            <a href="{{ route('contact') }}" class="block text-slate-600 dark:text-slate-300 hover:text-green-600 dark:hover:text-green-400 py-2 transition">Contact</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block text-green-600 dark:text-green-400 font-semibold py-2 transition">Dashboard Admin</a>
            @endauth
        </div>
    </nav>

    <main id="pageContent" class="page-enter min-h-screen">
        @if (session('success') || session('info') || session('error'))
            <div class="container mx-auto px-5 md:px-10 pt-28 no-print">
                <div class="rounded-xl border px-5 py-4 text-sm font-medium
                    {{ session('success') ? 'border-green-500/40 bg-green-500/10 text-green-700 dark:text-green-300' : '' }}
                    {{ session('info') ? 'border-blue-500/40 bg-blue-500/10 text-blue-700 dark:text-blue-300' : '' }}
                    {{ session('error') ? 'border-red-500/40 bg-red-500/10 text-red-700 dark:text-red-300' : '' }}">
                    {{ session('success') ?? session('info') ?? session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('modals')

    <footer class="border-t border-slate-200 dark:border-white/5 py-10 mt-10 text-center text-sm text-slate-500 dark:text-slate-500 no-print">
        <div class="container mx-auto px-6 space-y-4">
            <div class="flex flex-wrap justify-center gap-5 text-xs uppercase tracking-widest font-semibold">
                <a href="{{ route('home') }}" class="hover:text-green-600 dark:hover:text-green-400 transition">About</a>
                <a href="{{ route('skills') }}" class="hover:text-green-600 dark:hover:text-green-400 transition">Skills</a>
                <a href="{{ route('projects') }}" class="hover:text-green-600 dark:hover:text-green-400 transition">Projects</a>
                <a href="{{ route('certificates') }}" class="hover:text-green-600 dark:hover:text-green-400 transition">Sertifikat</a>
                <a href="{{ route('experiences') }}" class="hover:text-green-600 dark:hover:text-green-400 transition">Pengalaman</a>
                <a href="{{ route('testimonials') }}" class="hover:text-green-600 dark:hover:text-green-400 transition">Testimoni</a>
                <a href="{{ route('blog') }}" class="hover:text-green-600 dark:hover:text-green-400 transition">Blog</a>
                <a href="{{ route('contact') }}" class="hover:text-green-600 dark:hover:text-green-400 transition">Contact</a>
            </div>
            <p>&copy; {{ date('Y') }} <span class="text-slate-700 dark:text-slate-300 font-medium">{{ $siteProfile->full_name ?? 'Apri Mahardika' }}</span>. All rights reserved.</p>
        </div>
    </footer>

    <button id="toTop" type="button" class="no-print fixed bottom-8 right-8 p-4 bg-green-600 text-white rounded-2xl shadow-2xl opacity-0 translate-y-10 transition-all duration-500 invisible z-50 hover:bg-green-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </button>

    <script src="{{ asset('js/portofolio.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
