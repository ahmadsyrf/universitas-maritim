<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Universitas Maritim Nusantara (UNIMAR)')</title>
    <meta name="description" content="@yield('meta_description', 'Portal Resmi Universitas Maritim Nusantara — Pusat Pendidikan Kepelautan, Pelatihan Bahari, Jadwal Kapal Latih, dan Riset Kelautan.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 font-sans antialiased overflow-x-hidden" x-data="{ mobileMenuOpen: false }">

    {{-- Top Institutional Strip --}}
    <div class="bg-[#000f22] text-slate-200 text-xs border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 font-medium text-sky-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Kampus Poros Maritim &amp; Kepelautan
                </span>
                <span class="hidden md:inline text-slate-400">|</span>
                <span class="hidden md:inline text-slate-300">Dermaga Pendidikan Pesisir, Banjarmasin – Indonesia</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('maritime-courses.index') }}" class="text-amber-400 hover:text-amber-300 font-semibold">Jadwal Kapal Latih</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-sky-300 font-semibold">Panel Admin ({{ auth()->user()->role }})</a>
                @else
                    <a href="{{ route('login') }}" class="text-slate-200 hover:text-white">Login Pengelola</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Sticky Main Navigation Bar --}}
    <header class="sticky top-0 z-40 bg-[#0a2540] text-white shadow-lg border-b border-sky-900/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 py-3 gap-3">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-500 to-sky-700 flex items-center justify-center shadow-inner border border-sky-300/30 shrink-0">
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="5" r="2"/>
                            <line x1="12" y1="7" x2="12" y2="21"/>
                            <line x1="8" y1="11" x2="16" y2="11"/>
                            <path d="M5 15a7 7 0 0 0 14 0"/>
                        </svg>
                    </div>
                    <div class="truncate">
                        <span class="block font-display font-extrabold text-lg sm:text-xl tracking-tight leading-none text-white">UNIMAR</span>
                        <span class="block text-[11px] sm:text-xs text-sky-200 font-medium truncate">Universitas Maritim Nusantara</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-1 text-sm font-medium">
                    @php
                        $navLinks = [
                            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
                            ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
                            ['label' => 'Program Studi', 'route' => 'study-programs.*', 'url' => route('study-programs.index'), 'active' => request()->routeIs('study-programs.*')],
                            ['label' => 'Pelatihan & Kapal Latih', 'route' => 'maritime-courses.*', 'url' => route('maritime-courses.index'), 'active' => request()->routeIs('maritime-courses.*')],
                            ['label' => 'Berita', 'route' => 'posts.*', 'url' => route('posts.index'), 'active' => request()->routeIs('posts.*')],
                            ['label' => 'Pengumuman', 'route' => 'announcements.*', 'url' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
                            ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
                        ];
                    @endphp
                    @foreach ($navLinks as $item)
                        <a href="{{ $item['url'] ?? route($item['route']) }}"
                           class="px-3 py-2 rounded-lg transition {{ $item['active'] ? 'bg-sky-600 text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                {{-- Desktop CTA & Mobile Menu Toggle --}}
                <div class="flex items-center gap-2 shrink-0">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-[#0a2540] font-bold text-sm transition shadow-sm">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-[#0a2540] font-bold text-sm transition shadow-sm">
                            Portal Admin
                        </a>
                    @endauth

                    <button type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg bg-white/10 hover:bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-amber-400">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Responsive Drawer --}}
        <div x-show="mobileMenuOpen"
             x-cloak
             x-transition
             class="lg:hidden bg-[#071b30] border-t border-white/10 px-4 pt-3 pb-5 space-y-1.5">
            @foreach ($navLinks as $item)
                <a href="{{ $item['url'] ?? route($item['route']) }}"
                   class="block px-3.5 py-2.5 rounded-lg text-sm font-medium {{ $item['active'] ? 'bg-sky-600 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-2 border-t border-white/10">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-amber-500 text-[#0a2540] font-bold text-sm">
                        Buka Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-amber-500 text-[#0a2540] font-bold text-sm">
                        Portal Admin
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Urgent Priority Ticker (Stitch Revisi 2) --}}
    @if (!empty($urgentAnnouncement))
        <div class="bg-amber-50 border-b border-amber-200 text-amber-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-500 text-[#0a2540] shrink-0">
                        {{ $urgentAnnouncement->priorityLabel() }}
                    </span>
                    <span class="font-medium truncate">{{ $urgentAnnouncement->title }}</span>
                </div>
                <a href="{{ route('announcements.show', $urgentAnnouncement->slug) }}" class="font-bold text-sky-800 hover:text-sky-950 shrink-0">
                    Baca Selengkapnya &rarr;
                </a>
            </div>
        </div>
    @endif

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Deep Navy Maritime Footer --}}
    <footer class="bg-[#000f22] text-slate-300 border-t-4 border-amber-500 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-sky-600 flex items-center justify-center text-white font-extrabold">U</div>
                        <div>
                            <div class="font-display font-bold text-white text-lg">UNIMAR</div>
                            <div class="text-xs text-sky-300">Universitas Maritim Nusantara</div>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Perguruan tinggi kemaritiman unggulan yang menyelenggarakan pendidikan kepelautan, rekayasa perkapalan, logistik pelabuhan, pelatihan bahari, serta pelayaran kapal latih berstandar internasional.
                    </p>
                </div>

                <div>
                    <h3 class="font-display font-bold text-white text-sm uppercase tracking-wider mb-4">Navigasi Portal</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('profile') }}" class="hover:text-amber-400 transition">Profil &amp; Visi-Misi</a></li>
                        <li><a href="{{ route('study-programs.index') }}" class="hover:text-amber-400 transition">Program Studi</a></li>
                        <li><a href="{{ route('maritime-courses.index') }}" class="hover:text-amber-400 transition">Pelatihan Bahari &amp; Kapal Latih</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="hover:text-amber-400 transition">Fasilitas &amp; Simulator</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-display font-bold text-white text-sm uppercase tracking-wider mb-4">Informasi Publik</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('posts.index') }}" class="hover:text-amber-400 transition">Berita Kampus</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="hover:text-amber-400 transition">Pengumuman Akademik</a></li>
                        <li><a href="{{ route('maritime-courses.index', ['type' => 'kapal_latih']) }}" class="hover:text-amber-400 transition">Jadwal KN Nusantara Jaya</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-amber-400 transition">Portal Pengelola (CMS)</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-display font-bold text-white text-sm uppercase tracking-wider mb-4">Kontak Kampus</h3>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li>Jl. Dermaga Samudra No. 13, Kawasan Pesisir Trisakti, Banjarmasin 70119</li>
                        <li>Telepon: (0511) 442-1313</li>
                        <li>Email: info@unimar.ac.id</li>
                        <li>VHF Radio Dermaga: Channel 16 / 68</li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Universitas Maritim Nusantara (UNIMAR). Hak Cipta Dilindungi.</p>
                <p>Project UAS Desain Web #13 — Ahmad Syarif (C030325147)</p>
            </div>
        </div>
    </footer>

</body>
</html>
