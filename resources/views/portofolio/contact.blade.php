<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak | Apri Mahardika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #0b0f1a; }
        .neon-glow { text-shadow: 0 0 10px rgba(34, 197, 94, 0.5); }
        .glass-nav {
            background: rgba(11, 15, 26, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
    @vite(['resources/js/portofolio.js'])
</head>
<body class="text-slate-300">

    <nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 py-6 glass-nav">
        <div class="container mx-auto px-6 md:px-12 flex justify-between items-center">
            <div class="text-xl font-bold text-white tracking-tighter">
                APRI<span class="text-green-500 neon-glow">MAHARDIKA</span>
            </div>
            
            <div class="hidden md:flex space-x-10 text-sm font-medium uppercase tracking-widest">
                <a href="/" class="text-slate-300 hover:text-green-400 transition">Home</a>
                <a href="/about" class="text-slate-300 hover:text-green-400 transition">About Me</a>
                <a href="/skills" class="text-slate-300 hover:text-green-400 transition">Skills</a>
                <a href="/projects" class="text-slate-300 hover:text-green-400 transition">Projects</a>
                <a href="/contact" class="text-slate-300 hover:text-green-400 transition">Contact</a>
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

<section class="min-h-screen flex items-center md:items-start justify-center pt-32 md:pt-48 pb-24 relative overflow-hidden">
        <div class="absolute top-1/4 left-1/3 w-[500px] h-[500px] bg-green-500/5 rounded-full blur-[130px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/3 w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[130px] pointer-events-none"></div>

        <div class="container mx-auto px-6 md:px-12 relative z-10 max-w-4xl text-center sm:text-left">
            
            <div class="mb-20 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight">
                    Kontak <span class="text-green-500 neon-glow">Saya</span>
                </h2>
            </div>

            <div class="space-y-16 max-w-3xl mx-auto">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-12">
                    <div class="space-y-3">
                        <h4 class="text-lg font-bold text-white uppercase tracking-wider">Email</h4>
                        <a href="mailto:apridikam2000@gmail.com" 
                           class="text-xl md:text-2xl font-medium text-slate-400 hover:text-green-400 underline transition duration-300 break-all block">
                            apridikam2000@gmail.com
                        </a>
                    </div>

                    <div class="space-y-3">
                        <h4 class="text-lg font-bold text-white uppercase tracking-wider">Number</h4>
                        <a href="https://wa.me/6287764040880" target="_blank" 
                           class="text-xl md:text-2xl font-medium text-slate-400 hover:text-green-400 underline transition duration-300 block">
                            0877-6404-0880
                        </a>
                    </div>
                </div>

                <hr class="border-white/5 max-w-lg mx-auto sm:mx-0">

                <div class="flex flex-wrap gap-6 justify-center sm:justify-start">
                    <a href="https://github.com/Fraxity" target="_blank" 
                       class="px-8 py-4 bg-slate-900/40 border border-slate-700 rounded-xl text-base font-semibold text-slate-300 hover:text-green-400 hover:border-green-500/50 transition duration-300 flex items-center gap-4 group shadow-lg">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>
                        </svg>
                        GitHub
                    </a>

                    <a href="https://www.linkedin.com/in/apri-mahardika-57828b411/" target="_blank" 
                       class="px-8 py-4 bg-slate-900/40 border border-slate-700 rounded-xl text-base font-semibold text-slate-300 hover:text-green-400 hover:border-green-500/50 transition duration-300 flex items-center gap-4 group shadow-lg">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                        LinkedIn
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