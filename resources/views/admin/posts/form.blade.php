@extends('layouts.admin')

@section('title', $post->exists ? 'Edit Berita' : 'Tulis Berita')
@section('heading', $post->exists ? 'Edit Berita Kampus' : 'Tulis Berita Kampus Baru')

@section('content')
    <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 max-w-4xl">
        @csrf
        @if ($post->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita *</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    @foreach (['kemaritiman', 'akademik', 'riset', 'kemahasiswaan'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $post->category) === $cat)>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Thumbnail</label>
                <input type="file" name="thumbnail_file" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-slate-50">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat (Excerpt)</label>
            <textarea name="excerpt" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Isi Artikel Lengkap *</label>
            <textarea name="content" rows="6" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('content', $post->content) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))>
            <span>Publikasikan sekarang</span>
        </label>

        <div class="pt-3 border-t border-slate-100 flex gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0a2540] text-white font-bold text-sm">Simpan Berita</button>
            <a href="{{ route('admin.posts.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
