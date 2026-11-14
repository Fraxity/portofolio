@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('heading', 'Edit Artikel')
@section('subheading', $post->title)

@section('actions')
    <a href="{{ route('admin.posts') }}" class="px-4 py-2 rounded-lg border border-slate-700 text-slate-300 text-sm font-bold hover:border-green-500 hover:text-green-400 transition">Kembali</a>
@endsection

@section('content')
<div class="rounded-2xl bg-[#111827] border border-white/5 p-6">
    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @csrf
        <div class="sm:col-span-2">
            <label class="block text-xs text-slate-400 mb-1.5">Judul *</label>
            <input type="text" name="title" value="{{ $post->title }}" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs text-slate-400 mb-1.5">Ringkasan</label>
            <input type="text" name="excerpt" value="{{ $post->excerpt }}" maxlength="300" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Tanggal Publikasi</label>
            <input type="date" name="published_at" value="{{ optional($post->published_at)->format('Y-m-d') }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Ganti Gambar (opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-slate-700 file:text-white file:text-xs file:font-bold">
        </div>
        @if($post->image_url)
            <div class="sm:col-span-2">
                <img src="{{ $post->image_url }}" alt="" class="h-40 rounded-xl object-cover border border-white/10">
            </div>
        @endif
        <div class="sm:col-span-2">
            <label class="block text-xs text-slate-400 mb-1.5">Isi Artikel *</label>
            <textarea name="content" rows="16" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">{{ $post->content }}</textarea>
        </div>
        <div class="sm:col-span-2 flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-xs text-slate-300">
                <input type="checkbox" name="is_published" value="1" {{ $post->is_published ? 'checked' : '' }} class="rounded bg-slate-900 border-slate-700 text-green-600">
                Publikasikan
            </label>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
