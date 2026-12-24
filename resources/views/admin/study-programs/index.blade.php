@extends('layouts.admin')

@section('title', 'Manajemen Program Studi')
@section('heading', 'Manajemen Program Studi (Khusus Admin)')

@section('header_action')
    <a href="{{ route('admin.study-programs.create') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 text-[#0a2540] font-bold text-xs sm:text-sm">+ Tambah Prodi</a>
@endsection

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Program Studi</th>
                        <th class="px-4 py-3">Jenjang</th>
                        <th class="px-4 py-3">Akreditasi</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($programs as $program)
                        <tr>
                            <td class="px-4 py-3.5 font-mono text-xs font-bold">{{ $program->code }}</td>
                            <td class="px-4 py-3.5 font-bold text-[#0a2540]">{{ $program->name }}</td>
                            <td class="px-4 py-3.5">{{ $program->degree_level }}</td>
                            <td class="px-4 py-3.5 text-xs font-bold text-amber-700">{{ $program->accreditation }}</td>
                            <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.study-programs.edit', $program) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 text-xs font-bold">Edit</a>
                                <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" class="inline" onsubmit="return confirm('Hapus prodi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $programs->links() }}</div>
    </div>
@endsection
