@extends('layouts.public')

@section('title', 'UNIMAR — Universitas Maritim Nusantara | Kampus Kepelautan & Sains Kelautan')

@section('content')
    {{-- 1. HERO SECTION --}}
    <section class="relative bg-gradient-to-br from-[#000f22] via-[#0a2540] to-[#00476e] text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sky-500/20 border border-sky-400/30 text-sky-200 text-xs sm:text-sm font-semibold">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        Terakreditasi Unggul &amp; Berstandar IMO STCW Internasional
                    </div>

                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl leading-tight tracking-tight">
                        Mencetak Pemimpin &amp; Inovator <span class="text-amber-400">Kemaritiman Nusantara</span>
                    </h1>

                    <p class="text-slate-200 text-base sm:text-lg leading-relaxed max-w-2xl">
                        Universitas Maritim Nusantara (UNIMAR) mengintegrasikan pendidikan akademik dan vokasi kepelautan, rekayasa perkapalan, simulator anjungan 360°, serta pelayaran langsung bersama Armada Kapal Latih.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3.5 pt-1">
                        <a href="{{ route('maritime-courses.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#0a2540] font-bold text-sm sm:text-base shadow-lg transition min-h-[46px]">
                            Jadwal Kapal Latih &amp; Pelatihan
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('study-programs.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm sm:text-base transition min-h-[46px]">
                            Jelajahi Program Studi
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl overflow-hidden border border-sky-400/30 shadow-2xl bg-[#071b30]">
                        <img src="/images/kapal-latih-nusantara.jpg" alt="Kapal Latih KN Nusantara Jaya UNIMAR" class="w-full h-64 sm:h-72 object-cover">
                        <div class="p-4 bg-[#071b30]/95 border-t border-white/10 flex items-center justify-between gap-3 text-xs sm:text-sm">
                            <div>
                                <span class="text-amber-400 font-bold block">Armada Aktif: KN Nusantara Jaya</span>
                                <span class="text-slate-300">Rute Praktik: Banjarmasin – Makassar – Surabaya</span>
                            </div>
                            <a href="{{ route('maritime-courses.index', ['type' => 'kapal_latih']) }}" class="px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold shrink-0">
                                Cek Rute
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Stats Strip --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 mt-10 pt-8 border-t border-white/15">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-amber-400">{{ $stats['programs'] }}+</div>
                    <div class="text-xs sm:text-sm text-slate-200 mt-0.5">Program Studi Kemaritiman</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-sky-300">{{ $stats['vessels'] }} Armada</div>
                    <div class="text-xs sm:text-sm text-slate-200 mt-0.5">Kapal Latih Samudra &amp; Riset</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-emerald-300">{{ $stats['courses'] }}+</div>
                    <div class="text-xs sm:text-sm text-slate-200 mt-0.5">Program Pelatihan &amp; Pelayaran</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-white">94%</div>
                    <div class="text-xs sm:text-sm text-slate-200 mt-0.5">Serapan Lulusan Industri Pelayaran</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SAMBUTAN REKTOR & VISI MISI --}}
    <section class="py-14 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-4">
                    <div class="max-w-xs mx-auto rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-[#0a2540]">
                        <img src="/images/rector-portrait.jpg" alt="Rektor Universitas Maritim Nusantara" class="w-full h-80 object-cover object-top">
                        <div class="px-4 py-3 bg-[#0a2540] text-center border-t border-amber-500/40">
                            <div class="text-xs font-bold text-amber-400">REKTOR UNIMAR</div>
                            <div class="text-xs font-semibold text-white mt-0.5">Prof. Dr. Ir. H. Samudra Wijaya, M.Mar.E.</div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-8 space-y-5">
                    <span class="inline-block px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold uppercase tracking-wider">
                        Sambutan Rektor &amp; Arah Strategis
                    </span>
                    <h2 class="font-display font-bold text-2xl sm:text-3xl text-[#0a2540]">
                        Membangun Kedaulatan Bahari Melalui Sains, Kepelautan, dan Karakter Samudra
                    </h2>
                    <blockquote class="text-slate-600 text-sm sm:text-base leading-relaxed border-l-4 border-amber-500 pl-4 italic">
                        "Sebagai negara kepulauan terbesar, masa depan Indonesia berada di laut. Di UNIMAR, setiap mahasiswa dan taruna tidak hanya menguasai teori di ruang kelas, tetapi ditempa langsung di anjungan kapal latih, laboratorium oseanografi, dan jaringan pelabuhan nusantara."
                    </blockquote>
                    <div class="text-sm font-bold text-[#0a2540]">
                        Prof. Dr. Ir. H. Samudra Wijaya, M.Mar.E. <span class="font-normal text-slate-500">— Rektor Universitas Maritim Nusantara</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="font-display font-bold text-sm text-[#0a2540] mb-1">Visi 2035</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Menjadi universitas maritim berkelas dunia yang unggul dalam teknologi kepelautan, perkapalan, dan keberlanjutan laut tropis.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="font-display font-bold text-sm text-[#0a2540] mb-1">Misi Pendidikan</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Menyelenggarakan pendidikan akademik, vokasi, serta pelatihan bahari berstandar kompetensi global IMO STCW.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="font-display font-bold text-sm text-[#0a2540] mb-1">Misi Riset &amp; Armada</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Mengembangkan riset terapan kelautan dan pelayaran bakti pesisir melalui armada kapal latih kampus.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. MODUL KHUSUS: PELATIHAN BAHARI & JADWAL KAPAL LATIH --}}
    <section class="py-16 bg-slate-50" x-data="{ activeTab: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase tracking-wider mb-2">
                        Modul Unggulan UNIMAR
                    </span>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-[#0a2540]">
                        Pelatihan Bahari &amp; Jadwal Kapal Latih
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base mt-1">
                        Informasi resmi agenda pelayaran kapal latih taruna, diklat simulator, dan sertifikasi keselamatan pelaut.
                    </p>
                </div>
                <a href="{{ route('maritime-courses.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0a2540] hover:bg-sky-800 text-white text-sm font-semibold transition self-start md:self-auto">
                    Lihat Semua Jadwal &rarr;
                </a>
            </div>

            {{-- Info Armada Kapal Latih Aktif Strip (Stitch Revisi 1) --}}
            <div class="mb-8 rounded-2xl bg-gradient-to-r from-[#0a2540] to-[#00476e] text-white p-5 shadow-md flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-500 text-[#0a2540] flex items-center justify-center font-extrabold text-lg shrink-0">
                        KN
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wider text-amber-300 font-bold">Info Armada Kapal Latih Aktif</div>
                        <div class="font-display font-bold text-base sm:text-lg">KN Nusantara Jaya (52m) &amp; KM Samudra Bakti (38m)</div>
                        <div class="text-xs sm:text-sm text-sky-100">Kapasitas 60 Taruna • Rute Aktif: Alur Laut Kepulauan Indonesia (ALKI II) &amp; Laut Jawa</div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="activeTab = 'all'"
                            :class="activeTab === 'all' ? 'bg-amber-500 text-[#0a2540] font-bold' : 'bg-white/10 text-white hover:bg-white/20'"
                            class="px-3.5 py-2 rounded-lg text-xs sm:text-sm transition">
                        Semua
                    </button>
                    <button type="button" @click="activeTab = 'kapal_latih'"
                            :class="activeTab === 'kapal_latih' ? 'bg-amber-500 text-[#0a2540] font-bold' : 'bg-white/10 text-white hover:bg-white/20'"
                            class="px-3.5 py-2 rounded-lg text-xs sm:text-sm transition">
                        Jadwal Kapal Latih
                    </button>
                    <button type="button" @click="activeTab = 'pelatihan_bahari'"
                            :class="activeTab === 'pelatihan_bahari' ? 'bg-amber-500 text-[#0a2540] font-bold' : 'bg-white/10 text-white hover:bg-white/20'"
                            class="px-3.5 py-2 rounded-lg text-xs sm:text-sm transition">
                        Pelatihan Bahari
                    </button>
                    <button type="button" @click="activeTab = 'sertifikasi'"
                            :class="activeTab === 'sertifikasi' ? 'bg-amber-500 text-[#0a2540] font-bold' : 'bg-white/10 text-white hover:bg-white/20'"
                            class="px-3.5 py-2 rounded-lg text-xs sm:text-sm transition">
                        Sertifikasi Pelaut
                    </button>
                </div>
            </div>

            {{-- Maritime Courses Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($featuredCourses as $course)
                    <article x-show="activeTab === 'all' || activeTab === '{{ $course->course_type }}'"
                             x-transition
                             class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col overflow-hidden">
                        <div class="relative h-44 bg-[#0a2540] overflow-hidden">
                            <img src="{{ $course->imageUrl() ?? '/images/course-ship.svg' }}"
                                 alt="{{ $course->title }}"
                                 class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-[#0a2540]/90 text-sky-200 backdrop-blur-sm">
                                    {{ $course->typeLabel() }}
                                </span>
                            </div>
                            <div class="absolute top-3 right-3">
                                @php
                                    $statusClasses = match($course->status) {
                                        'open' => 'bg-emerald-500 text-white',
                                        'ongoing' => 'bg-amber-500 text-[#0a2540]',
                                        'upcoming' => 'bg-sky-600 text-white',
                                        default => 'bg-slate-600 text-white',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold shadow {{ $statusClasses }}">
                                    {{ $course->statusLabel() }}
                                </span>
                            </div>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2.5">
                                <h3 class="font-display font-bold text-lg text-[#0a2540] leading-snug">
                                    <a href="{{ route('maritime-courses.show', $course->slug) }}" class="hover:text-sky-700 transition">
                                        {{ $course->title }}
                                    </a>
                                </h3>

                                <div class="space-y-1.5 text-xs sm:text-sm text-slate-600">
                                    @if ($course->vessel_name)
                                        <div class="flex items-center gap-2 font-semibold text-sky-800">
                                            <span>🚢</span>
                                            <span>{{ $course->vessel_name }}</span>
                                        </div>
                                    @endif
                                    <div class="flex items-center gap-2">
                                        <span>📍</span>
                                        <span class="truncate">{{ $course->route_or_location }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span>📅</span>
                                        <span>{{ $course->start_date->format('d M Y') }} – {{ $course->end_date->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100 space-y-3">
                                <div>
                                    <div class="flex justify-between text-xs font-semibold text-slate-600 mb-1">
                                        <span>Kuota Peserta: {{ $course->registered_count }}/{{ $course->quota }}</span>
                                        <span>{{ $course->quotaPercentage() }}%</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                                        <div class="h-full rounded-full bg-sky-600" style="width: {{ $course->quotaPercentage() }}%"></div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-1">
                                    <span class="text-xs font-bold {{ (float) $course->fee === 0.0 ? 'text-emerald-700' : 'text-[#0a2540]' }}">
                                        {{ (float) $course->fee === 0.0 ? 'Gratis / Subsidi Taruna' : 'Rp ' . number_format((float) $course->fee, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('maritime-courses.show', $course->slug) }}"
                                       class="inline-flex items-center gap-1 px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-[#0a2540] text-[#0a2540] hover:text-white text-xs font-bold transition">
                                        Lihat Detail &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-10 text-slate-500">Belum ada jadwal pelatihan bahari.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 4. PROGRAM STUDI UNGGULAN --}}
    <section class="py-16 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold uppercase tracking-wider mb-2">
                        Akademik &amp; Vokasi
                    </span>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-[#0a2540]">Program Studi Kemaritiman</h2>
                </div>
                <a href="{{ route('study-programs.index') }}" class="text-sm font-bold text-sky-700 hover:text-sky-900">
                    Semua Program Studi &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($studyPrograms as $program)
                    <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="relative h-44 bg-[#0a2540] overflow-hidden">
                                <img src="{{ $program->imageUrl() ?? '/images/prodi-nautika.jpg' }}"
                                     alt="{{ $program->name }}"
                                     class="w-full h-full object-cover">
                                <div class="absolute top-3 left-3">
                                    <span class="px-2.5 py-1 rounded-md bg-[#0a2540]/90 text-white text-xs font-bold backdrop-blur-sm">{{ $program->degree_level }} • {{ $program->code }}</span>
                                </div>
                                <div class="absolute top-3 right-3">
                                    <span class="px-2.5 py-1 rounded-full bg-amber-400 text-[#0a2540] text-xs font-bold shadow">Akreditasi {{ $program->accreditation }}</span>
                                </div>
                            </div>
                            <div class="p-5 pb-0">
                                <h3 class="font-display font-bold text-lg text-[#0a2540] mb-2">
                                    <a href="{{ route('study-programs.show', $program->slug) }}" class="hover:text-sky-700">
                                        {{ $program->name }}
                                    </a>
                                </h3>
                                <p class="text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $program->description }}
                                </p>
                            </div>
                        </div>
                        <div class="m-5 mb-0 px-0 py-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500 truncate">Kaprodi: {{ $program->head_of_program }}</span>
                            <a href="{{ route('study-programs.show', $program->slug) }}" class="font-bold text-sky-700 hover:text-sky-900 shrink-0 ml-2">
                                Kurikulum &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. BERITA KAMPUS & PENGUMUMAN RESMI --}}
    <section class="py-16 bg-slate-50 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                {{-- Berita Terbaru (8 Cols) --}}
                <div class="lg:col-span-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-display font-extrabold text-2xl text-[#0a2540]">Berita &amp; Liputan Bahari</h2>
                        <a href="{{ route('posts.index') }}" class="text-sm font-bold text-sky-700 hover:text-sky-900">Arsip Berita &rarr;</a>
                    </div>

                    <div class="space-y-4">
                        @foreach ($latestPosts as $post)
                            <article class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row gap-4 items-start">
                                <img src="{{ $post->imageUrl() ?? '/images/course-ship.svg' }}"
                                     alt="{{ $post->title }}"
                                     class="w-full sm:w-44 h-36 sm:h-28 rounded-xl object-cover shrink-0 bg-[#0a2540]">
                                <div class="space-y-2 min-w-0">
                                    <div class="flex items-center gap-2 text-xs text-slate-500">
                                        <span class="px-2 py-0.5 rounded bg-sky-100 text-sky-800 font-semibold uppercase">{{ $post->category }}</span>
                                        <span>•</span>
                                        <span>{{ optional($post->published_at)->format('d M Y') ?? $post->created_at->format('d M Y') }}</span>
                                    </div>
                                    <h3 class="font-display font-bold text-base sm:text-lg text-[#0a2540] leading-snug">
                                        <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-sky-700">{{ $post->title }}</a>
                                    </h3>
                                    <p class="text-sm text-slate-600 line-clamp-2">{{ $post->excerpt }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                {{-- Pengumuman Resmi (4 Cols) --}}
                <div class="lg:col-span-4">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-display font-extrabold text-2xl text-[#0a2540]">Pengumuman</h2>
                        <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-sky-700 hover:text-sky-900">Semua &rarr;</a>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm divide-y divide-slate-100">
                        @foreach ($announcements as $item)
                            <div class="p-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    @php
                                        $badge = match($item->priority) {
                                            'mendesak' => 'bg-red-100 text-red-800',
                                            'penting' => 'bg-amber-100 text-amber-800',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase {{ $badge }}">
                                        {{ $item->priorityLabel() }}
                                    </span>
                                    <span class="text-xs text-slate-400">{{ $item->published_at->format('d M Y') }}</span>
                                </div>
                                <h3 class="font-semibold text-sm text-[#0a2540] leading-snug">
                                    <a href="{{ route('announcements.show', $item->slug) }}" class="hover:text-sky-700">
                                        {{ $item->title }}
                                    </a>
                                </h3>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. FASILITAS KEMARITIMAN --}}
    <section class="py-16 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold uppercase tracking-wider mb-2">
                        Infrastruktur Kampus
                    </span>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-[#0a2540]">Fasilitas &amp; Laboratorium Bahari</h2>
                </div>
                <a href="{{ route('facilities.index') }}" class="text-sm font-bold text-sky-700 hover:text-sky-900">
                    Lihat Seluruh Fasilitas &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($facilities as $facility)
                    <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 shadow-sm flex flex-col">
                        <img src="{{ $facility->imageUrl() ?? '/images/facility-bridge.svg' }}"
                             alt="{{ $facility->name }}"
                             class="w-full h-40 object-cover bg-[#0a2540]">
                        <div class="p-4 flex-1 flex flex-col justify-between space-y-2">
                            <div>
                                <span class="text-[11px] font-bold uppercase text-sky-700">{{ str_replace('_', ' ', $facility->category) }}</span>
                                <h3 class="font-display font-bold text-base text-[#0a2540] mt-0.5">{{ $facility->name }}</h3>
                                <p class="text-xs text-slate-600 mt-1.5 line-clamp-3">{{ $facility->description }}</p>
                            </div>
                            <div class="text-xs font-medium text-slate-500 pt-2 border-t border-slate-200">
                                📍 {{ $facility->location }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
