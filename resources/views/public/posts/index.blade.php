@extends('layouts.public')

@section('title', 'Berita Kampus — Universitas Maritim Nusantara')

@section('content')
    <section class="bg-[#0a2540] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs uppercase tracking-wider text-amber-400 font-bold mb-2">Warta &amp; Liputan</p>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Berita Kampus UNIMAR</h1>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <form method="GET" action="{{ route('posts.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..."
                       class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:outline-none">
                <select name="category" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    <option value="">Semua Kategori</option>
                    <option value="kemaritiman" @selected(request('category') === 'kemaritiman')>Kemaritiman</option>
                    <option value="akademik" @selected(request('category') === 'akademik')>Akademik</option>
                    <option value="riset" @selected(request('category') === 'riset')>Riset Kelautan</option>
                    <option value="kemahasiswaan" @selected(request('category') === 'kemahasiswaan')>Kemahasiswaan</option>
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0a2540] text-white text-sm font-bold">Cari</button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($posts as $post)
                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                        <img src="{{ $post->imageUrl() ?? '/images/course-ship.svg' }}" alt="{{ $post->title }}" class="w-full h-44 object-cover bg-[#0a2540]">
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <span class="px-2 py-0.5 rounded bg-sky-100 text-sky-800 font-bold uppercase">{{ $post->category }}</span>
                                    <span>{{ optional($post->published_at)->format('d M Y') ?? $post->created_at->format('d M Y') }}</span>
                                </div>
                                <h2 class="font-display font-bold text-lg text-[#0a2540]">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-sky-700">{{ $post->title }}</a>
                                </h2>
                                <p class="text-sm text-slate-600 line-clamp-3">{{ $post->excerpt }}</p>
                            </div>
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-xs font-bold text-sky-700 hover:text-sky-900">Baca Artikel &rarr;</a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-10 text-slate-500">Belum ada berita ditemukan.</div>
                @endforelse
            </div>

            <div>{{ $posts->links() }}</div>
        </div>
    </section>
@endsection
