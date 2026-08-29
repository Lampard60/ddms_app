@extends('layouts.app')

@section('content')
<div class="mb-8">
    <!-- Mengambil nama user yang sedang login -->
    <h2 class="text-2xl font-bold text-slate-800">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}!</h2>
    <p class="text-slate-500 text-sm mt-1">Berikut ringkasan dokumen Anda hari ini.</p>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-4 gap-6 mb-8">
    <!-- Card 1 -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 flex justify-between items-center shadow-sm">
        <div>
            <p class="text-sm text-slate-500 font-medium mb-1">Semua Dokumen</p>
            <!-- Menampilkan Total Dokumen -->
            <h3 class="text-3xl font-bold text-slate-800">{{ number_format($totalDokumen, 0, ',', '.') }}</h3>
        </div>
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        </div>
    </div>
    
    <!-- Card 2 -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 flex justify-between items-center shadow-sm">
        <div>
            <p class="text-sm text-slate-500 font-medium mb-1">Dokumen Umum</p>
            <!-- Menampilkan Dokumen Umum -->
            <h3 class="text-3xl font-bold text-slate-800">{{ number_format($dokumenUmum, 0, ',', '.') }}</h3>
        </div>
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 flex justify-between items-center shadow-sm">
        <div>
            <p class="text-sm text-slate-500 font-medium mb-1">Surat Masuk</p>
            <!-- Menampilkan Total Surat Masuk -->
            <h3 class="text-3xl font-bold text-slate-800">{{ number_format($suratMasuk, 0, ',', '.') }}</h3>
        </div>
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        </div>
    </div>

    <!-- Card 4 (Highlighted) -->
    <div class="bg-amber-50 rounded-xl border border-amber-200 p-5 flex justify-between items-center shadow-sm">
        <div>
            <p class="text-sm text-amber-600 font-medium mb-1">Approval Menunggu</p>
            <!-- Menampilkan Total Approval yang menunggu -->
            <h3 class="text-3xl font-bold text-amber-500">{{ number_format($approvalMenunggu, 0, ',', '.') }}</h3>
        </div>
        <div class="w-12 h-12 bg-white text-amber-500 rounded-lg flex items-center justify-center border border-amber-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
    </div>
</div>

<!-- Recent Documents Table -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200">
        <h3 class="font-bold text-slate-800">Daftar Dokumen Terbaru</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-medium">No</th>
                    <th class="px-6 py-3 font-medium">Judul Dokumen</th>
                    <th class="px-6 py-3 font-medium">Jenis</th>
                    <th class="px-6 py-3 font-medium">Tanggal</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <!-- Looping data dokumen terbaru dari controller -->
                @forelse($dokumenTerbaru as $index => $dok)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $dok->judul }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $dok->jenisDokumen->nama ?? '-' }}</td>
                    <td class="px-6 py-4 text-slate-500">
                        {{ $dok->tanggal_dokumen ? $dok->tanggal_dokumen->format('d M Y') : $dok->created_at->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        @if($dok->status === 'disetujui')
                            <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-medium rounded-full">Disetujui</span>
                        @elseif(in_array($dok->status, ['menunggu', 'menunggu_approval']))
                            <span class="px-3 py-1 bg-amber-100 text-amber-600 text-xs font-medium rounded-full">Menunggu</span>
                        @elseif($dok->status === 'ditolak')
                            <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-medium rounded-full">Ditolak</span>
                        @else
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-medium rounded-full uppercase">{{ str_replace('_', ' ', $dok->status) }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada dokumen terbaru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection