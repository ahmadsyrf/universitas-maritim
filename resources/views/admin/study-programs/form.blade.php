@extends('layouts.admin')

@section('title', $program->exists ? 'Edit Prodi' : 'Tambah Prodi')
@section('heading', $program->exists ? 'Edit Program Studi' : 'Tambah Program Studi')

@section('content')
    <form method="POST" action="{{ $program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 max-w-3xl">
        @csrf
        @if ($program->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Program Studi *</label>
                <input type="text" name="name" value="{{ old('name', $program->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Prodi *</label>
                <input type="text" name="code" value="{{ old('code', $program->code) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jenjang *</label>
                <select name="degree_level" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    @foreach (['D3', 'D4', 'S1', 'S2'] as $lvl)
                        <option value="{{ $lvl }}" @selected(old('degree_level', $program->degree_level) === $lvl)>{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Akreditasi *</label>
                <input type="text" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ketua Program Studi *</label>
                <input type="text" name="head_of_program" value="{{ old('head_of_program', $program->head_of_program) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Program Studi *</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description', $program->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Prospek Karier Lulusan</label>
            <textarea name="career_prospects" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('career_prospects', $program->career_prospects) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Ilustrasi Prodi</label>
            <input type="file" name="image_file" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-slate-50">
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active))>
            <span>Program Studi Aktif</span>
        </label>

        <div class="pt-3 border-t border-slate-100 flex gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0a2540] text-white font-bold text-sm">Simpan Prodi</button>
            <a href="{{ route('admin.study-programs.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
