@extends('layouts.admin')

@section('title', 'Kelola Profil')
@section('heading', 'Kelola Informasi Profil')
@section('subheading', 'Ubah data profil, foto, dan CV tanpa mengubah kode.')

@section('content')
<form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-2xl bg-[#111827] border border-white/5 p-6 space-y-5">
            <h2 class="text-sm font-bold uppercase tracking-wider text-green-400">Foto &amp; CV</h2>

            <div>
                <p class="text-xs text-slate-500 mb-2">Foto Profil Saat Ini</p>
                <img src="{{ $profile->photo_url }}" alt="Foto" class="w-28 h-28 rounded-2xl object-cover border-2 border-green-500/30">
                <input type="file" name="photo" accept="image/*" class="mt-3 w-full text-xs text-slate-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-green-600 file:text-white file:text-xs file:font-bold">
                <p class="text-[11px] text-slate-500 mt-1">JPG/PNG/WEBP, maks 4MB.</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-2">File CV (PDF/DOC)</p>
                @if($profile->cv_url)
                    <a href="{{ $profile->cv_url }}" target="_blank" class="text-xs font-semibold text-green-400 hover:underline">Lihat CV saat ini</a>
                @else
                    <p class="text-xs text-slate-500">Belum ada file CV.</p>
                @endif
                <input type="file" name="cv_file" accept=".pdf,.doc,.docx" class="mt-3 w-full text-xs text-slate-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-slate-700 file:text-white file:text-xs file:font-bold">
                <p class="text-[11px] text-slate-500 mt-1">PDF/DOC/DOCX, maks 8MB.</p>
            </div>
        </div>

        <div class="lg:col-span-2 rounded-2xl bg-[#111827] border border-white/5 p-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-green-400 mb-5">Data Profil</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Nama Panggilan</label>
                    <input type="text" name="nickname" value="{{ old('nickname', $profile->nickname) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Kelas</label>
                    <input type="text" name="class" value="{{ old('class', $profile->class) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Kompetensi Keahlian</label>
                    <input type="text" name="competency" value="{{ old('competency', $profile->competency) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1.5">Tagline / Personal Branding</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $profile->tagline) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1.5">Bio / Deskripsi Singkat</label>
                    <textarea name="bio" rows="4" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('bio', $profile->bio) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1.5">Ringkasan CV (khusus halaman CV Digital)</label>
                    <textarea name="cv_summary" rows="4" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('cv_summary', $profile->cv_summary) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Tempat Lahir</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place', $profile->birth_place) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $profile->birth_date?->format('Y-m-d')) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1.5">Alamat</label>
                    <input type="text" name="address" value="{{ old('address', $profile->address) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1.5">Minat &amp; Bidang Teknologi (pisahkan dengan koma)</label>
                    <textarea name="interests" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('interests', $profile->interests) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1.5">Cita-cita / Tujuan Karir</label>
                    <textarea name="career_goal" rows="3" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500 resize-none">{{ old('career_goal', $profile->career_goal) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-[#111827] border border-white/5 p-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-green-400 mb-5">Kontak &amp; Sosial Media</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">No. WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">GitHub URL</label>
                <input type="text" name="github" value="{{ old('github', $profile->github) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Instagram URL</label>
                <input type="text" name="instagram" value="{{ old('instagram', $profile->instagram) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">LinkedIn URL</label>
                <input type="text" name="linkedin" value="{{ old('linkedin', $profile->linkedin) }}" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-green-500">
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="px-6 py-3 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-500 transition">Simpan Profil</button>
    </div>
</form>
@endsection
