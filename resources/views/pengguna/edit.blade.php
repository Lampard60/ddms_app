@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Edit Pengguna</h2>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 max-w-2xl">
    <form action="{{ route('pengguna.update', $pengguna->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Nama Lengkap -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
            <input type="text" name="name" required value="{{ old('name', $pengguna->name) }}" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            @error('name') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Alamat Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" required value="{{ old('email', $pengguna->email) }}" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            @error('email') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-6">
            <!-- Peran (Role) -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Hak Akses (Role) <span class="text-red-500">*</span></label>
                <select name="role" required class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white">
                    <option value="pengguna" @selected(old('role', $pengguna->role) === 'pengguna')>Pengguna Standar</option>
                    <option value="approver" @selected(old('role', $pengguna->role) === 'approver')>Approver / Pimpinan</option>
                    <option value="admin" @selected(old('role', $pengguna->role) === 'admin')>Administrator</option>
                </select>
                @error('role') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Status <span class="text-red-500">*</span></label>
                <select name="status" required class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white">
                    <option value="aktif" @selected(old('status', $pengguna->status) === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $pengguna->status) === 'nonaktif')>Nonaktif</option>
                </select>
                @error('status') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Password Baru</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            @error('password') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Buttons -->
        <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
            <a href="{{ route('pengguna.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-medium text-sm transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-[#10b981] hover:bg-[#059669] text-white rounded-lg font-medium text-sm transition-colors">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection