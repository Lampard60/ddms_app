@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('surat-keluar.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke daftar surat keluar</a>
    <div class="flex items-start justify-between mt-2">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">{{ $suratKeluar->perihal }}</h2>
            <p class="text-sm text-slate-500 mt-1">Nomor: {{ $suratKeluar->nomor_surat }}</p>
        </div>
        <a href="{{ route('surat-keluar.edit', $suratKeluar->id) }}" class="px-4 py-2 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-lg text-sm font-medium transition-colors">
            Edit Surat
        </a>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 max-w-4xl">
    <dl class="grid grid-cols-2 gap-6 text-sm mb-6">
        <div>
            <dt class="text-slate-500">Tujuan Surat</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ $suratKeluar->tujuan_surat }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Tanggal Surat</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ $suratKeluar->tanggal_surat->format('d M Y') }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Diajukan oleh</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ $suratKeluar->dokumen->uploader->name ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Status</dt>
            <dd class="mt-1">
                <span class="px-2.5 py-1 bg-blue-50 text-blue-600 text-xs font-medium rounded-full">{{ ucfirst(str_replace('_', ' ', $suratKeluar->dokumen->status ?? '-')) }}</span>
            </dd>
        </div>
    </dl>

    @if($suratKeluar->dokumen && $suratKeluar->dokumen->file_path)
        <a href="{{ route('dokumen.download', $suratKeluar->dokumen->id) }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Lihat Draft Surat
        </a>
    @endif
</div>
@endsection