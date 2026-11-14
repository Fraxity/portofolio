@extends('layouts.admin')

@section('title', 'Edit Proyek')
@section('heading', 'Edit Proyek')
@section('subheading', $project->title)

@section('actions')
    <a href="{{ route('admin.projects') }}" class="px-4 py-2 rounded-lg border border-slate-700 text-sm font-semibold text-slate-300 hover:border-green-500 hover:text-green-400 transition">Kembali</a>
@endsection

@section('content')
<form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <div class="rounded-2xl bg-[#111827] border border-white/5 p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="space-y-3">
                <p class="text-xs text-slate-500">Gambar Saat Ini</p>
                <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-44 object-cover rounded-xl border border-white/10">
                <label class="block text-xs text-slate-400">Ganti Gambar (opsional)</label>
                <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-slate-700 file:text-white file:text-xs file:font-bold">
            </div>

            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Judul Proyek *</label>
                    <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Peran dalam Proyek</label>
                    <input type="text" name="role" value="{{ old('role', $project->role) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1.5">Deskripsi Singkat *</label>
                    <textarea name="description" rows="2" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('description', $project->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Permasalahan yang Diselesaikan</label>
                    <textarea name="problem" rows="3" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('problem', $project->problem) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Tujuan Proyek</label>
                    <textarea name="goal" rows="3" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('goal', $project->goal) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Teknologi (pisahkan dengan koma)</label>
                    <input type="text" name="tech_stack" value="{{ old('tech_stack', $project->tech_stack) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Link Demo</label>
                    <input type="text" name="demo_link" value="{{ old('demo_link', $project->demo_link) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1.5">Fitur-Fitur (satu per baris)</label>
                    <textarea name="features" rows="3" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('features', $project->features) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Link GitHub</label>
                    <input type="text" name="github_link" value="{{ old('github_link', $project->github_link) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Feedback Pengguna</label>
                    <textarea name="user_feedback" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('user_feedback', $project->user_feedback) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Dokumentasi Proses Pekerjaan</label>
                    <textarea name="documentation" rows="3" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('documentation', $project->documentation) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Detail Proyek</label>
                    <textarea name="detail" rows="3" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('detail', $project->detail) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="px-6 py-3 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Simpan Perubahan</button>
    </div>
</form>
@endsection
