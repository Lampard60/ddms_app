@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('pengguna.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke daftar pengguna</a>
    <div class="flex items-start justify-between mt-2">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">{{ $pengguna->name }}</h2>
            <p class="text-sm text-slate-500 mt-1">{{ $pengguna->email }}</p>
        </div>
        <a href="{{ route('pengguna.edit', $pengguna->id) }}" class="px-4 py-2 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-lg text-sm font-medium transition-colors">
            Edit Pengguna
        </a>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 max-w-2xl">
    <dl class="grid grid-cols-2 gap-6 text-sm">
        <div>
            <dt class="text-slate-500">Hak Akses</dt>
            <dd class="font-medium text-slate-800 mt-1 capitalize">{{ $pengguna->role }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Status</dt>
            <dd class="mt-1">
                @if($pengguna->status === 'aktif')
                    <span class="px-2.5 py-1 bg-green-100 text-green-600 text-xs font-medium rounded-full">Aktif</span>
                @else
                    <span class="px-2.5 py-1 bg-slate-100 text-slate-500 text-xs font-medium rounded-full">Nonaktif</span>
                @endif
            </dd>
        </div>
        <div>
            <dt class="text-slate-500">Terdaftar Sejak</dt>
            <dd class="font-medium text-slate-800 mt-1">{{ $pengguna->created_at->format('d M Y') }}</dd>
        </div>
    </dl>
</div>
@endsection