@extends('layouts.admin')

@section('title', 'Manajemen Berita Kampus')
@section('heading', 'Manajemen Berita Kampus')

@section('header_action')
    <a href="{{ route('admin.posts.create') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 text-[#0a2540] font-bold text-xs sm:text-sm">+ Tulis Berita</a>
@endsection

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Judul &amp; Slug</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Penulis</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr>
                            <td class="px-4 py-3.5 max-w-sm">
                                <div class="font-bold text-[#0a2540]">{{ $post->title }}</div>
                                <div class="text-xs text-slate-400 font-mono truncate">/{{ $post->slug }}</div>
                            </td>
                            <td class="px-4 py-3.5 uppercase text-xs font-bold text-sky-700">{{ $post->category }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $post->author?->name ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $post->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $post->is_published ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 text-xs font-bold">Edit</a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $posts->links() }}</div>
    </div>
@endsection
