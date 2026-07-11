<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me | Apri Mahardika</title>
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

    <section id="about" class="min-h-screen flex items-center justify-center pt-20 pb-32">
        <div class="container mx-auto px-6 md:px-12 flex flex-col md:flex-row items-center gap-16">
            
            <div class="w-64 h-64 md:w-[400px] md:h-[400px] relative shrink-0">
                <div class="absolute inset-0 bg-green-500 rounded-full blur-3xl opacity-10 animate-pulse"></div>
                <div class="relative w-full h-full rounded-full border-2 border-green-500/20 p-4">
                    <div class="w-full h-full rounded-full bg-slate-800 overflow-hidden flex items-center justify-center border-4 border-slate-900 shadow-2xl">
                        <img src="{{ asset('storage/assets/img/img-diri.jpeg') }}" alt="Apri" class="w-full h-full object-cover transition duration-500">
                    </div>
                </div>
            </div>

            <div class="w-full flex-1 text-center md:text-left space-y-10">
                
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight">
                        Tentang <span class="text-green-500 neon-glow">Saya</span>
                    </h2>
                </div>

                <div>
                    <p class="text-xl md:text-2xl text-slate-300 leading-relaxed font-light">
                        Hi, aku <span class="text-green-400 font-semibold">Apri Mahardika</span>, biasa dipanggil Apri. Saya berumur 17 tahun dan saat ini sedang bersekolah di SMKN 2 Banjarmasin. 
                        Lahir di Banjarmasin, saya menekuni bidang sebagai seorang Backend Developer. Selain itu, saat ini saya juga sedang aktif mempelajari bahasa pemrograman Lua serta teknik 3D modeling untuk membangun game pertama saya di platform Roblox.
                    </p>
                </div>

                <hr class="border-white/5">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-10">
                    
                    <div class="space-y-6">
                        <div class="flex items-center justify-center md:justify-start gap-3">
                            <h4 class="text-xl font-bold text-white tracking-wide">Riwayat Hidup</h4>
                        </div>
                        
                        <ul class="space-y-6 border-l border-slate-800 pl-6 text-left">
                            <li class="relative">
                                <div class="absolute -left-[29.5px] top-1.5 w-2.5 h-2.5 rounded-full bg-slate-700"></div>
                                <p class="text-base font-medium text-slate-400">SDIT Nurul Fikri Banjarmasin</p>
                                <p class="text-sm text-slate-500 mt-1">Lulus</p>
                            </li>
                            <li class="relative">
                                <div class="absolute -left-[29.5px] top-1.5 w-2.5 h-2.5 rounded-full bg-slate-700"></div>
                                <p class="text-base font-medium text-slate-400">SMPIT Nurul Fikri Banjarmasin</p>
                                <p class="text-sm text-slate-500 mt-1">Lulus</p>
                            </li>
                            <li class="relative">
                                <div class="absolute -left-[29.5px] top-1.5 w-2.5 h-2.5 rounded-full bg-green-500 ring-4 ring-green-950"></div>
                                <p class="text-base font-semibold text-slate-200">SMKN 2 Banjarmasin</p>
                                <p class="text-sm text-slate-400 mt-1">Saat Ini &mdash; PPLG (Pengembang Perangkat Lunak & Game)</p>
                            </li>
                        </ul>
                    </div>

                    <div class="space-y-10">
                        <div class="space-y-6">
                            <div class="flex items-center justify-center md:justify-start gap-3">
                                <h4 class="text-xl font-bold text-white tracking-wide">Target Karir</h4>
                            </div>
                            <p class="text-base text-slate-400 leading-relaxed pt-1">
                                Saya ingin menjadi seorang <span class="text-white font-semibold">Game Developer</span>. Saat ini, saya fokus memperluas keahlian dengan mempelajari <span class="text-white font-semibold">Lua</span> dan <span class="text-white font-semibold">Modeling</span> agar bisa membuat game utuh yang interaktif di platform Roblox dari nol.
                            </p>
                        </div>

                        <div class="space-y-6">
                            <div class="flex items-center justify-center md:justify-start gap-3">
                                <h4 class="text-xl font-bold text-white tracking-wide">My Entrepreneurship</h4>
                            </div>
                            <p class="text-base text-slate-400 leading-relaxed">
                                Ke depannya, saya berencana menjual model 3D custom dan aset digital secara mandiri. Bisnis ini disiapkan agar sejalan dengan target saya sebagai Game Developer dalam membangun proyek game sendiri.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="space-y-4 pt-4">
                    <div class="flex items-center justify-center md:justify-start gap-3">
                        <h4 class="text-xl font-bold text-white tracking-wide">Hobi & Ketertarikan</h4>
                    </div>
                    <p class="text-base text-slate-400 leading-relaxed">
                        Ketika sedang tidak mengerjakan proyek backend atau membuat aset 3D, saya suka menghabiskan waktu dengan bermain video game, mendengarkan musik, dan menonton film untuk mencari inspirasi kreatif baru.
                    </p>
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