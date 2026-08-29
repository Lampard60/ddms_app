@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Surat Keluar</h2>
        <p class="text-sm text-slate-500 mt-1">Kelola data pengajuan surat keluar instansi.</p>
    </div>
    <a href="{{ route('surat-keluar.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center transition-colors">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Ajukan Surat Keluar
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-medium">No</th>
                    <th class="px-6 py-3 font-medium">Nomor Surat</th>
                    <th class="px-6 py-3 font-medium">Tujuan</th>
                    <th class="px-6 py-3 font-medium">Perihal</th>
                    <th class="px-6 py-3 font-medium">Tanggal</th>
                    <th class="px-6 py-3 font-medium">Status Dokumen</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($suratKeluar as $index => $surat)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-slate-500">{{ $suratKeluar->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $surat->nomor_surat }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $surat->tujuan_surat }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $surat->perihal }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $surat->tanggal_surat->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        @if($surat->dokumen->status === 'disetujui')
                            <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-medium rounded-full">Disetujui</span>
                        @elseif($surat->dokumen->status === 'menunggu_approval')
                            <span class="px-3 py-1 bg-amber-100 text-amber-600 text-xs font-medium rounded-full">Menunggu</span>
                        @elseif($surat->dokumen->status === 'ditolak')
                            <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-medium rounded-full">Ditolak</span>
                        @else
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-medium rounded-full">Draft</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada data surat keluar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($suratKeluar->hasPages())
    <div class="px-6 py-4 border-t border-slate-200">
        {{ $suratKeluar->links() }}
    </div>
    @endif
</div>
@endsection