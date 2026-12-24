@extends('layouts.public')

@section('title', 'Fasilitas & Simulator Kemaritiman — UNIMAR')

@section('content')
    <section class="bg-[#0a2540] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs uppercase tracking-wider text-amber-400 font-bold mb-2">Sarana Praktik Taruna</p>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Fasilitas &amp; Armada Kampus</h1>
            <p class="text-sky-100 text-sm sm:text-base mt-2 max-w-2xl">
                Dukungan simulator anjungan modern, kapal latih samudra, dermaga pendidikan, serta laboratorium riset kelautan.
            </p>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($facilities as $facility)
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                        <img src="{{ $facility->imageUrl() ?? '/images/facility-bridge.svg' }}" alt="{{ $facility->name }}" class="w-full h-56 object-cover bg-[#0a2540]">
                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="px-2.5 py-1 rounded bg-sky-100 text-sky-800 font-bold uppercase">{{ str_replace('_', ' ', $facility->category) }}</span>
                                @if ($facility->capacity)
                                    <span class="text-slate-500 font-medium">Kapasitas: {{ $facility->capacity }}</span>
                                @endif
                            </div>
                            <h2 class="font-display font-bold text-xl text-[#0a2540]">{{ $facility->name }}</h2>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $facility->description }}</p>
                            <div class="text-xs font-semibold text-slate-500 pt-2 border-t border-slate-100">
                                📍 Lokasi: {{ $facility->location }}
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div>{{ $facilities->links() }}</div>
        </div>
    </section>
@endsection
