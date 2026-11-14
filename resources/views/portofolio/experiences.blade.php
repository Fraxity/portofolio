@extends('layouts.app')

@section('title', 'Pengalaman')

@section('content')
<section class="pt-32 md:pt-40 pb-20">
    <div class="container mx-auto px-5 md:px-10 max-w-5xl">
        <div class="text-center mb-14">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">Pengalaman <span class="text-green-600 dark:text-green-500 neon-glow">Saya</span></h1>
            <p class="mt-3 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">Pengalaman Praktik Kerja Lapangan (PLK), organisasi, dan lomba yang pernah saya ikuti.</p>
        </div>

        @php
            $sections = [
                'work' => ['title' => 'Pengalaman Kerja', 'desc' => 'Pengalaman kerja dan kontribusi di bidang pengembangan web.', 'color' => 'bg-indigo-500'],
                'plk' => ['title' => 'Pengalaman PLK', 'desc' => 'Praktik Kerja Lapangan di industri mitra.', 'color' => 'bg-blue-500'],
                'organization' => ['title' => 'Pengalaman Organisasi', 'desc' => 'Kegiatan organisasi dan kepanitiaan di sekolah.', 'color' => 'bg-green-500'],
                'competition' => ['title' => 'Pengalaman Lomba', 'desc' => 'Kompetisi yang pernah saya ikuti.', 'color' => 'bg-amber-500'],
            ];
        @endphp

        <div class="space-y-12">
            @foreach($sections as $key => $section)
                <div>
                    <div class="flex items-center gap-3 mb-5">
                        <span class="h-7 w-1.5 rounded-full {{ $section['color'] }}"></span>
                        <div>
                            <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $section['title'] }}</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $section['desc'] }}</p>
                        </div>
                    </div>

                    @if(!isset($grouped[$key]) || $grouped[$key]->isEmpty())
                        <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 p-6 text-sm text-slate-500">Belum ada data.</div>
                    @else
                        <div class="space-y-4">
                            @foreach($grouped[$key] as $experience)
                                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 shadow-sm flex flex-col sm:flex-row gap-5">
                                    @if($experience->image_url)
                                        <img src="{{ $experience->image_url }}" alt="{{ $experience->title }}" class="w-full sm:w-40 h-32 object-cover rounded-xl shrink-0">
                                    @endif
                                    <div>
                                        <h3 class="font-bold text-slate-900 dark:text-white">{{ $experience->title }}</h3>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                            {{ $experience->place }}{{ $experience->role ? ' • ' . $experience->role : '' }}{{ $experience->start_date ? ' • ' . $experience->start_date . ($experience->end_date ? ' - ' . $experience->end_date : '') : '' }}
                                        </p>
                                        @if($experience->description)
                                            <p class="text-sm text-slate-600 dark:text-slate-400 mt-3 leading-relaxed">{{ $experience->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
