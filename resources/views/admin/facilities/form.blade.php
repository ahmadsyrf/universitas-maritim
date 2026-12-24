@extends('layouts.admin')

@section('title', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('heading', $facility->exists ? 'Edit Fasilitas Kampus' : 'Tambah Fasilitas Kampus')

@section('content')
    <form method="POST" action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 max-w-3xl">
        @csrf
        @if ($facility->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Fasilitas *</label>
            <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    @foreach (['simulator', 'kapal_latih', 'laboratorium', 'kampus'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $facility->category) === $cat)>{{ ucfirst(str_replace('_', ' ', $cat)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi *</label>
                <input type="text" name="location" value="{{ old('location', $facility->location) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kapasitas</label>
                <input type="text" name="capacity" value="{{ old('capacity', $facility->capacity) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Fasilitas *</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description', $facility->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Foto Fasilitas</label>
            <input type="file" name="image_file" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-slate-50">
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $facility->is_featured))>
            <span>Tampilkan di Beranda</span>
        </label>

        <div class="pt-3 border-t border-slate-100 flex gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0a2540] text-white font-bold text-sm">Simpan Fasilitas</button>
            <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
