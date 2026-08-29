@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('dokumen.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke daftar dokumen</a>
    <div class="flex items-start justify-between mt-2">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">{{ $dokumen->judul }}</h2>
            <p class="text-sm text-slate-500 mt-1">Nomor: {{ $dokumen->nomor_dokumen ?? '-' }}</p>
        </div>
        <a href="{{ route('dokumen.edit', $dokumen->id) }}" class="px-4 py-2 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-lg text-sm font-medium transition-colors">
            Edit Dokumen
        </a>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 max-w-4xl">
    <dl class="grid grid-cols-2 gap-6 text-sm mb-6">
        <div>
            <dt class="text-slate-500">Jenis Dokumen</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ $dokumen->jenisDokumen->nama ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Diunggah oleh</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ $dokumen->uploader->name ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Tanggal Dokumen</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ optional($dokumen->tanggal_dokumen)->format('d M Y') ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Status</dt>
            <dd class="mt-1">
                <span class="px-2.5 py-1 bg-blue-50 text-blue-600 text-xs font-medium rounded-full">{{ ucfirst(str_replace('_', ' ', $dokumen->status)) }}</span>
            </dd>
        </div>
    </dl>

    @if($dokumen->deskripsi)
        <div class="mb-6">
            <dt class="text-slate-500 text-sm mb-1">Deskripsi</dt>
            <dd class="text-slate-700 text-sm">{{ $dokumen->deskripsi }}</dd>
        </div>
    @endif

    @if($dokumen->file_path)
        <a href="{{ route('dokumen.download', $dokumen->id) }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Unduh Berkas
        </a>
    @endif

    @if($dokumen->approvals->isNotEmpty())
        <div class="mt-8 pt-6 border-t border-slate-100">
            <h3 class="text-sm font-semibold text-slate-800 mb-3">Riwayat Approval</h3>
            <ul class="space-y-2 text-sm">
                @foreach($dokumen->approvals as $approval)
                    <li class="flex justify-between text-slate-600">
                        <span>{{ $approval->approver->name ?? '-' }}</span>
                        <span>{{ ucfirst($approval->status) }} &middot; {{ optional($approval->tanggal_keputusan)->format('d M Y') ?? 'Menunggu' }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($dokumen->versiDokumen->isNotEmpty())
        <div class="mt-8 pt-6 border-t border-slate-100">
            <h3 class="text-sm font-semibold text-slate-800 mb-3">Versi Dokumen</h3>
            <p class="text-xs text-slate-500 mb-3">
                Berkas yang ditampilkan di atas selalu versi paling mutakhir. Versi lawas berikut tetap tersimpan untuk keperluan audit.
            </p>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="py-2 font-medium">Versi</th>
                        <th class="py-2 font-medium">Diunggah oleh</th>
                        <th class="py-2 font-medium">Tanggal</th>
                        <th class="py-2 font-medium text-right">Berkas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dokumen->versiDokumen as $versi)
                        <tr class="border-b border-slate-50 last:border-0">
                            <td class="py-2 text-slate-700">Versi {{ $versi->nomor_versi }}</td>
                            <td class="py-2 text-slate-600">{{ $versi->pengunggah->name ?? '-' }}</td>
                            <td class="py-2 text-slate-600">{{ $versi->created_at->format('d M Y H:i') }}</td>
                            <td class="py-2 text-right">
                                <a href="{{ route('dokumen.download-versi', [$dokumen->id, $versi->id_versi]) }}" class="text-blue-600 hover:underline">Download</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection