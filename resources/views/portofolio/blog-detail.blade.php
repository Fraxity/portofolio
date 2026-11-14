@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article class="pt-32 md:pt-40 pb-20">
    <div class="container mx-auto px-5 md:px-10 max-w-3xl">
        <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-green-600 dark:hover:text-green-400 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16l-4-4m0 0l4-4m-4 4h18" /></svg>
            Kembali ke Blog
        </a>

        <header class="mt-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-green-600 dark:text-green-400">
                {{ optional($post->published_at)->format('d F Y') ?? $post->created_at->format('d F Y') }}
            </p>
            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mt-2">{{ $post->title }}</h1>
            @if($post->excerpt)
                <p class="text-slate-500 dark:text-slate-400 mt-3">{{ $post->excerpt }}</p>
            @endif
        </header>

        @if($post->image_url)
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full max-h-[420px] object-cover rounded-2xl mt-8 border border-slate-200 dark:border-white/10">
        @endif

        <div class="mt-8 text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $post->content }}</div>

        @if($others->isNotEmpty())
            <div class="mt-14 pt-8 border-t border-slate-200 dark:border-white/10">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-5">Artikel Lainnya</h2>
                <div class="space-y-3">
                    @foreach($others as $other)
                        <a href="{{ route('blog.show', $other->slug) }}" class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 px-5 py-4 hover:border-green-500/40 transition">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $other->title }}</span>
                            <span class="text-xs text-slate-400 whitespace-nowrap">{{ optional($other->published_at)->format('d M Y') }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</article>
@endsection
