@extends('layouts.admin')

@section('title', $announcement->exists ? 'Edit Pengumuman' : 'Buat Pengumuman')
@section('heading', $announcement->exists ? 'Edit Pengumuman' : 'Buat Pengumuman Baru')

@section('content')
    <form method="POST" action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
          class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 max-w-3xl">
        @csrf
        @if ($announcement->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Pengumuman *</label>
            <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Prioritas *</label>
                <select name="priority" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    <option value="normal" @selected(old('priority', $announcement->priority) === 'normal')>Normal</option>
                    <option value="penting" @selected(old('priority', $announcement->priority) === 'penting')>Penting</option>
                    <option value="mendesak" @selected(old('priority', $announcement->priority) === 'mendesak')>Mendesak</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Terbit *</label>
                <input type="date" name="published_at" value="{{ old('published_at', optional($announcement->published_at)->format('Y-m-d')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Berlaku Sampai</label>
                <input type="date" name="expires_at" value="{{ old('expires_at', optional($announcement->expires_at)->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Isi Pengumuman *</label>
            <textarea name="content" rows="5" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('content', $announcement->content) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $announcement->is_active))>
            <span>Tampilkan sebagai pengumuman aktif</span>
        </label>

        <div class="pt-3 border-t border-slate-100 flex gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0a2540] text-white font-bold text-sm">Simpan Pengumuman</button>
            <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
