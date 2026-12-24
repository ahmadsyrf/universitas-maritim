@extends('layouts.admin')

@section('title', $managedUser->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('heading', $managedUser->exists ? 'Edit Pengguna' : 'Tambah Pengguna Baru')

@section('content')
    <form method="POST" action="{{ $managedUser->exists ? route('admin.users.update', $managedUser) : route('admin.users.store') }}"
          class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 max-w-2xl">
        @csrf
        @if ($managedUser->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
            <input type="text" name="name" value="{{ old('name', $managedUser->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $managedUser->email) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Role Hak Akses *</label>
                <select name="role" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    <option value="editor" @selected(old('role', $managedUser->role) === 'editor')>Editor (Konten Operasional)</option>
                    <option value="admin" @selected(old('role', $managedUser->role) === 'admin')>Admin (Akses Penuh)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi {{ $managedUser->exists ? '(Kosongkan jika tetap)' : '*' }}</label>
                <input type="password" name="password" {{ $managedUser->exists ? '' : 'required' }} class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" {{ $managedUser->exists ? '' : 'required' }} class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0a2540] text-white font-bold text-sm">Simpan Pengguna</button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
