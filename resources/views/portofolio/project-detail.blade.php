@extends('layouts.app')

@section('title', $project->title)

@section('content')
<section class="pt-32 md:pt-40 pb-20">
    <div class="container mx-auto px-5 md:px-10 max-w-5xl">
        <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-green-600 dark:hover:text-green-400 transition mb-8">
            <span>&larr;</span> Kembali ke Galeri Proyek
        </a>

        <div class="rounded-2xl overflow-hidden border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 shadow-sm">
            <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-64 md:h-96 object-cover">

            <div class="p-6 md:p-10 space-y-8">
                <div>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white">{{ $project->title }}</h1>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed mt-4">{{ $project->description }}</p>

                    <div class="flex flex-wrap gap-3 mt-5">
                        @if($project->role)
                            <span class="px-3 py-1.5 rounded-lg bg-green-500/10 text-green-700 dark:text-green-300 border border-green-500/20 text-xs font-semibold">Peran: {{ $project->role }}</span>
                        @endif
                        @if($project->tech_stack)
                            <span class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-semibold">Teknologi: {{ $project->tech_stack }}</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-2 mt-6">
                        @if($project->demo_link)
                            <a href="{{ $project->demo_link }}" target="_blank" rel="noopener" class="px-5 py-2.5 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Lihat Demo</a>
                        @endif
                        @if($project->github_link)
                            <a href="{{ $project->github_link }}" target="_blank" rel="noopener" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-sm font-bold text-slate-700 dark:text-slate-200 hover:border-green-500 hover:text-green-600 dark:hover:text-green-400 transition">Source Code GitHub</a>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-5 rounded-xl bg-slate-100/70 dark:bg-slate-800/50 border border-slate-200 dark:border-white/5">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Permasalahan yang Diselesaikan</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $project->problem ?: 'Belum diisi.' }}</p>
                    </div>
                    <div class="p-5 rounded-xl bg-slate-100/70 dark:bg-slate-800/50 border border-slate-200 dark:border-white/5">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Tujuan Proyek</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $project->goal ?: 'Belum diisi.' }}</p>
                    </div>
                </div>

                @if(count($project->features_list))
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Fitur-Fitur Proyek</h2>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($project->features_list as $feature)
                                <li class="flex items-start gap-2 text-sm text-slate-600 dark:text-slate-400">
                                    <span class="text-green-600 dark:text-green-400 font-bold mt-0.5">&#10003;</span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($project->documentation)
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Dokumentasi Proses Pekerjaan</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed whitespace-pre-line">{{ $project->documentation }}</p>
                    </div>
                @endif

                @if($project->detail)
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Detail Proyek</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed whitespace-pre-line">{{ $project->detail }}</p>
                    </div>
                @endif

                @if($project->user_feedback)
                    <div class="p-5 rounded-xl bg-green-500/5 border border-green-500/20">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-green-700 dark:text-green-300 mb-2">Feedback Pengguna</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed whitespace-pre-line">{{ $project->user_feedback }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if($others->isNotEmpty())
            <div class="mt-14">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-5">Proyek Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    @foreach($others as $other)
                        <a href="{{ route('projects.show', $other) }}" class="group rounded-xl overflow-hidden border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 hover:border-green-500/40 transition">
                            <img src="{{ $other->image_url }}" alt="{{ $other->title }}" class="w-full h-32 object-cover group-hover:scale-105 transition duration-500">
                            <div class="p-4">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 transition">{{ $other->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
