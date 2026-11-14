@extends('layouts.admin')

@section('title', 'Kelola Testimoni')
@section('heading', 'Kelola Testimoni')
@section('subheading', 'Kelola testimoni dari guru pembimbing, teman, pengguna, dan tempat PLK.')

@section('content')
<div class="rounded-2xl bg-[#111827] border border-white/5 p-6 mb-6">
    <h2 class="text-sm font-bold uppercase tracking-wider text-green-400 mb-4">Tambah Testimoni</h2>
    <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @csrf
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Nama *</label>
            <input type="text" name="name" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Peran / Jabatan</label>
            <input type="text" name="role" placeholder="Guru RPL, Teman sekelas, ..." class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Kategori *</label>
            <select name="type" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                <option value="teacher">Guru Pembimbing</option>
                <option value="friend">Teman</option>
                <option value="user">Pengguna</option>
                <option value="plk">Tempat PLK</option>
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs text-slate-400 mb-1.5">Pesan *</label>
            <textarea name="message" rows="2" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none"></textarea>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Rating (1-5)</label>
            <input type="number" name="rating" min="1" max="5" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Foto (opsional)</label>
            <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-green-600 file:text-white file:text-xs file:font-bold">
        </div>
        <div class="flex items-end">
            <label class="inline-flex items-center gap-2 text-xs text-slate-300">
                <input type="checkbox" name="is_featured" value="1" class="rounded bg-slate-900 border-slate-700 text-green-600">
                Tampilkan di Beranda
            </label>
        </div>
        <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Tambah</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @forelse($testimonials as $testimonial)
        <div class="rounded-2xl bg-[#111827] border border-white/5 p-5">
            <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="flex items-center gap-3">
                    <img src="{{ $testimonial->photo_url }}" alt="" class="h-10 w-10 rounded-full object-cover">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-green-500/15 text-green-300">{{ $testimonial->type_label }}</span>
                    @if($testimonial->is_featured)
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-amber-500/15 text-amber-300">Featured</span>
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="name" value="{{ $testimonial->name }}" required placeholder="Nama" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                    <input type="text" name="role" value="{{ $testimonial->role }}" placeholder="Peran" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <select name="type" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                        <option value="teacher" {{ $testimonial->type === 'teacher' ? 'selected' : '' }}>Guru Pembimbing</option>
                        <option value="friend" {{ $testimonial->type === 'friend' ? 'selected' : '' }}>Teman</option>
                        <option value="user" {{ $testimonial->type === 'user' ? 'selected' : '' }}>Pengguna</option>
                        <option value="plk" {{ $testimonial->type === 'plk' ? 'selected' : '' }}>Tempat PLK</option>
                    </select>
                    <input type="number" name="rating" min="1" max="5" value="{{ $testimonial->rating }}" placeholder="Rating" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <textarea name="message" rows="3" required placeholder="Pesan" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ $testimonial->message }}</textarea>
                <div>
                    <label class="block text-[11px] text-slate-500 mb-1">Ganti foto (opsional)</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-[11px] text-slate-400 file:mr-2 file:px-2 file:py-1.5 file:rounded-md file:border-0 file:bg-slate-700 file:text-white file:text-[11px] file:font-bold">
                </div>
                <label class="inline-flex items-center gap-2 text-xs text-slate-300">
                    <input type="checkbox" name="is_featured" value="1" {{ $testimonial->is_featured ? 'checked' : '' }} class="rounded bg-slate-900 border-slate-700 text-green-600">
                    Tampilkan di Beranda
                </label>
                <div class="flex items-center gap-2 pt-1">
                    <button type="submit" class="px-3 py-1.5 rounded-md bg-green-600 text-white text-xs font-bold hover:bg-green-500 transition">Simpan</button>
                    <a href="{{ route('admin.testimonials.delete', $testimonial->id) }}" onclick="return confirm('Hapus testimoni ini?')" class="px-3 py-1.5 rounded-md bg-red-500/10 text-red-400 text-xs font-bold hover:bg-red-500/20 transition">Hapus</a>
                </div>
            </form>
        </div>
    @empty
        <div class="md:col-span-2 rounded-2xl bg-[#111827] border border-white/5 p-8 text-center text-slate-500">Belum ada testimoni.</div>
    @endforelse
</div>
@endsection
