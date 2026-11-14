@extends('layouts.app')

@section('title', 'Testimoni')

@section('content')
<section class="pt-32 md:pt-40 pb-20">
    <div class="container mx-auto px-5 md:px-10 max-w-6xl">
        <div class="text-center mb-14">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">Apa Kata <span class="text-green-600 dark:text-green-500 neon-glow">Mereka</span></h1>
            <p class="mt-3 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">Testimoni dari guru, teman, pengguna, dan tempat PLK.</p>
        </div>

        <div class="max-w-2xl mx-auto mb-14 rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Formulir Testimoni</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-5">Bagikan kesan atau penilaian kamu. Testimoni akan tampil di halaman ini.</p>

            @if($errors->any())
                <div class="mb-4 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('testimonials.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name" maxlength="100"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-300 dark:border-slate-700 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:border-green-500 transition">
                </div>

                <div>
                    <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Rating</span>
                    <div class="flex items-center gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <input type="radio" id="rating-{{ $i }}" name="rating" value="{{ $i }}" class="sr-only" {{ old('rating') == $i ? 'checked' : '' }} required>
                            <label for="rating-{{ $i }}" data-value="{{ $i }}" aria-label="{{ $i }} bintang"
                                   class="rating-star cursor-pointer text-slate-300 dark:text-slate-600 hover:text-amber-400 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.446a1 1 0 00-.363 1.118l1.286 3.958c.3.922-.755 1.688-1.539 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.539-1.118l1.286-3.958a1 1 0 00-.363-1.118L2.064 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.958z"/>
                                </svg>
                            </label>
                        @endfor
                    </div>
                </div>

                <div>
                    <label for="message" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Pesan</label>
                    <textarea id="message" name="message" rows="5" required maxlength="1000"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-300 dark:border-slate-700 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:border-green-500 transition resize-none">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="w-full px-6 py-3 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Kirim Testimoni</button>
            </form>
        </div>

        @if($testimonials->isEmpty())
            <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-10 text-center text-slate-500">
                Belum ada testimoni. Jadilah yang pertama mengisi formulir di atas.
            </div>
        @else
            @php
                $sections = [
                    'teacher' => ['title' => 'Guru Pembimbing', 'desc' => 'Testimoni dari guru pembimbing.', 'color' => 'bg-indigo-500'],
                    'friend' => ['title' => 'Teman', 'desc' => 'Testimoni dari teman sekelas atau teman bermain.', 'color' => 'bg-blue-500'],
                    'user' => ['title' => 'Pengguna', 'desc' => 'Testimoni dari pengguna aplikasi atau pengunjung.', 'color' => 'bg-green-500'],
                    'plk' => ['title' => 'Tempat PLK', 'desc' => 'Testimoni dari pembimbing di tempat Praktik Kerja Lapangan.', 'color' => 'bg-amber-500'],
                ];
            @endphp

            <div class="space-y-12">
                @foreach($sections as $key => $section)
                    @if(isset($grouped[$key]) && $grouped[$key]->isNotEmpty())
                        <div>
                            <div class="flex items-center gap-3 mb-5">
                                <span class="h-7 w-1.5 rounded-full {{ $section['color'] }}"></span>
                                <div>
                                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $section['title'] }}</h2>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $section['desc'] }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($grouped[$key] as $testimonial)
                                    <figure class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 shadow-sm flex flex-col">
                                        @if($testimonial->rating)
                                            <div class="flex gap-0.5 mb-3 text-amber-400">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ $i <= $testimonial->rating ? '' : 'text-slate-300 dark:text-slate-700' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.446a1 1 0 00-.363 1.118l1.286 3.958c.3.922-.755 1.688-1.539 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.539-1.118l1.286-3.958a1 1 0 00-.363-1.118L2.064 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.958z"/>
                                                    </svg>
                                                @endfor
                                            </div>
                                        @endif

                                        <blockquote class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed flex-1">
                                            &ldquo;{{ $testimonial->message }}&rdquo;
                                        </blockquote>

                                        <figcaption class="flex items-center gap-3 mt-5 pt-5 border-t border-slate-200 dark:border-white/5">
                                            <img src="{{ $testimonial->photo_url }}" alt="{{ $testimonial->name }}" class="h-10 w-10 rounded-full object-cover ring-2 ring-green-500/30">
                                            <div>
                                                <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $testimonial->name }}</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $testimonial->role ?: $testimonial->type_label }}</p>
                                            </div>
                                        </figcaption>
                                    </figure>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var inputs = document.querySelectorAll('input[name="rating"]');
        var labels = document.querySelectorAll('.rating-star');

        function paint(value) {
            labels.forEach(function (label) {
                var active = parseInt(label.dataset.value, 10) <= value;
                label.classList.toggle('text-amber-400', active);
                label.classList.toggle('text-slate-300', !active);
                label.classList.toggle('dark:text-slate-600', !active);
            });
        }

        inputs.forEach(function (input) {
            input.addEventListener('change', function () {
                paint(parseInt(input.value, 10));
            });
        });

        var checked = document.querySelector('input[name="rating"]:checked');
        if (checked) {
            paint(parseInt(checked.value, 10));
        }
    });
</script>
@endpush
@endsection
