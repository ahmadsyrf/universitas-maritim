@extends('layouts.public')

@section('title', 'Pelatihan Bahari & Jadwal Kapal Latih — UNIMAR')

@section('content')
    <section class="bg-gradient-to-r from-[#000f22] via-[#0a2540] to-[#00476e] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-sky-200 mb-3">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a> / <span class="text-amber-400 font-semibold">Pelatihan Bahari &amp; Jadwal Kapal Latih</span>
            </nav>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Pelatihan Bahari &amp; Jadwal Kapal Latih</h1>
            <p class="text-sky-100 text-sm sm:text-base mt-2 max-w-3xl">
                Katalog resmi diklat kemaritiman, sertifikasi keselamatan pelaut STCW, serta jadwal pelayaran praktik taruna di atas armada kapal latih Universitas Maritim Nusantara.
            </p>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Filter & Search Bar --}}
            <form method="GET" action="{{ route('maritime-courses.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
                <div class="lg:col-span-5">
                    <label for="q" class="block text-xs font-bold text-slate-700 mb-1">Pencarian Program / Kapal / Rute</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}"
                           placeholder="Contoh: KN Nusantara Jaya, Makassar, BST..."
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:ring-2 focus:ring-sky-200 focus:outline-none">
                </div>
                <div class="lg:col-span-3">
                    <label for="type" class="block text-xs font-bold text-slate-700 mb-1">Jenis Kegiatan</label>
                    <select id="type" name="type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-sky-600 focus:outline-none">
                        <option value="">Semua Jenis</option>
                        <option value="kapal_latih" @selected(request('type') === 'kapal_latih')>Jadwal Kapal Latih</option>
                        <option value="pelatihan_bahari" @selected(request('type') === 'pelatihan_bahari')>Pelatihan Bahari</option>
                        <option value="sertifikasi" @selected(request('type') === 'sertifikasi')>Sertifikasi Pelaut</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                    <select id="status" name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-sky-600 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="open" @selected(request('status') === 'open')>Pendaftaran Dibuka</option>
                        <option value="upcoming" @selected(request('status') === 'upcoming')>Akan Datang</option>
                        <option value="ongoing" @selected(request('status') === 'ongoing')>Berlangsung</option>
                        <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                    </select>
                </div>
                <div class="lg:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-[#0a2540] hover:bg-sky-800 text-white text-sm font-bold transition">
                        Filter
                    </button>
                    @if (request()->hasAny(['q', 'type', 'status']))
                        <a href="{{ route('maritime-courses.index') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            {{-- Course Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($courses as $course)
                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col overflow-hidden">
                        <div class="relative h-44 bg-[#0a2540]">
                            <img src="{{ $course->imageUrl() ?? '/images/course-ship.svg' }}"
                                 alt="{{ $course->title }}"
                                 class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-xs font-bold bg-[#0a2540]/90 text-sky-200">
                                {{ $course->typeLabel() }}
                            </span>
                            @php
                                $statusClasses = match($course->status) {
                                    'open' => 'bg-emerald-500 text-white',
                                    'ongoing' => 'bg-amber-500 text-[#0a2540]',
                                    'upcoming' => 'bg-sky-600 text-white',
                                    default => 'bg-slate-600 text-white',
                                };
                            @endphp
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-bold {{ $statusClasses }}">
                                {{ $course->statusLabel() }}
                            </span>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2.5">
                                <h2 class="font-display font-bold text-lg text-[#0a2540] leading-snug">
                                    <a href="{{ route('maritime-courses.show', $course->slug) }}" class="hover:text-sky-700">
                                        {{ $course->title }}
                                    </a>
                                </h2>
                                <div class="space-y-1.5 text-xs sm:text-sm text-slate-600">
                                    @if ($course->vessel_name)
                                        <div class="font-semibold text-sky-800">🚢 {{ $course->vessel_name }}</div>
                                    @endif
                                    <div>📍 {{ $course->route_or_location }}</div>
                                    <div>📅 {{ $course->start_date->format('d M Y') }} – {{ $course->end_date->format('d M Y') }}</div>
                                    <div>👨‍✈️ {{ $course->instructor_or_captain }}</div>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100 space-y-3">
                                <div>
                                    <div class="flex justify-between text-xs font-semibold text-slate-600 mb-1">
                                        <span>Terisi {{ $course->registered_count }} dari {{ $course->quota }} kursi</span>
                                        <span>Sisa {{ $course->remainingQuota() }}</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                                        <div class="h-full rounded-full bg-sky-600" style="width: {{ $course->quotaPercentage() }}%"></div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold {{ (float) $course->fee === 0.0 ? 'text-emerald-700' : 'text-[#0a2540]' }}">
                                        {{ (float) $course->fee === 0.0 ? 'Subsidi Kampus (Gratis)' : 'Rp ' . number_format((float) $course->fee, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('maritime-courses.show', $course->slug) }}"
                                       class="px-3.5 py-2 rounded-lg bg-[#0a2540] hover:bg-sky-700 text-white text-xs font-bold transition">
                                        Detail &amp; Syarat &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                        Tidak ditemukan jadwal pelatihan bahari atau kapal latih yang sesuai filter pencarian.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $courses->links() }}
            </div>
        </div>
    </section>
@endsection
