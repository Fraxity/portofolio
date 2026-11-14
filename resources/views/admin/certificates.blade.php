@extends('layouts.admin')

@section('title', 'Kelola Sertifikat')
@section('heading', 'Kelola Sertifikat & Prestasi')
@section('subheading', 'Tambah dan hapus sertifikat atau prestasi beserta dokumentasinya.')

@section('content')
<div class="rounded-2xl bg-[#111827] border border-white/5 p-6 mb-6">
    <h2 class="text-sm font-bold uppercase tracking-wider text-green-400 mb-4">Tambah Sertifikat / Prestasi</h2>
    <form action="{{ route('admin.certificates.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @csrf
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Judul *</label>
            <input type="text" name="title" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Jenis *</label>
            <select name="type" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                <option value="certificate">Sertifikat</option>
                <option value="achievement">Prestasi</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Penerbit</label>
            <input type="text" name="issuer" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Tahun / Tanggal</label>
            <input type="text" name="issued_at" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Gambar Dokumentasi *</label>
            <input type="file" name="image" accept="image/*" required class="w-full text-xs text-slate-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-green-600 file:text-white file:text-xs file:font-bold">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Deskripsi</label>
            <input type="text" name="description" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Tambah</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($certificates as $certificate)
        <div class="rounded-2xl bg-[#111827] border border-white/5 overflow-hidden">
            <img src="{{ $certificate->image_url }}" alt="{{ $certificate->title }}" class="w-full h-36 object-cover">
            <form action="{{ route('admin.certificates.update', $certificate->id) }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-3">
                @csrf
                <input type="text" name="title" value="{{ $certificate->title }}" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                <div class="grid grid-cols-2 gap-2">
                    <select name="type" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                        <option value="certificate" {{ $certificate->type === 'certificate' ? 'selected' : '' }}>Sertifikat</option>
                        <option value="achievement" {{ $certificate->type === 'achievement' ? 'selected' : '' }}>Prestasi</option>
                    </select>
                    <input type="text" name="issued_at" value="{{ $certificate->issued_at }}" placeholder="Tahun" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <input type="text" name="issuer" value="{{ $certificate->issuer }}" placeholder="Penerbit" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500">
                <textarea name="description" rows="2" placeholder="Deskripsi" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ $certificate->description }}</textarea>
                <div>
                    <label class="block text-[11px] text-slate-500 mb-1">Ganti gambar (opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-[11px] text-slate-400 file:mr-2 file:px-2 file:py-1.5 file:rounded-md file:border-0 file:bg-slate-700 file:text-white file:text-[11px] file:font-bold">
                </div>
                <div class="flex items-center gap-2 pt-1">
                    <button type="submit" class="px-3 py-1.5 rounded-md bg-green-600 text-white text-xs font-bold hover:bg-green-500 transition">Simpan</button>
                    <a href="{{ route('admin.certificates.delete', $certificate->id) }}" onclick="return confirm('Hapus sertifikat ini?')" class="px-3 py-1.5 rounded-md bg-red-500/10 text-red-400 text-xs font-bold hover:bg-red-500/20 transition">Hapus</a>
                </div>
            </form>
        </div>
    @empty
        <div class="md:col-span-2 xl:col-span-3 rounded-2xl bg-[#111827] border border-white/5 p-8 text-center text-slate-500">Belum ada sertifikat atau prestasi.</div>
    @endforelse
</div>
@endsection
