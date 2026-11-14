<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') | Apri Mahardika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#0b0f1a] text-slate-300 min-h-screen">
    @php
        $menu = [
            ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'match' => 'admin.dashboard'],
            ['route' => 'admin.profile', 'label' => 'Profil', 'match' => 'admin.profile*'],
            ['route' => 'admin.skills', 'label' => 'Skills', 'match' => 'admin.skills*'],
            ['route' => 'admin.projects', 'label' => 'Projects', 'match' => 'admin.projects*'],
            ['route' => 'admin.certificates', 'label' => 'Sertifikat', 'match' => 'admin.certificates*'],
            ['route' => 'admin.experiences', 'label' => 'Pengalaman', 'match' => 'admin.experiences*'],
            ['route' => 'admin.testimonials', 'label' => 'Testimoni', 'match' => 'admin.testimonials*'],
            ['route' => 'admin.posts', 'label' => 'Blog', 'match' => 'admin.posts*'],
        ];
    @endphp

    <div class="flex min-h-screen">
        <aside class="w-64 shrink-0 bg-[#111827] border-r border-green-500/20 hidden md:flex flex-col sticky top-0 h-screen overflow-y-auto">
            <div class="px-6 py-6 border-b border-white/5">
                <a href="{{ route('home') }}" class="text-lg font-extrabold text-white tracking-tighter">APRI<span class="text-green-500">MAHARDIKA</span></a>
                <p class="text-[11px] uppercase tracking-widest text-slate-500 mt-1">Admin Panel</p>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-1">
                @foreach($menu as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition
                       {{ request()->routeIs($item['match']) ? 'bg-green-500/15 text-green-400' : 'text-slate-400 hover:bg-white/5 hover:text-slate-200' }}">
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="px-3 py-4 border-t border-white/5 space-y-1">
                <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:bg-white/5 hover:text-slate-200 transition">Lihat Website</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold text-red-400 hover:bg-red-500/10 transition">Logout</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="md:hidden bg-[#111827] border-b border-green-500/20 px-5 py-4 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="font-extrabold text-white">APRI<span class="text-green-500">MAHARDIKA</span></a>
                <div class="flex items-center gap-3 text-xs font-semibold">
                    <a href="{{ route('home') }}" class="text-slate-300">Website</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-red-400">Logout</button>
                    </form>
                </div>
            </header>

            <div class="md:hidden overflow-x-auto bg-[#111827]/80 border-b border-white/5 px-3 py-2">
                <div class="flex gap-1 min-w-max">
                    @foreach($menu as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-3 py-2 rounded-lg text-xs font-semibold whitespace-nowrap
                           {{ request()->routeIs($item['match']) ? 'bg-green-500/15 text-green-400' : 'text-slate-400' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <main class="p-5 md:p-8 max-w-7xl mx-auto">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-extrabold text-white">@yield('heading', 'Dashboard')</h1>
                        <p class="text-sm text-slate-500 mt-1">@yield('subheading', 'Kelola konten portofolio tanpa mengubah kode.')</p>
                    </div>
                    @yield('actions')
                </div>

                @if(session('success') || session('info') || session('error'))
                    <div class="mb-5 rounded-xl border px-4 py-3 text-sm font-medium
                        {{ session('success') ? 'border-green-500/40 bg-green-500/10 text-green-300' : '' }}
                        {{ session('info') ? 'border-blue-500/40 bg-blue-500/10 text-blue-300' : '' }}
                        {{ session('error') ? 'border-red-500/40 bg-red-500/10 text-red-300' : '' }}">
                        {{ session('success') ?? session('info') ?? session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
