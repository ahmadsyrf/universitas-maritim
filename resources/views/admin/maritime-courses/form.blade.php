@extends('layouts.admin')

@section('title', $course->exists ? 'Edit Pelatihan / Kapal Latih' : 'Tambah Pelatihan / Kapal Latih')
@section('heading', $course->exists ? 'Edit Pelatihan Bahari & Jadwal Kapal Latih' : 'Tambah Pelatihan Bahari & Jadwal Kapal Latih')

@section('content')
    <form method="POST"
          action="{{ $course->exists ? route('admin.maritime-courses.update', $course) : route('admin.maritime-courses.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5 max-w-4xl">
        @csrf
        @if ($course->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Pelatihan / Agenda Pelayaran *</label>
                <input type="text" name="title" value="{{ old('title', $course->title) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Slug URL (Kosongkan untuk otomatis unik)</label>
                <input type="text" name="slug" value="{{ old('slug', $course->slug) }}"
                       placeholder="otomatis-dari-judul"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kegiatan *</label>
                <select name="course_type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    <option value="kapal_latih" @selected(old('course_type', $course->course_type) === 'kapal_latih')>Jadwal Kapal Latih</option>
                    <option value="pelatihan_bahari" @selected(old('course_type', $course->course_type) === 'pelatihan_bahari')>Pelatihan Bahari</option>
                    <option value="sertifikasi" @selected(old('course_type', $course->course_type) === 'sertifikasi')>Sertifikasi Pelaut</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Armada Kapal Latih / Simulator</label>
                <input type="text" name="vessel_name" value="{{ old('vessel_name', $course->vessel_name) }}"
                       placeholder="Contoh: KN Nusantara Jaya"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Rute Pelayaran / Lokasi Latihan *</label>
                <input type="text" name="route_or_location" value="{{ old('route_or_location', $course->route_or_location) }}" required
                       placeholder="Contoh: Banjarmasin - Makassar - Surabaya"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nakhoda / Instruktur Utama *</label>
                <input type="text" name="instructor_or_captain" value="{{ old('instructor_or_captain', $course->instructor_or_captain) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Pendaftaran / Pelayaran *</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    <option value="open" @selected(old('status', $course->status) === 'open')>Pendaftaran Dibuka</option>
                    <option value="upcoming" @selected(old('status', $course->status) === 'upcoming')>Akan Datang</option>
                    <option value="ongoing" @selected(old('status', $course->status) === 'ongoing')>Sedang Berlangsung</option>
                    <option value="completed" @selected(old('status', $course->status) === 'completed')>Selesai</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai / Lepas Sauh *</label>
                <input type="date" name="start_date" value="{{ old('start_date', optional($course->start_date)->format('Y-m-d')) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai / Sandar *</label>
                <input type="date" name="end_date" value="{{ old('end_date', optional($course->end_date)->format('Y-m-d')) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kuota Maksimal Peserta *</label>
                <input type="number" name="quota" min="1" value="{{ old('quota', $course->quota) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Peserta Terdaftar</label>
                <input type="number" name="registered_count" min="0" value="{{ old('registered_count', $course->registered_count) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Biaya Pelatihan (Rp, isi 0 jika gratis)</label>
                <input type="number" step="0.01" min="0" name="fee" value="{{ old('fee', $course->fee) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Unggah Gambar / Poster (JPG/PNG/WebP, maks 2MB)</label>
                <input type="file" name="image_file" accept="image/*"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-slate-50">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lengkap Kegiatan *</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description', $course->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Persyaratan Peserta</label>
            <textarea name="requirements" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('requirements', $course->requirements) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $course->is_published)) class="rounded border-slate-300">
            <span>Tampilkan di Portal Publik</span>
        </label>

        <div class="pt-3 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0a2540] hover:bg-sky-800 text-white font-bold text-sm transition">
                Simpan Data
            </button>
            <a href="{{ route('admin.maritime-courses.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">
                Batal
            </a>
        </div>
    </form>
@endsection
