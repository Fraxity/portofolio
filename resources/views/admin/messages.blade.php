@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('heading', 'Pesan Masuk')
@section('subheading', 'Kelola kesan dan pesan yang dikirim melalui halaman kontak.')

@section('content')
<div class="space-y-4">
    @forelse($messages as $message)
        <div class="rounded-2xl bg-[#111827] border {{ $message->is_read ? 'border-white/5' : 'border-green-500/30' }} p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-white">{{ $message->name }}</h3>
                        @if(!$message->is_read)
                            <span class="px-2 py-0.5 rounded-full bg-green-500/15 text-green-300 text-[10px] font-bold uppercase">Baru</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $message->email }} • {{ $message->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if(!$message->is_read)
                        <a href="{{ route('admin.messages.read', $message->id) }}" class="px-3 py-1.5 rounded-md bg-slate-700 text-slate-200 text-xs font-bold hover:bg-slate-600 transition">Tandai Dibaca</a>
                    @endif
                    <a href="mailto:{{ $message->email }}" class="px-3 py-1.5 rounded-md bg-green-600 text-white text-xs font-bold hover:bg-green-500 transition">Balas Email</a>
                    <a href="{{ route('admin.messages.delete', $message->id) }}" onclick="return confirm('Hapus pesan ini?')" class="px-3 py-1.5 rounded-md bg-red-500/10 text-red-400 text-xs font-bold hover:bg-red-500/20 transition">Hapus</a>
                </div>
            </div>
            <p class="text-sm text-slate-300 leading-relaxed mt-4 whitespace-pre-line">{{ $message->message }}</p>
        </div>
    @empty
        <div class="rounded-2xl bg-[#111827] border border-white/5 p-8 text-center text-slate-500">Belum ada pesan masuk.</div>
    @endforelse
</div>
@endsection
