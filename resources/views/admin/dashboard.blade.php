@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('heading', 'Ringkasan Portal Universitas Maritim Nusantara')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Pelatihan &amp; Kapal Latih</div>
            <div class="font-display font-extrabold text-3xl text-[#0a2540] mt-1">{{ $metrics['courses_total'] }}</div>
            <div class="text-xs text-emerald-600 font-semibold mt-1">{{ $metrics['courses_open'] }} pendaftaran dibuka</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Berita Kampus</div>
            <div class="font-display font-extrabold text-3xl text-[#0a2540] mt-1">{{ $metrics['posts_total'] }}</div>
            <div class="text-xs text-sky-700 font-semibold mt-1">Artikel terpublikasi</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Pengumuman Resmi</div>
            <div class="font-display font-extrabold text-3xl text-[#0a2540] mt-1">{{ $metrics['announcements_total'] }}</div>
            <div class="text-xs text-amber-600 font-semibold mt-1">Informasi sivitas</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Prodi &amp; Fasilitas</div>
            <div class="font-display font-extrabold text-3xl text-[#0a2540] mt-1">{{ $metrics['programs_total'] }} / {{ $metrics['facilities_total'] }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $metrics['users_total'] }} pengelola terdaftar</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-display font-bold text-base text-[#0a2540]">Pelatihan Bahari &amp; Jadwal Kapal Latih Terbaru</h2>
                <a href="{{ route('admin.maritime-courses.index') }}" class="text-xs font-bold text-sky-700 hover:text-sky-900">Kelola Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($recentCourses as $course)
                    <div class="p-4 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <div class="font-semibold text-sm text-[#0a2540] truncate">{{ $course->title }}</div>
                            <div class="text-xs text-slate-500">{{ $course->vessel_name ?? $course->typeLabel() }} • {{ $course->start_date->format('d M Y') }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 shrink-0">{{ $course->statusLabel() }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-display font-bold text-base text-[#0a2540]">Berita Terbaru</h2>
                <a href="{{ route('admin.posts.index') }}" class="text-xs font-bold text-sky-700 hover:text-sky-900">Kelola Berita &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($recentPosts as $post)
                    <div class="p-4">
                        <div class="font-semibold text-sm text-[#0a2540] line-clamp-1">{{ $post->title }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ strtoupper($post->category) }} • {{ $post->created_at->format('d M Y') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
