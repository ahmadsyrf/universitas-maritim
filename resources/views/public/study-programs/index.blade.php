@extends('layouts.public')

@section('title', 'Program Studi — Universitas Maritim Nusantara')

@section('content')
    <section class="bg-[#0a2540] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs uppercase tracking-wider text-amber-400 font-bold mb-2">Pendidikan Tinggi Kemaritiman</p>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Program Studi UNIMAR</h1>
            <p class="text-sky-100 text-sm sm:text-base mt-2 max-w-2xl">
                Pilihan jenjang vokasi kepelautan (D3) dan sarjana akademik (S1) yang dirancang bersama mitra industri pelayaran dan kepelabuhanan.
            </p>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <form method="GET" action="{{ route('study-programs.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama program studi..."
                       class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:outline-none">
                <select name="degree" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    <option value="">Semua Jenjang</option>
                    <option value="D3" @selected(request('degree') === 'D3')>Diploma III (D3)</option>
                    <option value="D4" @selected(request('degree') === 'D4')>Sarjana Terapan (D4)</option>
                    <option value="S1" @selected(request('degree') === 'S1')>Sarjana (S1)</option>
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0a2540] text-white text-sm font-bold">Terapkan</button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($programs as $program)
                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                        <img src="{{ $program->imageUrl() ?? '/images/course-ship.svg' }}" alt="{{ $program->name }}" class="w-full h-40 object-cover bg-[#0a2540]">
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-1 rounded bg-[#0a2540] text-white text-xs font-bold">{{ $program->degree_level }} • {{ $program->code }}</span>
                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">Akreditasi {{ $program->accreditation }}</span>
                                </div>
                                <h2 class="font-display font-bold text-lg text-[#0a2540] mb-2">
                                    <a href="{{ route('study-programs.show', $program->slug) }}" class="hover:text-sky-700">{{ $program->name }}</a>
                                </h2>
                                <p class="text-sm text-slate-600 line-clamp-3">{{ $program->description }}</p>
                            </div>
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500 truncate">{{ $program->head_of_program }}</span>
                                <a href="{{ route('study-programs.show', $program->slug) }}" class="font-bold text-sky-700 hover:text-sky-900 shrink-0">Detail Prodi &rarr;</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-10 text-slate-500">Program studi tidak ditemukan.</div>
                @endforelse
            </div>

            <div>{{ $programs->links() }}</div>
        </div>
    </section>
@endsection
