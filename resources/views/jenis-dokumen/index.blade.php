@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Jenis Dokumen</h2>
        <p class="text-sm text-slate-500 mt-1">Kelola kategori untuk klasifikasi dokumen sistem.</p>
    </div>
    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center transition-colors">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Tambah Kategori
    </button>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-medium">No</th>
                    <th class="px-6 py-3 font-medium">Nama Kategori</th>
                    <th class="px-6 py-3 font-medium">Deskripsi</th>
                    <th class="px-6 py-3 font-medium text-center">Jumlah Dokumen</th>
                    <th class="px-6 py-3 font-medium text-center">Sifat</th>
                    <th class="px-6 py-3 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($jenisDokumen as $index => $jenis)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $jenis->nama }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $jenis->deskripsi ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2.5 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-full">
                            {{ $jenis->dokumen_count }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($jenis->is_bawaan)
                            <span class="px-2.5 py-1 bg-slate-100 text-slate-500 text-xs font-medium rounded">Bawaan Sistem</span>
                        @else
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 text-xs font-medium rounded">Kustom</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 flex justify-center space-x-2">
                        <button class="text-amber-500 hover:bg-amber-50 p-1.5 rounded" title="Edit Kategori">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                        @if(!$jenis->is_bawaan)
                        <button class="text-red-500 hover:bg-red-50 p-1.5 rounded" title="Hapus Kategori">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada kategori dokumen.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection