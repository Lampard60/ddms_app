@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Approval Dokumen</h2>
        <p class="text-sm text-slate-500 mt-1">Daftar dokumen yang membutuhkan persetujuan pimpinan.</p>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-medium">No</th>
                    <th class="px-6 py-3 font-medium">Judul Dokumen</th>
                    <th class="px-6 py-3 font-medium">Pengaju</th>
                    <th class="px-6 py-3 font-medium">Tanggal Pengajuan</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($approvals as $index => $approval)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-slate-500">{{ $approvals->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $approval->dokumen->judul }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $approval->dokumen->uploader->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $approval->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        @if($approval->status === 'disetujui')
                            <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-medium rounded-full">Disetujui</span>
                        @elseif($approval->status === 'menunggu')
                            <span class="px-3 py-1 bg-amber-100 text-amber-600 text-xs font-medium rounded-full">Menunggu</span>
                        @elseif($approval->status === 'ditolak')
                            <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-medium rounded-full">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 flex justify-center space-x-2">
                        <a href="{{ route('approval.show', $approval->id) }}" class="px-3 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded text-xs font-medium transition-colors">
                            Review
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">Tidak ada dokumen yang menunggu persetujuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($approvals->hasPages())
    <div class="px-6 py-4 border-t border-slate-200">
        {{ $approvals->links() }}
    </div>
    @endif
</div>
@endsection