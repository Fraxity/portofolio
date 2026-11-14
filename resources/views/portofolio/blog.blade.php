@extends('layouts.app')

@section('title', 'Blog Pengembang')

@section('content')
<section class="pt-32 md:pt-40 pb-20">
    <div class="container mx-auto px-5 md:px-10 max-w-5xl">
        <div class="text-center mb-14">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">Blog <span class="text-green-600 dark:text-green-500 neon-glow">Pengembang</span></h1>
            <p class="mt-3 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">Catatan ngoding, tutorial singkat, dan cerita proses pembuatan proyek.</p>
        </div>

        @if($posts->isEmpty())
            <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-10 text-center text-slate-500">
                Belum ada artikel. Tambahkan melalui dashboard admin.
            </div>
        @else
            <div class="space-y-6">
                @foreach($posts as $post)
                    <article class="group rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 overflow-hidden shadow-sm hover:border-green-500/40 transition">
                        <a href="{{ route('blog.show', $post->slug) }}" class="flex flex-col sm:flex-row">
                            @if($post->image_url)
                                <div class="sm:w-56 h-44 sm:h-auto shrink-0 overflow-hidden bg-slate-200 dark:bg-slate-800">
                                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                </div>
                            @endif
                            <div class="p-6 flex-1">
                                <p class="text-xs font-semibold uppercase tracking-wider text-green-600 dark:text-green-400">
                                    {{ optional($post->published_at)->format('d M Y') ?? $post->created_at->format('d M Y') }}
                                </p>
                                <h2 class="text-xl font-bold text-slate-900 dark:text-white mt-2 group-hover:text-green-600 dark:group-hover:text-green-400 transition">{{ $post->title }}</h2>
                                @if($post->excerpt)
                                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">{{ $post->excerpt }}</p>
                                @endif
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-green-600 dark:text-green-400 mt-4">
                                    Baca selengkapnya
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                                </span>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
