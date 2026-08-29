@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('riwayat.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke riwayat aktivitas</a>
    <h2 class="text-2xl font-bold text-slate-800 mt-2">Detail Aktivitas</h2>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 max-w-2xl">
    <dl class="grid grid-cols-2 gap-6 text-sm">
        <div>
            <dt class="text-slate-500">Waktu</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ $riwayat->created_at->format('d M Y, H:i') }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Pengguna</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ $riwayat->user->name ?? 'Sistem' }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Aktivitas</dt>
            <dd class="mt-1">
                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-medium rounded">{{ $riwayat->aktivitas }}</span>
            </dd>
        </div>
        <div>
            <dt class="text-slate-500">Dokumen Terkait</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ $riwayat->dokumen->judul ?? '-' }}</dd>
        </div>
    </dl>

    @if($riwayat->keterangan)
        <div class="mt-6 pt-6 border-t border-slate-100">
            <dt class="text-slate-500 text-sm mb-1">Keterangan</dt>
            <dd class="text-slate-700 text-sm">{{ $riwayat->keterangan }}</dd>
        </div>
    @endif
</div>
@endsection