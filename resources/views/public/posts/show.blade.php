@extends('layouts.public')

@section('title', $post->title . ' — Berita UNIMAR')

@section('content')
    <section class="bg-[#0a2540] text-white py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-sky-200 mb-3">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a> /
                <a href="{{ route('posts.index') }}" class="hover:underline">Berita</a> /
                <span class="text-amber-400">Artikel</span>
            </nav>
            <span class="px-2.5 py-1 rounded bg-sky-600 text-xs font-bold uppercase">{{ $post->category }}</span>
            <h1 class="font-display font-extrabold text-2xl sm:text-4xl mt-3 leading-tight">{{ $post->title }}</h1>
            <p class="text-xs text-sky-200 mt-3">
                Dipublikasikan {{ optional($post->published_at)->format('d M Y') ?? $post->created_at->format('d M Y') }}
                @if ($post->author) • Oleh {{ $post->author->name }} @endif
            </p>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <img src="{{ $post->imageUrl() ?? '/images/course-ship.svg' }}" alt="{{ $post->title }}" class="w-full max-h-96 object-cover bg-[#0a2540]">
                <div class="p-6 sm:p-8 text-slate-700 leading-relaxed whitespace-pre-line text-sm sm:text-base">{{ $post->content }}</div>
            </article>

            @if ($recentPosts->isNotEmpty())
                <div>
                    <h2 class="font-display font-bold text-lg text-[#0a2540] mb-4">Berita Terkait Lainnya</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ($recentPosts as $item)
                            <a href="{{ route('posts.show', $item->slug) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:shadow-sm transition">
                                <span class="text-xs font-bold uppercase text-sky-700">{{ $item->category }}</span>
                                <h3 class="font-semibold text-sm text-[#0a2540] mt-1 line-clamp-2">{{ $item->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
