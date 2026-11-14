@extends('layouts.admin')

@section('title', 'Kelola Projects')
@section('heading', 'Kelola Projects')
@section('subheading', 'Tambah proyek baru dan kelola detail proyek yang sudah ada.')

@section('content')
<div class="rounded-2xl bg-[#111827] border border-white/5 p-6 mb-6">
    <h2 class="text-sm font-bold uppercase tracking-wider text-green-400 mb-4">Tambah Proyek Baru</h2>
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Judul Proyek *</label>
                <input type="text" name="title" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Peran dalam Proyek</label>
                <input type="text" name="role" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-400 mb-1.5">Deskripsi Singkat *</label>
                <textarea name="description" rows="2" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Permasalahan yang Diselesaikan</label>
                <textarea name="problem" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Tujuan Proyek</label>
                <textarea name="goal" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Teknologi (pisahkan dengan koma)</label>
                <input type="text" name="tech_stack" placeholder="Laravel, MySQL, Tailwind" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Fitur-Fitur (satu per baris)</label>
                <textarea name="features" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Link Demo</label>
                <input type="text" name="demo_link" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Link GitHub</label>
                <input type="text" name="github_link" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Dokumentasi Proses</label>
                <textarea name="documentation" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Detail Proyek</label>
                <textarea name="detail" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Feedback Pengguna</label>
                <textarea name="user_feedback" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none"></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Upload Gambar Proyek *</label>
                <input type="file" name="image" accept="image/*" required class="w-full text-xs text-slate-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-green-600 file:text-white file:text-xs file:font-bold">
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Tambah Proyek</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($projects as $project)
        <div class="rounded-2xl bg-[#111827] border border-white/5 overflow-hidden">
            <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-40 object-cover">
            <div class="p-5">
                <h3 class="font-bold text-white">{{ $project->title }}</h3>
                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $project->description }}</p>
                <p class="text-[11px] text-slate-500 mt-2">{{ $project->tech_stack ?: 'Tanpa teknologi tercatat' }}</p>
                <div class="flex items-center gap-2 mt-4">
                    <a href="{{ route('admin.projects.edit', $project->id) }}" class="px-3 py-1.5 rounded-md bg-green-600 text-white text-xs font-bold hover:bg-green-500 transition">Edit</a>
                    <a href="{{ route('projects.show', $project) }}" target="_blank" class="px-3 py-1.5 rounded-md bg-slate-700 text-slate-200 text-xs font-bold hover:bg-slate-600 transition">Lihat</a>
                    <a href="{{ route('admin.projects.delete', $project->id) }}" onclick="return confirm('Hapus proyek ini?')" class="px-3 py-1.5 rounded-md bg-red-500/10 text-red-400 text-xs font-bold hover:bg-red-500/20 transition">Hapus</a>
                </div>
            </div>
        </div>
    @empty
        <div class="md:col-span-2 xl:col-span-3 rounded-2xl bg-[#111827] border border-white/5 p-8 text-center text-slate-500">Belum ada proyek.</div>
    @endforelse
</div>
@endsection
