@extends('layouts.admin')

@section('title', 'Kelola Pengalaman')
@section('heading', 'Kelola Pengalaman')
@section('subheading', 'Kelola pengalaman PLK, organisasi, dan lomba.')

@section('content')
<div class="rounded-2xl bg-[#111827] border border-white/5 p-6 mb-6">
    <h2 class="text-sm font-bold uppercase tracking-wider text-green-400 mb-4">Tambah Pengalaman</h2>
    <form action="{{ route('admin.experiences.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @csrf
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Judul *</label>
            <input type="text" name="title" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Jenis *</label>
            <select name="type" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                <option value="work">Pengalaman Kerja</option>
                <option value="plk">PLK</option>
                <option value="organization">Organisasi</option>
                <option value="competition">Lomba</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Tempat</label>
            <input type="text" name="place" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Peran / Jabatan</label>
            <input type="text" name="role" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Mulai</label>
            <input type="text" name="start_date" placeholder="2025" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Selesai</label>
            <input type="text" name="end_date" placeholder="2025 / Sekarang" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs text-slate-400 mb-1.5">Deskripsi</label>
            <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none"></textarea>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Gambar (opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-green-600 file:text-white file:text-xs file:font-bold">
        </div>
        <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Tambah</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @forelse($experiences as $experience)
        <div class="rounded-2xl bg-[#111827] border border-white/5 p-5">
            <form action="{{ route('admin.experiences.update', $experience->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider
                        {{ $experience->type === 'work' ? 'bg-indigo-500/15 text-indigo-300' : '' }}
                        {{ $experience->type === 'plk' ? 'bg-blue-500/15 text-blue-300' : '' }}
                        {{ $experience->type === 'organization' ? 'bg-green-500/15 text-green-300' : '' }}
                        {{ $experience->type === 'competition' ? 'bg-amber-500/15 text-amber-300' : '' }}">
                        {{ ['work' => 'Kerja', 'plk' => 'PLK', 'organization' => 'Organisasi', 'competition' => 'Lomba'][$experience->type] ?? $experience->type }}
                    </span>
                    @if($experience->image_url)
                        <img src="{{ $experience->image_url }}" alt="" class="h-8 w-12 object-cover rounded">
                    @endif
                </div>
                <input type="text" name="title" value="{{ $experience->title }}" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                <div class="grid grid-cols-2 gap-2">
                    <select name="type" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                        <option value="work" {{ $experience->type === 'work' ? 'selected' : '' }}>Pengalaman Kerja</option>
                        <option value="plk" {{ $experience->type === 'plk' ? 'selected' : '' }}>PLK</option>
                        <option value="organization" {{ $experience->type === 'organization' ? 'selected' : '' }}>Organisasi</option>
                        <option value="competition" {{ $experience->type === 'competition' ? 'selected' : '' }}>Lomba</option>
                    </select>
                    <input type="text" name="role" value="{{ $experience->role }}" placeholder="Peran" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <input type="text" name="place" value="{{ $experience->place }}" placeholder="Tempat" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="start_date" value="{{ $experience->start_date }}" placeholder="Mulai" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                    <input type="text" name="end_date" value="{{ $experience->end_date }}" placeholder="Selesai" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <textarea name="description" rows="2" placeholder="Deskripsi" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ $experience->description }}</textarea>
                <div>
                    <label class="block text-[11px] text-slate-500 mb-1">Ganti gambar (opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-[11px] text-slate-400 file:mr-2 file:px-2 file:py-1.5 file:rounded-md file:border-0 file:bg-slate-700 file:text-white file:text-[11px] file:font-bold">
                </div>
                <div class="flex items-center gap-2 pt-1">
                    <button type="submit" class="px-3 py-1.5 rounded-md bg-green-600 text-white text-xs font-bold hover:bg-green-500 transition">Simpan</button>
                    <a href="{{ route('admin.experiences.delete', $experience->id) }}" onclick="return confirm('Hapus pengalaman ini?')" class="px-3 py-1.5 rounded-md bg-red-500/10 text-red-400 text-xs font-bold hover:bg-red-500/20 transition">Hapus</a>
                </div>
            </form>
        </div>
    @empty
        <div class="md:col-span-2 rounded-2xl bg-[#111827] border border-white/5 p-8 text-center text-slate-500">Belum ada pengalaman.</div>
    @endforelse
</div>
@endsection
