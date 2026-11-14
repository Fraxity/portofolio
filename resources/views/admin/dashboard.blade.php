@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan konten portofolio.')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    <div class="rounded-2xl bg-[#111827] border border-white/5 p-5">
        <p class="text-xs uppercase tracking-wider text-slate-500">Projects</p>
        <p class="text-3xl font-extrabold text-white mt-2">{{ $stats['projects'] }}</p>
    </div>
    <div class="rounded-2xl bg-[#111827] border border-white/5 p-5">
        <p class="text-xs uppercase tracking-wider text-slate-500">Skills</p>
        <p class="text-3xl font-extrabold text-white mt-2">{{ $stats['skills'] }}</p>
    </div>
    <div class="rounded-2xl bg-[#111827] border border-white/5 p-5">
        <p class="text-xs uppercase tracking-wider text-slate-500">Sertifikat</p>
        <p class="text-3xl font-extrabold text-white mt-2">{{ $stats['certificates'] }}</p>
    </div>
    <div class="rounded-2xl bg-[#111827] border border-white/5 p-5">
        <p class="text-xs uppercase tracking-wider text-slate-500">Pengalaman</p>
        <p class="text-3xl font-extrabold text-white mt-2">{{ $stats['experiences'] }}</p>
    </div>
    <div class="rounded-2xl bg-[#111827] border border-white/5 p-5">
        <p class="text-xs uppercase tracking-wider text-slate-500">Testimoni</p>
        <p class="text-3xl font-extrabold text-white mt-2">{{ $stats['testimonials'] }}</p>
    </div>
    <div class="rounded-2xl bg-[#111827] border border-white/5 p-5">
        <p class="text-xs uppercase tracking-wider text-slate-500">Blog</p>
        <p class="text-3xl font-extrabold text-white mt-2">{{ $stats['posts'] }}</p>
    </div>
</div>

<div class="rounded-2xl bg-[#111827] border border-white/5 p-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h2 class="text-lg font-bold text-white">Aksi Cepat</h2>
        <a href="{{ route('home') }}" class="text-xs font-bold uppercase tracking-wider text-green-400 hover:underline">Lihat Website</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
        <a href="{{ route('admin.profile') }}" class="block px-4 py-3 rounded-xl bg-slate-900/60 hover:bg-green-500/10 hover:text-green-400 text-sm font-semibold transition">Kelola Profil</a>
        <a href="{{ route('admin.skills') }}" class="block px-4 py-3 rounded-xl bg-slate-900/60 hover:bg-green-500/10 hover:text-green-400 text-sm font-semibold transition">Kelola Skills</a>
        <a href="{{ route('admin.projects') }}" class="block px-4 py-3 rounded-xl bg-slate-900/60 hover:bg-green-500/10 hover:text-green-400 text-sm font-semibold transition">Tambah Proyek</a>
        <a href="{{ route('admin.certificates') }}" class="block px-4 py-3 rounded-xl bg-slate-900/60 hover:bg-green-500/10 hover:text-green-400 text-sm font-semibold transition">Tambah Sertifikat</a>
        <a href="{{ route('admin.experiences') }}" class="block px-4 py-3 rounded-xl bg-slate-900/60 hover:bg-green-500/10 hover:text-green-400 text-sm font-semibold transition">Tambah Pengalaman</a>
        <a href="{{ route('admin.posts') }}" class="block px-4 py-3 rounded-xl bg-slate-900/60 hover:bg-green-500/10 hover:text-green-400 text-sm font-semibold transition">Tulis Blog</a>
    </div>
</div>
@endsection
