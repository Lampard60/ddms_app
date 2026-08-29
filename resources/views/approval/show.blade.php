@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('approval.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke daftar approval</a>
    <h2 class="text-2xl font-bold text-slate-800 mt-2">Review Dokumen</h2>
    <p class="text-sm text-slate-500 mt-1">Periksa detail dokumen sebelum memberikan keputusan.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Detail Dokumen -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-8">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-slate-800">{{ $approval->dokumen->judul }}</h3>
                <p class="text-sm text-slate-500 mt-1">Nomor: {{ $approval->dokumen->nomor_dokumen ?? '-' }}</p>
            </div>
            @if($approval->status === 'disetujui')
                <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-medium rounded-full">Disetujui</span>
            @elseif($approval->status === 'ditolak')
                <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-medium rounded-full">Ditolak</span>
            @else
                <span class="px-3 py-1 bg-amber-100 text-amber-600 text-xs font-medium rounded-full">Menunggu</span>
            @endif
        </div>

        <dl class="grid grid-cols-2 gap-6 text-sm mb-6">
            <div>
                <dt class="text-slate-500">Pengaju</dt>
                <dd class="font-medium text-slate-800 mt-1">{{ $approval->dokumen->uploader->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Tanggal Dokumen</dt>
                <dd class="font-medium text-slate-800 mt-1">{{ optional($approval->dokumen->tanggal_dokumen)->format('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Tanggal Pengajuan</dt>
                <dd class="font-medium text-slate-800 mt-1">{{ $approval->created_at->format('d M Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Jenis Dokumen</dt>
                <dd class="font-medium text-slate-800 mt-1">{{ $approval->dokumen->jenisDokumen->nama ?? '-' }}</dd>
            </div>
        </dl>

        @if($approval->dokumen->deskripsi)
            <div class="mb-6">
                <dt class="text-slate-500 text-sm mb-1">Deskripsi</dt>
                <dd class="text-slate-700 text-sm">{{ $approval->dokumen->deskripsi }}</dd>
            </div>
        @endif

        @if($approval->dokumen->file_path)
            <a href="{{ route('dokumen.download', $approval->dokumen->id) }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Unduh Berkas
            </a>
        @endif

        @if($approval->catatan)
            <div class="mt-6 pt-6 border-t border-slate-100">
                <dt class="text-slate-500 text-sm mb-1">Catatan Keputusan Sebelumnya</dt>
                <dd class="text-slate-700 text-sm">{{ $approval->catatan }}</dd>
            </div>
        @endif
    </div>

    <!-- Form Keputusan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 h-fit">
        <h3 class="text-sm font-semibold text-slate-800 mb-4">Keputusan</h3>

        @if($approval->status === 'menunggu')
            <form action="{{ route('approval.update', $approval->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Catatan (opsional)</label>
                    <textarea name="catatan_approval" rows="4" placeholder="Tulis catatan untuk keputusan ini..." class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"></textarea>
                </div>

                <div class="flex flex-col gap-2">
                    <button type="submit" name="action" value="approve" class="w-full px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium text-sm transition-colors">
                        Setujui
                    </button>
                    <button type="submit" name="action" value="reject" class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium text-sm transition-colors">
                        Tolak
                    </button>
                </div>
            </form>
        @else
            <p class="text-sm text-slate-500">
                Dokumen ini sudah diputuskan
                ({{ $approval->status === 'disetujui' ? 'Disetujui' : 'Ditolak' }})
                pada {{ optional($approval->tanggal_keputusan)->format('d M Y H:i') ?? '-' }}.
            </p>
        @endif
    </div>
</div>
@endsection