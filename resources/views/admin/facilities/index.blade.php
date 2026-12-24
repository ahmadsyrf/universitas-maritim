@extends('layouts.admin')

@section('title', 'Manajemen Fasilitas')
@section('heading', 'Manajemen Fasilitas Kemaritiman')

@section('header_action')
    <a href="{{ route('admin.facilities.create') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 text-[#0a2540] font-bold text-xs sm:text-sm">+ Tambah Fasilitas</a>
@endsection

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Nama Fasilitas</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Kapasitas</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($facilities as $facility)
                        <tr>
                            <td class="px-4 py-3.5 font-bold text-[#0a2540]">{{ $facility->name }}</td>
                            <td class="px-4 py-3.5 uppercase text-xs font-bold text-sky-700">{{ $facility->category }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $facility->location }}</td>
                            <td class="px-4 py-3.5 text-xs">{{ $facility->capacity ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 text-xs font-bold">Edit</a>
                                <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $facilities->links() }}</div>
    </div>
@endsection
