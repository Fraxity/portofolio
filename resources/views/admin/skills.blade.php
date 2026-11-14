@extends('layouts.admin')

@section('title', 'Kelola Skills')
@section('heading', 'Kelola Skills')
@section('subheading', 'Tambah, ubah, atau hapus hard skill dan soft skill beserta persentasenya.')

@section('content')
<div class="rounded-2xl bg-[#111827] border border-white/5 p-6 mb-6">
    <h2 class="text-sm font-bold uppercase tracking-wider text-green-400 mb-4">Tambah Skill Baru</h2>
    <form action="{{ route('admin.skills.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        @csrf
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Nama Skill</label>
            <input type="text" name="name" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Kategori</label>
            <select name="category" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                <option value="Frontend">Frontend</option>
                <option value="Backend">Backend</option>
                <option value="UI/UX">UI/UX</option>
                <option value="Language">Language</option>
                <option value="Tools">Tools</option>
                <option value="Framework">Framework</option>
                <option value="Soft Skill">Soft Skill</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Tipe</label>
            <select name="type" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                <option value="hard">Hard Skill</option>
                <option value="soft">Soft Skill</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Persentase (%)</label>
            <input type="number" name="percentage" min="0" max="100" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Tambah</button>
    </form>
</div>

<div class="rounded-2xl bg-[#111827] border border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-900/60 text-green-400">
                <tr>
                    <th class="text-left px-4 py-3 font-bold">Nama Skill</th>
                    <th class="text-left px-4 py-3 font-bold">Kategori</th>
                    <th class="text-left px-4 py-3 font-bold">Tipe</th>
                    <th class="text-left px-4 py-3 font-bold">Persentase</th>
                    <th class="text-left px-4 py-3 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($skills as $skill)
                    <tr>
                        <form action="{{ route('admin.skills.update', $skill->id) }}" method="POST">
                            @csrf
                            <td class="px-4 py-3">
                                <input type="text" name="name" value="{{ $skill->name }}" required class="w-full px-2.5 py-1.5 rounded-md bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                            </td>
                            <td class="px-4 py-3">
                                <select name="category" class="w-full px-2.5 py-1.5 rounded-md bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                                    @foreach(['Frontend', 'Backend', 'UI/UX', 'Language', 'Tools', 'Framework', 'Soft Skill'] as $category)
                                        <option value="{{ $category }}" {{ $skill->category === $category ? 'selected' : '' }}>{{ $category }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-3">
                                <select name="type" class="w-full px-2.5 py-1.5 rounded-md bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                                    <option value="hard" {{ $skill->type === 'hard' ? 'selected' : '' }}>Hard</option>
                                    <option value="soft" {{ $skill->type === 'soft' ? 'selected' : '' }}>Soft</option>
                                </select>
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" name="percentage" min="0" max="100" value="{{ $skill->percentage }}" required class="w-24 px-2.5 py-1.5 rounded-md bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <button type="submit" class="px-3 py-1.5 rounded-md bg-green-600 text-white text-xs font-bold hover:bg-green-500 transition">Simpan</button>
                                    <a href="{{ route('admin.skills.delete', $skill->id) }}" onclick="return confirm('Hapus skill ini?')" class="px-3 py-1.5 rounded-md bg-red-500/10 text-red-400 text-xs font-bold hover:bg-red-500/20 transition">Hapus</a>
                                </div>
                            </td>
                        </form>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada skill.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
