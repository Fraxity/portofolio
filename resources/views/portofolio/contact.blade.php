@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="relative overflow-hidden pt-32 md:pt-40 pb-20">
    <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-green-500/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="container mx-auto px-5 md:px-10 max-w-6xl">
        <div class="text-center mb-14">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">Kontak <span class="text-green-600 dark:text-green-500 neon-glow">Saya</span></h1>
            <p class="mt-3 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">Hubungi saya melalui email atau media sosial, atau kirim pesan langsung melalui formulir di bawah.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-5">Informasi Kontak</h2>

                    <div class="space-y-4">
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Email</span>
                            <a href="mailto:{{ $profile->email }}" class="text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-green-600 dark:hover:text-green-400 break-all">{{ $profile->email ?: '-' }}</a>
                        </div>
                        @if($profile->phone)
                            <div>
                                <span class="block text-xs uppercase tracking-wider text-slate-400 mb-1">WhatsApp</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->phone) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-green-600 dark:hover:text-green-400">{{ $profile->phone }}</a>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6">
                        @if($profile->github)
                            <a href="{{ $profile->github }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-800/60 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-green-500/10 hover:text-green-600 dark:hover:text-green-400 transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                                GitHub
                            </a>
                        @endif
                        @if($profile->instagram)
                            <a href="{{ $profile->instagram }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-800/60 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-green-500/10 hover:text-green-600 dark:hover:text-green-400 transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                                Instagram
                            </a>
                        @endif
                        @if($profile->linkedin)
                            <a href="{{ $profile->linkedin }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-800/60 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-green-500/10 hover:text-green-600 dark:hover:text-green-400 transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                LinkedIn
                            </a>
                        @endif
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Kirim Pesan</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-5">Pesan akan dikirim langsung ke email saya.</p>

                    @if($errors->any())
                        <div class="mb-4 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Nama</label>
                            <input type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-300 dark:border-slate-700 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:border-green-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-300 dark:border-slate-700 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:border-green-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Pesan</label>
                            <textarea name="message" rows="5" required
                                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-300 dark:border-slate-700 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:border-green-500 transition resize-none">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="w-full px-6 py-3 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Kirim Pesan</button>
                    </form>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 dark:border-white/5 bg-white/70 dark:bg-slate-900/40 p-6 md:p-8 shadow-sm flex flex-col justify-center text-center">
                <div class="mx-auto w-24 h-24 rounded-full overflow-hidden border-4 border-green-500/30 mb-5">
                    <img src="{{ $profile->photo_url }}" alt="{{ $profile->full_name }}" class="w-full h-full object-cover">
                </div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $profile->full_name }}</h2>
                <p class="text-sm text-green-600 dark:text-green-400 font-semibold mt-1">{{ $profile->tagline }}</p>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mt-4">{{ $profile->bio }}</p>
                <a href="{{ route('cv.download') }}" class="mt-6 inline-block px-6 py-3 rounded-xl border border-slate-300 dark:border-slate-700 text-sm font-bold text-slate-700 dark:text-slate-200 hover:border-green-500 hover:text-green-600 dark:hover:text-green-400 transition">Unduh CV</a>
            </div>
        </div>
    </div>
</section>
@endsection
