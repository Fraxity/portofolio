<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | Apri Mahardika</title>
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

    <section class="min-h-screen flex items-center justify-center pt-32 pb-24 relative">
        <div class="container mx-auto px-6 md:px-12 relative z-10 max-w-6xl">
            
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight">
                    My <span class="text-green-500 neon-glow">Projects</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($projects as $project)
                    <div class="bg-slate-900/40 border border-white/5 rounded-2xl overflow-hidden shadow-xl flex flex-col justify-between group hover:border-green-500/20 transition duration-300">
                        
                        <div>
                            <div class="w-full h-52 bg-slate-800 overflow-hidden relative">
                                <img src="{{ file_exists(storage_path('app/public/assets/img/' . $project->image)) ? asset('storage/assets/img/' . $project->image) : 'https://via.placeholder.com/600x350/1e293b/ffffff?text=Image+Coming+Soon' }}" 
                                      alt="{{ $project->title }}" 
                                      class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition duration-500">
                            </div>

                            <div class="p-6 space-y-3">
                                <h3 class="text-2xl font-bold text-white group-hover:text-green-400 transition duration-300">
                                    {{ $project->title }}
                                </h3>
                                <p class="text-base text-slate-400 leading-relaxed font-light">
                                    {{ $project->description }}
                                </p>
                            </div>
                        </div>

                        <div class="p-6 pt-0">
                            @if($project->github_link)
                                <a href="{{ $project->github_link }}" target="_blank" class="inline-flex items-center gap-2 text-sm font-semibold text-green-400 hover:text-green-300 hover:underline transition">
                                    <span>View on GitHub</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            @endif
                        </div>

                    </div>
                @endforeach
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