<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengelola — Portal UNIMAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="/images/logo-unimar.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#000f22] via-[#0a2540] to-[#00476e] flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        <div class="bg-[#0a2540] p-6 text-center text-white border-b-4 border-amber-500">
            <img src="/images/logo-unimar.png" alt="Lambang UNIMAR" class="w-16 h-16 rounded-2xl object-cover mx-auto mb-3 border border-amber-400/50 shadow-lg bg-[#071b30]">
            <h1 class="font-display font-extrabold text-xl">Portal CMS UNIMAR</h1>
            <p class="text-xs text-sky-200 mt-1">Universitas Maritim Nusantara — Sistem Informasi &amp; Pelatihan Bahari</p>
        </div>

        <form method="POST" action="{{ route('login.submit') }}" class="p-6 sm:p-8 space-y-5">
            @csrf

            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Pengelola</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@unimar.ac.id"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:ring-2 focus:ring-sky-200 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                <input type="password" id="password" name="password" required
                       placeholder="••••••••"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:ring-2 focus:ring-sky-200 focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600">
                    <span>Ingat sesi saya</span>
                </label>
                <a href="{{ route('home') }}" class="font-semibold text-sky-700 hover:text-sky-900">&larr; Ke Beranda Publik</a>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#0a2540] font-bold text-sm shadow transition">
                Masuk ke Panel Pengelola
            </button>
        </form>
    </div>
</body>
</html>
