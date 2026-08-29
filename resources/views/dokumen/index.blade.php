@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-slate-800">Manajemen Dokumen</h2>
    <a href="{{ route('dokumen.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center transition-colors">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Tambah Dokumen
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <!-- Filter & Search -->
    <div class="p-5 border-b border-slate-200 flex space-x-4">
        <form action="{{ route('dokumen.index') }}" method="GET" class="flex space-x-4 w-full">
            <div class="relative w-96">
                <svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul dokumen..." class="w-full border border-slate-200 rounded-lg pl-10 pr-4 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>
            <select name="jenis" onchange="this.form.submit()" class="border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500 text-slate-600">
                <option value="">Semua Jenis</option>
                @foreach($jenisDokumen as $jenis)
                    <option value="{{ $jenis->nama }}" {{ request('jenis') == $jenis->nama ? 'selected' : '' }}>{{ $jenis->nama }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-medium">No</th>
                    <th class="px-6 py-3 font-medium">Judul Dokumen</th>
                    <th class="px-6 py-3 font-medium">Jenis</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($dokumen as $index => $doc)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-slate-500">{{ $dokumen->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $doc->judul }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $doc->jenisDokumen->nama ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @if($doc->status === 'disetujui' || $doc->status === 'aktif')
                            <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-medium rounded-full">{{ ucfirst($doc->status) }}</span>
                        @elseif($doc->status === 'menunggu_approval')
                            <span class="px-3 py-1 bg-amber-100 text-amber-600 text-xs font-medium rounded-full">Menunggu</span>
                        @elseif($doc->status === 'ditolak')
                            <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-medium rounded-full">Ditolak</span>
                        @else
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-medium rounded-full">Draft</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 flex justify-center space-x-2">
                        @if($doc->file_path)
                        <a href="{{ route('dokumen.download', $doc->id) }}" class="text-emerald-500 hover:bg-emerald-50 p-1.5 rounded" title="Unduh File">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        </a>
                        @endif
                        
                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('dokumen.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:bg-red-50 p-1.5 rounded" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada dokumen yang tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($dokumen->hasPages())
    <div class="px-6 py-4 border-t border-slate-200">
        {{ $dokumen->links() }}
    </div>
    @endif
</div>
@endsection