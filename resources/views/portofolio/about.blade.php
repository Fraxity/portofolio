@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')
<section class="relative overflow-hidden pt-32 md:pt-40 pb-20">
    <div class="absolute top-24 right-0 w-80 h-80 bg-green-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="container mx-auto px-5 md:px-10">
        <div class="text-center mb-14">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">Tentang <span class="text-green-600 dark:text-green-500 neon-glow">Saya</span></h1>
            <p class="mt-3 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">{{ $profile->tagline }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                    <div class="flex flex-col sm:flex-row gap-6 items-center sm:items-start">
                        <img src="{{ $profile->photo_url }}" alt="{{ $profile->full_name }}" class="w-28 h-28 rounded-2xl object-cover border-4 border-green-500/30 shrink-0">
                        <div class="text-center sm:text-left">
                            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $profile->full_name }}</h2>
                            <p class="text-sm text-green-600 dark:text-green-400 font-semibold mt-1">{{ $profile->competency }}</p>
                            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mt-4">{{ $profile->bio }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Biodata Singkat</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                        <div><span class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Nama Lengkap</span><span class="font-semibold text-slate-800 dark:text-slate-200">{{ $profile->full_name }}</span></div>
                        <div><span class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Nama Panggilan</span><span class="font-semibold text-slate-800 dark:text-slate-200">{{ $profile->nickname ?: '-' }}</span></div>
                        <div><span class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Kelas</span><span class="font-semibold text-slate-800 dark:text-slate-200">{{ $profile->class ?: '-' }}</span></div>
                        <div><span class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Kompetensi Keahlian</span><span class="font-semibold text-slate-800 dark:text-slate-200">{{ $profile->competency ?: '-' }}</span></div>
                        <div><span class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Tempat, Tanggal Lahir</span><span class="font-semibold text-slate-800 dark:text-slate-200">{{ $profile->birth_place ?: '-' }}{{ $profile->birth_date ? ', ' . $profile->birth_date->format('d F Y') : '' }}</span></div>
                        <div><span class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Email</span><span class="font-semibold text-slate-800 dark:text-slate-200 break-all">{{ $profile->email ?: '-' }}</span></div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Riwayat Pendidikan</h3>
                    @if($educations->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada data pendidikan.</p>
                    @else
                        <ul class="space-y-6 border-l border-slate-300 dark:border-slate-800 pl-6">
                            @foreach($educations as $education)
                                <li class="relative">
                                    <div class="absolute -left-[31px] top-1.5 w-3 h-3 rounded-full {{ $education->is_current ? 'bg-green-500 ring-4 ring-green-500/20' : 'bg-slate-400 dark:bg-slate-700' }}"></div>
                                    <p class="font-semibold text-slate-800 dark:text-slate-200">{{ $education->school }}</p>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $education->major }}</p>
                                    <p class="text-xs text-slate-400 mt-1">{{ $education->start_year }}{{ $education->start_year && $education->end_year ? ' - ' : '' }}{{ $education->end_year }}</p>
                                    @if($education->description)<p class="text-sm text-slate-500 dark:text-slate-400 mt-2">{{ $education->description }}</p>@endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white">Pengalaman</h3>
                        <a href="{{ route('experiences') }}" class="text-xs font-bold uppercase tracking-wider text-green-600 dark:text-green-400 hover:underline">Selengkapnya</a>
                    </div>
                    @if($experiences->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada data pengalaman.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($experiences as $experience)
                                <div class="p-4 rounded-xl bg-slate-100/70 dark:bg-slate-800/50 border border-slate-200 dark:border-white/5">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider
                                            {{ $experience->type === 'plk' ? 'bg-blue-500/15 text-blue-600 dark:text-blue-300' : '' }}
                                            {{ $experience->type === 'organization' ? 'bg-green-500/15 text-green-600 dark:text-green-300' : '' }}
                                            {{ $experience->type === 'competition' ? 'bg-amber-500/15 text-amber-600 dark:text-amber-300' : '' }}">
                                            {{ ['plk' => 'PLK', 'organization' => 'Organisasi', 'competition' => 'Lomba'][$experience->type] ?? $experience->type }}
                                        </span>
                                        <h4 class="font-semibold text-slate-800 dark:text-slate-200">{{ $experience->title }}</h4>
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $experience->place }}{{ $experience->role ? ' • ' . $experience->role : '' }}{{ $experience->start_date ? ' • ' . $experience->start_date . ($experience->end_date ? ' - ' . $experience->end_date : '') : '' }}</p>
                                    @if($experience->description)<p class="text-sm text-slate-600 dark:text-slate-400 mt-2">{{ $experience->description }}</p>@endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="space-y-8">
                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Minat &amp; Bidang Teknologi</h3>
                    @php
                        $interests = collect(preg_split('/[,;\r\n]+/', $profile->interests ?? ''))->map(fn ($item) => trim($item))->filter();
                    @endphp
                    @if($interests->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada data minat.</p>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach($interests as $interest)
                                <span class="px-3 py-1.5 rounded-lg bg-green-500/10 text-green-700 dark:text-green-300 border border-green-500/20 text-xs font-semibold">{{ $interest }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-3">Cita-cita / Tujuan Karir</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $profile->career_goal ?: 'Belum diisi.' }}</p>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm space-y-3">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Tautan Cepat</h3>
                    <a href="{{ route('skills') }}" class="block text-sm font-semibold text-green-600 dark:text-green-400 hover:underline">Lihat Keahlian &rarr;</a>
                    <a href="{{ route('projects') }}" class="block text-sm font-semibold text-green-600 dark:text-green-400 hover:underline">Lihat Galeri Proyek &rarr;</a>
                    <a href="{{ route('certificates') }}" class="block text-sm font-semibold text-green-600 dark:text-green-400 hover:underline">Sertifikat &amp; Prestasi &rarr;</a>
                    <a href="{{ route('cv.download') }}" class="block text-sm font-semibold text-green-600 dark:text-green-400 hover:underline">Unduh CV &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
