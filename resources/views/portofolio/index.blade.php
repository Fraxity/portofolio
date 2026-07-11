<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | Apri Mahardika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/js/portofolio.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #0b0f1a; }
        .neon-glow { text-shadow: 0 0 10px rgba(34, 197, 94, 0.5); }
        .glass-nav {
            background: rgba(11, 15, 26, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="text-slate-300">

    <nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 py-6 glass-nav">
        <div class="container mx-auto px-6 md:px-12 flex justify-between items-center">
            <div class="text-xl font-bold text-white tracking-tighter">
                APRI<span class="text-green-500 neon-glow">MAHARDIKA</span>
            </div>
            
            <div class="hidden md:flex space-x-10 text-sm font-medium uppercase tracking-widest">
                <a href="/" class="hover:text-green-400 transition">Home</a>
                <a href="/about" class="hover:text-green-400 transition">About Me</a>
                <a href="/skills" class="hover:text-green-400 transition">Skills</a>
                <a href="/projects" class="hover:text-green-400 transition">Projects</a>
                <a href="/contact" class="hover:text-green-400 transition">Contact</a>
            </div>

            <div class="flex items-center gap-4">
                
                <button id="menuBtn" class="block md:hidden text-green-400 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobileMenu" class="hidden md:hidden bg-[#0b0f1a]/95 backdrop-blur-lg border-b border-white/5 px-6 py-4 space-y-4">
            <a href="/" class="block text-slate-300 hover:text-green-400 py-2 transition">Home</a>
            <a href="/about" class="block text-slate-300 hover:text-green-400 py-2 transition">About</a>
            <a href="/skills" class="block text-slate-300 hover:text-green-400 py-2 transition">Skills</a>
            <a href="/projects" class="block text-slate-300 hover:text-green-400 py-2 transition">Projects</a>
            <a href="/contact" class="block text-slate-300 hover:text-green-400 py-2 transition">Contact</a>
        </div>
    </nav>

    <section id="home" class="min-h-screen flex items-center justify-center pt-20">
        <div class="container mx-auto px-6 md:px-12 flex flex-col md:flex-row items-center gap-16">
            
            <div class="w-64 h-64 md:w-[400px] md:h-[400px] relative">
                <div class="absolute inset-0 bg-green-500 rounded-full blur-3xl opacity-10 animate-pulse"></div>
                <div class="relative w-full h-full rounded-full border-2 border-green-500/20 p-4">
                    <div class="w-full h-full rounded-full bg-slate-800 overflow-hidden flex items-center justify-center border-4 border-slate-900 shadow-2xl">
                        <img src="{{ asset('storage/assets/img/img-diri.jpeg') }}" alt="Apri" class="w-full h-full object-cover transition duration-500">
                    </div>
                </div>
            </div>

            <div class="flex-1 text-center md:text-left">
                <h4 class="text-green-500 font-semibold tracking-[0.3em] uppercase mb-4 text-sm">Welcome to my portofolio</h4>
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    Hi, I'm <span class="text-green-500">Apri Mahardika</span>
                </h1>
                <p class="text-xl text-slate-400 mb-8 max-w-2xl leading-relaxed">
                    Saya adalah Siswa Kelas 11 dan Backend Developer yang sedang mendalami pengembangan server tingkat lanjutan, serta baru memulai belajar dasar-dasar 3D modeling.
                </p>
                
                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                    <a href="/projects" class="px-10 py-4 bg-green-600 text-white font-bold rounded-xl hover:bg-green-500 hover:scale-105 transition transform shadow-lg shadow-green-900/20">
                        View Projects
                    </a>
                    <a href="/contact" class="px-10 py-4 border border-slate-700 font-bold rounded-xl hover:border-green-500 hover:text-green-400 transition">
                        Let's Talk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-white/5 border-b border-white/5 py-6 mt-20 text-center text-sm text-slate-500">
        <div class="container mx-auto px-6">
            &copy; 2026 <span class="text-slate-400 font-medium">Apri Mahardika</span>. All rights reserved.
        </div>
    </footer>

    <button id="toTop" class="fixed bottom-10 right-10 p-4 bg-green-600 text-white rounded-2xl shadow-2xl opacity-0 translate-y-10 transition-all duration-500 invisible z-50">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7" />
        </svg>
    </button>

</body>
</html>