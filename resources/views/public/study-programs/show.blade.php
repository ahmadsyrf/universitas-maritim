@extends('layouts.public')

@section('title', $program->name . ' — Program Studi UNIMAR')

@section('content')
    <section class="bg-[#0a2540] text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-sky-200 mb-3">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a> /
                <a href="{{ route('study-programs.index') }}" class="hover:underline">Program Studi</a> /
                <span class="text-amber-400">{{ $program->name }}</span>
            </nav>
            <div class="flex flex-wrap gap-2 mb-3">
                <span class="px-3 py-1 rounded bg-sky-600 text-xs font-bold">Jenjang {{ $program->degree_level }} ({{ $program->code }})</span>
                <span class="px-3 py-1 rounded-full bg-amber-500 text-[#0a2540] text-xs font-bold">Akreditasi {{ $program->accreditation }}</span>
            </div>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl">{{ $program->name }}</h1>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <img src="{{ $program->imageUrl() ?? '/images/course-ship.svg' }}" alt="{{ $program->name }}" class="w-full max-h-80 object-cover bg-[#0a2540]">
                <div class="p-6 sm:p-8 space-y-6">
                    <div>
                        <h2 class="font-display font-bold text-xl text-[#0a2540] mb-2">Profil &amp; Fokus Keilmuan</h2>
                        <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $program->description }}</p>
                    </div>
                    @if ($program->career_prospects)
                        <div class="p-5 rounded-xl bg-sky-50 border border-sky-200">
                            <h3 class="font-display font-bold text-base text-[#0a2540] mb-2">Prospek Karier Lulusan</h3>
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $program->career_prospects }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3 text-sm">
                    <h3 class="font-display font-bold text-lg text-[#0a2540]">Informasi Akademik</h3>
                    <div><span class="text-slate-500 block text-xs">Kode Prodi</span><strong>{{ $program->code }}</strong></div>
                    <div><span class="text-slate-500 block text-xs">Ketua Program Studi</span><strong>{{ $program->head_of_program }}</strong></div>
                    <div><span class="text-slate-500 block text-xs">Status Akreditasi</span><strong>{{ $program->accreditation }}</strong></div>
                </div>
            </aside>
        </div>
    </section>
@endsection
