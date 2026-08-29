@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Riwayat Aktivitas</h2>
        <p class="text-sm text-slate-500 mt-1">Log sistem untuk memantau pergerakan dan aktivitas dokumen.</p>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-medium">No</th>
                    <th class="px-6 py-3 font-medium">Waktu</th>
                    <th class="px-6 py-3 font-medium">Pengguna</th>
                    <th class="px-6 py-3 font-medium">Aktivitas</th>
                    <th class="px-6 py-3 font-medium">Dokumen Terkait</th>
                    <th class="px-6 py-3 font-medium">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($riwayat as $index => $log)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-slate-500">{{ $riwayat->firstItem() + $index }}</td>
                    <td class="px-6 py-4 text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $log->user->name ?? 'Sistem' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-medium rounded">
                            {{ $log->aktivitas }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-slate-500">{{ $log->dokumen->judul ?? '-' }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $log->keterangan ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada riwayat aktivitas yang tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($riwayat->hasPages())
    <div class="px-6 py-4 border-t border-slate-200">
        {{ $riwayat->links() }}
    </div>
    @endif
</div>
@endsection