@extends('layouts.public')

@section('title', $announcement->title . ' — Pengumuman UNIMAR')

@section('content')
    <section class="bg-[#0a2540] text-white py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-sky-200 mb-3">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a> /
                <a href="{{ route('announcements.index') }}" class="hover:underline">Pengumuman</a> /
                <span class="text-amber-400">Detail</span>
            </nav>
            <span class="px-3 py-1 rounded-full bg-amber-500 text-[#0a2540] text-xs font-bold uppercase">{{ $announcement->priorityLabel() }}</span>
            <h1 class="font-display font-extrabold text-2xl sm:text-4xl mt-3">{{ $announcement->title }}</h1>
            <p class="text-xs text-sky-200 mt-2">Tanggal Terbit: {{ $announcement->published_at->format('d M Y') }}</p>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $announcement->content }}</div>
                @if ($announcement->attachment_url)
                    <a href="{{ $announcement->attachment_url }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-sky-600 text-white text-sm font-bold">
                        Unduh Lampiran Resmi
                    </a>
                @endif
            </div>
        </div>
    </section>
@endsection
