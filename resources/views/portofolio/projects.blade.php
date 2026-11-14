@extends('layouts.app')

@section('title', 'Galeri Proyek')

@section('content')
<section class="relative pt-32 md:pt-40 pb-20">
    <div class="absolute top-1/3 right-0 w-96 h-96 bg-green-500/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="container mx-auto px-5 md:px-10 max-w-6xl">
        <div class="text-center mb-14">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">My <span class="text-green-600 dark:text-green-500 neon-glow">Projects</span></h1>
            <p class="mt-3 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">Kumpulan proyek yang pernah saya kerjakan beserta permasalahan, tujuan, teknologi, dan peran saya di dalamnya.</p>
        </div>

        <form method="GET" action="{{ route('projects') }}" class="mb-8 rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-4 md:p-5">
            <div class="flex flex-col md:flex-row gap-3">
                <div class="relative flex-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" /></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama proyek, teknologi, atau peran..."
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 pl-10 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500/40">
                </div>
                <select name="tech" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500/40 md:w-56">
                    <option value="">Semua Teknologi</option>
                    @foreach($techOptions as $option)
                        <option value="{{ $option }}" {{ $tech === $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-6 py-3 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Cari</button>
                @if($search !== '' || $tech !== '')
                    <a href="{{ route('projects') }}" class="px-6 py-3 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-sm font-bold text-center hover:border-green-500 hover:text-green-600 dark:hover:text-green-400 transition">Reset</a>
                @endif
            </div>
            @if($search !== '' || $tech !== '')
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-3">
                    Menampilkan {{ $projects->count() }} proyek
                    @if($search !== '') untuk pencarian &ldquo;{{ $search }}&rdquo;@endif
                    @if($tech !== '') dengan teknologi <span class="font-semibold text-green-600 dark:text-green-400">{{ $tech }}</span>@endif
                </p>
            @endif
        </form>

        @if($projects->isEmpty())
            <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-10 text-center text-slate-500">
                @if($search !== '' || $tech !== '')
                    Tidak ada proyek yang cocok dengan pencarian/filter. Coba kata kunci lain atau reset filter.
                @else
                    Belum ada proyek. Tambahkan melalui dashboard admin.
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($projects as $project)
                    <article class="bg-white/70 dark:bg-slate-900/40 border border-slate-200 dark:border-white/5 rounded-2xl overflow-hidden shadow-sm flex flex-col group hover:border-green-500/40 hover:-translate-y-1 transition duration-300">
                        <div class="w-full h-52 bg-slate-200 dark:bg-slate-800 overflow-hidden relative">
                            <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>

                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 transition">{{ $project->title }}</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mt-2 flex-1">{{ $project->description }}</p>

                            @if($project->tech_stack)
                                <div class="flex flex-wrap gap-1.5 mt-4">
                                    @foreach(explode(',', $project->tech_stack) as $tech)
                                        <span class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-[11px] font-semibold text-slate-600 dark:text-slate-300">{{ trim($tech) }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center gap-2 mt-5">
                                <button type="button"
                                    class="preview-btn px-4 py-2 rounded-lg bg-green-600 text-white text-xs font-bold hover:bg-green-500 transition"
                                    data-title="{{ $project->title }}"
                                    data-image="{{ $project->image_url }}"
                                    data-description="{{ $project->description }}"
                                    data-problem="{{ $project->problem }}"
                                    data-goal="{{ $project->goal }}"
                                    data-tech="{{ $project->tech_stack }}"
                                    data-role="{{ $project->role }}"
                                    data-demo="{{ $project->demo_link }}"
                                    data-github="{{ $project->github_link }}"
                                    data-detail-url="{{ route('projects.show', $project) }}">
                                    Preview
                                </button>
                                <a href="{{ route('projects.show', $project) }}" class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:border-green-500 hover:text-green-600 dark:hover:text-green-400 transition">
                                    Detail
                                </a>
                                @if($project->demo_link)
                                    <a href="{{ $project->demo_link }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:border-green-500 hover:text-green-600 dark:hover:text-green-400 transition">Demo</a>
                                @endif
                                @if($project->github_link)
                                    <a href="{{ $project->github_link }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:border-green-500 hover:text-green-600 dark:hover:text-green-400 transition">GitHub</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

@push('modals')
    {{-- MODAL PREVIEW PROYEK --}}
    <div id="projectModal" class="fixed inset-0 z-[80] hidden">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" data-modal-close></div>
        <div class="relative z-10 min-h-full flex items-center justify-center p-4">
            <div class="w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 shadow-2xl">
                <div class="relative">
                    <img id="modalImage" src="" alt="" class="w-full h-56 md:h-72 object-cover">
                    <button type="button" data-modal-close class="absolute top-3 right-3 p-2 rounded-full bg-black/60 text-white hover:bg-black/80 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <div class="p-6 md:p-8 space-y-4">
                    <h3 id="modalTitle" class="text-2xl font-bold text-slate-900 dark:text-white"></h3>
                    <div id="modalMeta" class="flex flex-wrap gap-2 text-xs"></div>
                    <p id="modalDescription" class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed"></p>

                    <div id="modalProblemWrap">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Permasalahan</h4>
                        <p id="modalProblem" class="text-sm text-slate-600 dark:text-slate-400"></p>
                    </div>
                    <div id="modalGoalWrap">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tujuan</h4>
                        <p id="modalGoal" class="text-sm text-slate-600 dark:text-slate-400"></p>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-2">
                        <a id="modalDetail" href="#" class="px-4 py-2 rounded-lg bg-green-600 text-white text-xs font-bold hover:bg-green-500 transition">Buka Detail Proyek</a>
                        <a id="modalDemo" href="#" target="_blank" rel="noopener" class="hidden px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:border-green-500 transition">Link Demo</a>
                        <a id="modalGithub" href="#" target="_blank" rel="noopener" class="hidden px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:border-green-500 transition">Source Code</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endpush
@endsection
