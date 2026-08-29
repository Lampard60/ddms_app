@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Manajemen Pengguna</h2>
        <p class="text-sm text-slate-500 mt-1">Kelola akun dan hak akses pengguna sistem.</p>
    </div>
    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center transition-colors">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
        Tambah Pengguna
    </button>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-medium">No</th>
                    <th class="px-6 py-3 font-medium">Nama Lengkap</th>
                    <th class="px-6 py-3 font-medium">Email</th>
                    <th class="px-6 py-3 font-medium">Peran</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pengguna as $index => $user)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-slate-500">{{ $pengguna->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        @if($user->role === 'admin')
                            <span class="px-3 py-1 bg-purple-100 text-purple-600 text-xs font-medium rounded-full">Admin</span>
                        @elseif($user->role === 'approver')
                            <span class="px-3 py-1 bg-blue-100 text-blue-600 text-xs font-medium rounded-full">Approver</span>
                        @else
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-medium rounded-full">Pengguna</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($user->status === 'aktif')
                            <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-medium rounded-full">Aktif</span>
                        @else
                            <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-medium rounded-full">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 flex justify-center space-x-2">
                        <button class="text-amber-500 hover:bg-amber-50 p-1.5 rounded" title="Edit Pengguna">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('pengguna.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:bg-red-50 p-1.5 rounded" title="Hapus Pengguna">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada data pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($pengguna->hasPages())
    <div class="px-6 py-4 border-t border-slate-200">
        {{ $pengguna->links() }}
    </div>
    @endif
</div>
@endsection