@extends('layouts.app')

@section('title', 'Keahlian')

@section('content')
<section class="relative overflow-hidden pt-32 md:pt-40 pb-20">
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-green-500/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="container mx-auto px-5 md:px-10 max-w-6xl">
        <div class="text-center mb-14">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">My <span class="text-green-600 dark:text-green-500 neon-glow">Skills</span></h1>
            <p class="mt-3 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">Hard skill teknis per kategori dan soft skill interpersonal yang saya kuasai, disajikan dalam bentuk persentase.</p>
        </div>

        <div class="mb-14">
            <div class="flex items-center gap-3 mb-6">
                <span class="h-8 w-1.5 rounded-full bg-green-500"></span>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Hard Skill</h2>
            </div>

            @if($hardSkills->isEmpty())
                <p class="text-sm text-slate-500">Belum ada data hard skill.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($hardSkills->groupBy('category') as $category => $items)
                        <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-white/5 pb-3 mb-5">{{ $category }}</h3>
                            <div class="space-y-4">
                                @foreach($items as $skill)
                                    <div>
                                        <div class="flex justify-between text-sm font-semibold mb-1.5">
                                            <span class="text-slate-700 dark:text-slate-300">{{ $skill->name }}</span>
                                            <span class="text-green-600 dark:text-green-400">{{ $skill->percentage }}%</span>
                                        </div>
                                        <div class="h-2.5 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                            <div class="skill-bar h-full rounded-full bg-gradient-to-r from-green-600 to-emerald-400" data-percent="{{ $skill->percentage }}"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <div class="flex items-center gap-3 mb-6">
                <span class="h-8 w-1.5 rounded-full bg-blue-500"></span>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Soft Skill</h2>
            </div>

            @if($softSkills->isEmpty())
                <p class="text-sm text-slate-500">Belum ada data soft skill.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6 rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                    @foreach($softSkills as $skill)
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-1.5">
                                <span class="text-slate-700 dark:text-slate-300">{{ $skill->name }}</span>
                                <span class="text-blue-600 dark:text-blue-400">{{ $skill->percentage }}%</span>
                            </div>
                            <div class="h-2.5 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                <div class="skill-bar h-full rounded-full bg-gradient-to-r from-blue-600 to-cyan-400" data-percent="{{ $skill->percentage }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
