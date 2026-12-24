<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin CMS') — UNIMAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="/images/logo-unimar.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 font-sans antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Mobile Backdrop --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-slate-900/60 lg:hidden"></div>

        {{-- Left Deep Navy Sidebar (Matches Stitch Admin CMS) --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-[#0a2540] text-white flex flex-col justify-between transition-transform duration-200 shrink-0">
            <div>
                <div class="p-5 border-b border-white/10 flex items-center gap-3">
                    <img src="/images/logo-unimar.png" alt="Lambang UNIMAR" class="w-11 h-11 rounded-xl object-cover border border-amber-400/50 bg-[#071b30] shrink-0">
                    <div>
                        <div class="font-display font-bold text-base leading-tight">UNIMAR Admin</div>
                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ auth()->user()->isAdmin() ? 'bg-amber-500 text-[#0a2540]' : 'bg-sky-700 text-white' }}">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                </div>

                <nav class="p-3 space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-sky-600 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <span>📊</span> <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.maritime-courses.index') }}"
                       class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.maritime-courses.*') ? 'bg-sky-600 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <span>🚢</span> <span>Pelatihan &amp; Kapal Latih</span>
                    </a>
                    <a href="{{ route('admin.posts.index') }}"
                       class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.posts.*') ? 'bg-sky-600 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <span>📰</span> <span>Berita Kampus</span>
                    </a>
                    <a href="{{ route('admin.announcements.index') }}"
                       class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.announcements.*') ? 'bg-sky-600 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <span>📢</span> <span>Pengumuman</span>
                    </a>

                    @if (auth()->user()->isAdmin())
                        <div class="pt-3 pb-1 px-3.5 text-[11px] uppercase tracking-wider text-sky-300/80 font-bold">Master Institusi (Admin)</div>
                        <a href="{{ route('admin.study-programs.index') }}"
                           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.study-programs.*') ? 'bg-sky-600 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                            <span>🎓</span> <span>Program Studi</span>
                        </a>
                        <a href="{{ route('admin.facilities.index') }}"
                           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.facilities.*') ? 'bg-sky-600 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                            <span>🏛️</span> <span>Fasilitas Kampus</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-sky-600 text-white font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                            <span>👥</span> <span>Manajemen Pengguna</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t border-white/10 space-y-2">
                <a href="{{ route('home') }}" target="_blank" class="block w-full text-center px-3 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold text-sky-200">
                    Lihat Portal Publik &nearr;
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 rounded-lg bg-red-600/90 hover:bg-red-600 text-xs font-bold text-white transition">
                        Keluar / Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Right Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg bg-slate-100 text-slate-700">
                        ☰
                    </button>
                    <h1 class="font-display font-bold text-lg sm:text-xl text-[#0a2540]">@yield('heading', 'Dashboard Pengelola')</h1>
                </div>

                <div class="flex items-center gap-3">
                    @yield('header_action')
                    <div class="hidden sm:block text-right text-xs border-l border-slate-200 pl-3">
                        <div class="font-bold text-slate-800">{{ auth()->user()->name }}</div>
                        <div class="text-slate-500 uppercase">{{ auth()->user()->role }}</div>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6 lg:p-8 space-y-6 flex-1">
                @if (session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                        <div class="font-bold mb-1">Periksa kembali isian formulir:</div>
                        <ul class="list-disc pl-5 space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
