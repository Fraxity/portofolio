@extends('layouts.app')

@section('title', 'Sertifikat & Prestasi')

@section('content')
<section class="pt-32 md:pt-40 pb-20">
    <div class="container mx-auto px-5 md:px-10 max-w-6xl">
        <div class="text-center mb-14">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">Sertifikat &amp; <span class="text-green-600 dark:text-green-500 neon-glow">Prestasi</span></h1>
            <p class="mt-3 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">Dokumentasi sertifikat dan prestasi yang pernah saya raih.</p>
        </div>

        @if($certificates->isEmpty())
            <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-10 text-center text-slate-500">
                Belum ada sertifikat atau prestasi. Tambahkan melalui dashboard admin.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($certificates as $certificate)
                    <article class="rounded-2xl overflow-hidden border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 shadow-sm hover:border-green-500/40 hover:-translate-y-1 transition duration-300">
                        <a href="{{ $certificate->image_url }}" target="_blank" rel="noopener" class="block">
                            <img src="{{ $certificate->image_url }}" alt="{{ $certificate->title }}" class="w-full h-44 object-cover">
                        </a>
                        <div class="p-5">
                            <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $certificate->type === 'achievement' ? 'bg-amber-500/15 text-amber-600 dark:text-amber-300' : 'bg-green-500/15 text-green-600 dark:text-green-300' }}">
                                {{ $certificate->type === 'achievement' ? 'Prestasi' : 'Sertifikat' }}
                            </span>
                            <h3 class="font-bold text-slate-900 dark:text-white mt-2">{{ $certificate->title }}</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $certificate->issuer }}{{ $certificate->issued_at ? ' • ' . $certificate->issued_at : '' }}</p>
                            @if($certificate->description)
                                <p class="text-sm text-slate-600 dark:text-slate-400 mt-3 leading-relaxed">{{ $certificate->description }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
