@extends('layouts.admin')

@section('title', 'Manajemen Pelatihan Bahari & Jadwal Kapal Latih')
@section('heading', 'Manajemen Pelatihan Bahari & Jadwal Kapal Latih')

@section('header_action')
    <a href="{{ route('admin.maritime-courses.create') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#0a2540] font-bold text-xs sm:text-sm shadow-sm transition">
        + Tambah Jadwal / Pelatihan
    </a>
@endsection

@section('content')
    {{-- KPI Summary Row (Matches Stitch Admin CMS) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold">Total Program Bahari</div>
            <div class="font-display font-extrabold text-2xl text-[#0a2540] mt-1">{{ $summary['total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold">Pendaftaran Dibuka</div>
            <div class="font-display font-extrabold text-2xl text-emerald-600 mt-1">{{ $summary['open'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold">Jadwal Kapal Latih Aktif</div>
            <div class="font-display font-extrabold text-2xl text-sky-700 mt-1">{{ $summary['vessels_active'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold">Total Kuota Peserta</div>
            <div class="font-display font-extrabold text-2xl text-amber-600 mt-1">{{ $summary['quota_total'] }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <form method="GET" action="{{ route('admin.maritime-courses.index') }}" class="p-4 border-b border-slate-100 flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul pelatihan, kapal latih, atau rute..."
                   class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-sky-600 focus:outline-none">
            <select name="type" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Jenis</option>
                <option value="kapal_latih" @selected(request('type') === 'kapal_latih')>Jadwal Kapal Latih</option>
                <option value="pelatihan_bahari" @selected(request('type') === 'pelatihan_bahari')>Pelatihan Bahari</option>
                <option value="sertifikasi" @selected(request('type') === 'sertifikasi')>Sertifikasi Pelaut</option>
            </select>
            <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Status</option>
                <option value="open" @selected(request('status') === 'open')>Dibuka</option>
                <option value="upcoming" @selected(request('status') === 'upcoming')>Akan Datang</option>
                <option value="ongoing" @selected(request('status') === 'ongoing')>Berlangsung</option>
                <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#0a2540] text-white text-sm font-bold">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Judul &amp; Slug</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Kapal Latih &amp; Rute</th>
                        <th class="px-4 py-3">Jadwal</th>
                        <th class="px-4 py-3">Kuota</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3.5 max-w-xs">
                                <div class="font-bold text-[#0a2540]">{{ $course->title }}</div>
                                <div class="text-xs text-slate-400 font-mono truncate">/{{ $course->slug }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-sky-100 text-sky-800">{{ $course->typeLabel() }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-800">{{ $course->vessel_name ?: '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $course->route_or_location }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                {{ $course->start_date->format('d M Y') }}<br>s/d {{ $course->end_date->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold">
                                {{ $course->registered_count }} / {{ $course->quota }}
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{ $course->statusLabel() }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('admin.maritime-courses.edit', $course) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-sky-600 hover:text-white text-xs font-bold transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.maritime-courses.destroy', $course) }}" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada data pelatihan bahari.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $courses->links() }}
        </div>
    </div>
@endsection
