@extends('layouts.public')

@section('title', 'Pengumuman Resmi — Universitas Maritim Nusantara')

@section('content')
    <section class="bg-[#0a2540] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs uppercase tracking-wider text-amber-400 font-bold mb-2">Informasi Resmi Sivitas</p>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Pengumuman Akademik &amp; Pelayaran</h1>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @forelse ($announcements as $item)
                <article class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        @php
                            $badge = match($item->priority) {
                                'mendesak' => 'bg-red-100 text-red-800',
                                'penting' => 'bg-amber-100 text-amber-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $badge }}">{{ $item->priorityLabel() }}</span>
                        <span class="text-xs text-slate-500">Terbit: {{ $item->published_at->format('d M Y') }}</span>
                    </div>
                    <h2 class="font-display font-bold text-xl text-[#0a2540]">
                        <a href="{{ route('announcements.show', $item->slug) }}" class="hover:text-sky-700">{{ $item->title }}</a>
                    </h2>
                    <p class="text-sm text-slate-600 line-clamp-2">{{ $item->content }}</p>
                    <div class="pt-2">
                        <a href="{{ route('announcements.show', $item->slug) }}" class="text-xs font-bold text-sky-700 hover:text-sky-900">Detail Pengumuman &rarr;</a>
                    </div>
                </article>
            @empty
                <div class="text-center py-10 text-slate-500">Belum ada pengumuman aktif.</div>
            @endforelse

            <div>{{ $announcements->links() }}</div>
        </div>
    </section>
@endsection
