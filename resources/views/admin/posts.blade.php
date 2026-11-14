@extends('layouts.admin')

@section('title', 'Kelola Blog')
@section('heading', 'Kelola Blog')
@section('subheading', 'Tulis artikel, catatan ngoding, dan cerita proses pembuatan proyek.')

@section('content')
<div class="rounded-2xl bg-[#111827] border border-white/5 p-6 mb-6">
    <h2 class="text-sm font-bold uppercase tracking-wider text-green-400 mb-4">Tambah Artikel</h2>
    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @csrf
        <div class="sm:col-span-2">
            <label class="block text-xs text-slate-400 mb-1.5">Judul *</label>
            <input type="text" name="title" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Tanggal Publikasi</label>
            <input type="date" name="published_at" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs text-slate-400 mb-1.5">Ringkasan</label>
            <input type="text" name="excerpt" maxlength="300" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Gambar (opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-green-600 file:text-white file:text-xs file:font-bold">
        </div>
        <div class="sm:col-span-2 lg:col-span-3">
            <label class="block text-xs text-slate-400 mb-1.5">Isi Artikel *</label>
            <textarea name="content" rows="6" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500"></textarea>
        </div>
        <div class="sm:col-span-2 lg:col-span-3 flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-xs text-slate-300">
                <input type="checkbox" name="is_published" value="1" checked class="rounded bg-slate-900 border-slate-700 text-green-600">
                Publikasikan
            </label>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Tambah</button>
        </div>
    </form>
</div>

<div class="space-y-4">
    @forelse($posts as $post)
        <div class="rounded-2xl bg-[#111827] border border-white/5 p-5 flex flex-col sm:flex-row sm:items-center gap-4">
            @if($post->image_url)
                <img src="{{ $post->image_url }}" alt="" class="h-20 w-32 object-cover rounded-xl shrink-0">
            @endif
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $post->is_published ? 'bg-green-500/15 text-green-300' : 'bg-slate-500/15 text-slate-400' }}">
                        {{ $post->is_published ? 'Published' : 'Draft' }}
                    </span>
                    <span class="text-[11px] text-slate-500">{{ optional($post->published_at)->format('d M Y') ?? $post->created_at->format('d M Y') }}</span>
                </div>
                <h3 class="text-base font-bold text-white mt-1 truncate">{{ $post->title }}</h3>
                <p class="text-xs text-slate-500 truncate">{{ $post->excerpt ?: \Illuminate\Support\Str::limit($post->content, 100) }}</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-md bg-slate-700 text-white text-xs font-bold hover:bg-slate-600 transition">Lihat</a>
                <a href="{{ route('admin.posts.edit', $post->id) }}" class="px-3 py-1.5 rounded-md bg-green-600 text-white text-xs font-bold hover:bg-green-500 transition">Edit</a>
                <a href="{{ route('admin.posts.delete', $post->id) }}" onclick="return confirm('Hapus artikel ini?')" class="px-3 py-1.5 rounded-md bg-red-500/10 text-red-400 text-xs font-bold hover:bg-red-500/20 transition">Hapus</a>
            </div>
        </div>
    @empty
        <div class="rounded-2xl bg-[#111827] border border-white/5 p-8 text-center text-slate-500">Belum ada artikel.</div>
    @endforelse
</div>
@endsection
