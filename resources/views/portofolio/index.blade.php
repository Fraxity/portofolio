@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')
<section class="relative overflow-hidden pt-32 md:pt-40 pb-20">
    <div class="absolute top-20 -left-20 w-80 h-80 bg-green-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 -right-20 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="container mx-auto px-5 md:px-10">
        <div class="flex flex-col lg:flex-row items-center gap-14 lg:gap-20">

            <div class="w-56 h-56 sm:w-72 sm:h-72 lg:w-[380px] lg:h-[380px] relative shrink-0">
                <div class="absolute inset-0 bg-green-500 rounded-full blur-3xl opacity-20 animate-pulse"></div>
                <div class="relative w-full h-full rounded-full border-2 border-green-500/30 p-3 md:p-4">
                    <div class="w-full h-full rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden flex items-center justify-center border-4 border-white dark:border-slate-900 shadow-2xl">
                        <img src="{{ $profile->photo_url }}" alt="{{ $profile->full_name }}" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="flex-1 text-center lg:text-left">
                <h4 class="text-green-600 dark:text-green-500 font-semibold tracking-[0.3em] uppercase mb-4 text-xs sm:text-sm">Welcome to my portfolio</h4>
                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-slate-900 dark:text-white mb-5 leading-tight">
                    Hi, I'm <span class="text-green-600 dark:text-green-500">{{ $profile->full_name }}</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 dark:text-slate-400 mb-8 max-w-2xl leading-relaxed mx-auto lg:mx-0">
                    {{ $profile->bio ?: 'Siswa SMKN 2 Banjarmasin jurusan PPLG yang berfokus pada FrontEnd Development. Berpengalaman membangun antarmuka website yang responsif, interaktif, dan mudah digunakan menggunakan HTML, CSS, JavaScript, serta Tailwind CSS. Terbiasa mengubah desain menjadi komponen UI yang rapi, menjaga konsistensi tampilan di berbagai ukuran layar, dan terlibat dalam pengembangan beberapa proyek website.' }}
                </p>

                <div class="flex flex-wrap justify-center lg:justify-start gap-3">
                    <a href="{{ route('projects') }}" class="px-7 py-3.5 bg-green-600 text-white text-sm font-bold rounded-xl hover:bg-green-500 hover:scale-105 transition transform shadow-lg shadow-green-900/20">
                        Lihat Portfolio
                    </a>
                    <a href="{{ route('cv.download') }}" class="px-7 py-3.5 border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-sm font-bold rounded-xl hover:border-green-500 hover:text-green-600 dark:hover:text-green-400 transition">
                        Unduh CV
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-20">
            <div class="text-center mb-10">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">Tentang <span class="text-green-600 dark:text-green-500 neon-glow">Saya</span></h2>
                <p class="mt-3 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">{{ $profile->tagline }}</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                        <div class="flex flex-col sm:flex-row gap-6 items-center sm:items-start">
                            <img src="{{ $profile->photo_url }}" alt="{{ $profile->full_name }}" class="w-28 h-28 rounded-2xl object-cover border-4 border-green-500/30 shrink-0">
                            <div class="text-center sm:text-left">
                                <h3 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $profile->full_name }}</h3>
                                <p class="text-sm text-green-600 dark:text-green-400 font-semibold mt-1">{{ $profile->competency }}</p>
                                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mt-4">{{ $profile->cv_summary ?: $profile->bio }}</p>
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
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $experience->place }}{{ $experience->role ? ' · ' . $experience->role : '' }}{{ $experience->start_date ? ' · ' . $experience->start_date . ($experience->end_date ? ' - ' . $experience->end_date : '') : '' }}</p>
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

                    <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm flex flex-col gap-5">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Jelajahi</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">Lihat pengalaman, sertifikat, testimoni, dan artikel yang pernah saya buat.</p>
                        </div>
                        <div class="space-y-2.5">
                            <a href="{{ route('experiences') }}" class="flex items-center justify-between px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-800/60 hover:bg-green-500/10 hover:text-green-600 dark:hover:text-green-400 transition text-sm font-semibold">
                                <span>Pengalaman</span><span>&rarr;</span>
                            </a>
                            <a href="{{ route('certificates') }}" class="flex items-center justify-between px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-800/60 hover:bg-green-500/10 hover:text-green-600 dark:hover:text-green-400 transition text-sm font-semibold">
                                <span>Sertifikat &amp; Prestasi</span><span>&rarr;</span>
                            </a>
                            <a href="{{ route('testimonials') }}" class="flex items-center justify-between px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-800/60 hover:bg-green-500/10 hover:text-green-600 dark:hover:text-green-400 transition text-sm font-semibold">
                                <span>Testimoni</span><span>&rarr;</span>
                            </a>
                            <a href="{{ route('blog') }}" class="flex items-center justify-between px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-800/60 hover:bg-green-500/10 hover:text-green-600 dark:hover:text-green-400 transition text-sm font-semibold">
                                <span>Blog Pengembang</span><span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
