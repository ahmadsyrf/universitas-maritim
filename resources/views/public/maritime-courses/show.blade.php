@extends('layouts.public')

@section('title', $course->title . ' — Pelatihan Bahari UNIMAR')

@section('content')
    <section class="bg-[#0a2540] text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-sky-200 mb-3">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a> /
                <a href="{{ route('maritime-courses.index') }}" class="hover:underline">Pelatihan &amp; Kapal Latih</a> /
                <span class="text-amber-400">{{ $course->title }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-md bg-sky-700 text-white text-xs font-bold">{{ $course->typeLabel() }}</span>
                <span class="px-3 py-1 rounded-full bg-amber-500 text-[#0a2540] text-xs font-bold">{{ $course->statusLabel() }}</span>
            </div>
            <h1 class="font-display font-extrabold text-2xl sm:text-4xl max-w-4xl leading-tight">{{ $course->title }}</h1>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                    <img src="{{ $course->imageUrl() ?? '/images/course-ship.svg' }}"
                         alt="{{ $course->title }}"
                         class="w-full max-h-96 object-cover bg-[#0a2540]">
                    <div class="p-6 sm:p-8 space-y-6">
                        <div>
                            <h2 class="font-display font-bold text-xl text-[#0a2540] mb-3">Deskripsi Kegiatan &amp; Materi Praktik</h2>
                            <div class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $course->description }}</div>
                        </div>

                        @if ($course->requirements)
                            <div class="p-5 rounded-xl bg-amber-50 border border-amber-200">
                                <h3 class="font-display font-bold text-base text-amber-950 mb-2">Persyaratan Peserta / Taruna</h3>
                                <p class="text-sm text-amber-900 leading-relaxed whitespace-pre-line">{{ $course->requirements }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                    <h2 class="font-display font-bold text-lg text-[#0a2540] border-b border-slate-100 pb-3">Spesifikasi Pelayaran / Diklat</h2>

                    <dl class="space-y-3 text-sm">
                        @if ($course->vessel_name)
                            <div>
                                <dt class="text-xs text-slate-500">Armada Kapal / Fasilitas</dt>
                                <dd class="font-bold text-sky-800">{{ $course->vessel_name }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-xs text-slate-500">Rute Pelayaran / Lokasi</dt>
                            <dd class="font-semibold text-slate-800">{{ $course->route_or_location }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Nakhoda / Instruktur Utama</dt>
                            <dd class="font-semibold text-slate-800">{{ $course->instructor_or_captain }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Jadwal Pelaksanaan</dt>
                            <dd class="font-semibold text-slate-800">{{ $course->start_date->format('d M Y') }} s/d {{ $course->end_date->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Biaya Program</dt>
                            <dd class="font-bold text-emerald-700 text-base">
                                {{ (float) $course->fee === 0.0 ? 'Gratis / Beasiswa Taruna' : 'Rp ' . number_format((float) $course->fee, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>

                    <div class="pt-3 border-t border-slate-100">
                        <div class="flex justify-between text-xs font-bold text-slate-600 mb-1.5">
                            <span>Kuota Terdaftar: {{ $course->registered_count }}/{{ $course->quota }}</span>
                            <span>Sisa {{ $course->remainingQuota() }} Kursi</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-200 overflow-hidden">
                            <div class="h-full rounded-full bg-sky-600" style="width: {{ $course->quotaPercentage() }}%"></div>
                        </div>
                    </div>

                    <a href="{{ route('maritime-courses.index') }}"
                       class="block w-full text-center px-4 py-3 rounded-xl bg-[#0a2540] hover:bg-sky-800 text-white font-bold text-sm transition">
                        &larr; Kembali ke Daftar Jadwal
                    </a>
                </div>

                @if ($relatedCourses->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
                        <h3 class="font-display font-bold text-base text-[#0a2540]">Jadwal Bahari Lainnya</h3>
                        @foreach ($relatedCourses as $rel)
                            <a href="{{ route('maritime-courses.show', $rel->slug) }}" class="block p-3 rounded-xl bg-slate-50 hover:bg-sky-50 border border-slate-100 transition">
                                <div class="text-xs font-bold text-sky-700">{{ $rel->typeLabel() }}</div>
                                <div class="font-semibold text-sm text-[#0a2540] mt-0.5">{{ $rel->title }}</div>
                                <div class="text-xs text-slate-500 mt-1">{{ $rel->start_date->format('d M Y') }}</div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
