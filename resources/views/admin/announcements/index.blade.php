@extends('layouts.admin')

@section('title', 'Manajemen Pengumuman')
@section('heading', 'Manajemen Pengumuman Resmi')

@section('header_action')
    <a href="{{ route('admin.announcements.create') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 text-[#0a2540] font-bold text-xs sm:text-sm">+ Buat Pengumuman</a>
@endsection

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Prioritas</th>
                        <th class="px-4 py-3">Terbit</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($announcements as $item)
                        <tr>
                            <td class="px-4 py-3.5 font-bold text-[#0a2540]">{{ $item->title }}</td>
                            <td class="px-4 py-3.5 uppercase text-xs font-bold">{{ $item->priorityLabel() }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $item->published_at->format('d M Y') }}</td>
                            <td class="px-4 py-3.5 text-xs font-bold">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.announcements.edit', $item) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 text-xs font-bold">Edit</a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $announcements->links() }}</div>
    </div>
@endsection
