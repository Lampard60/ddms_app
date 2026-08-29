@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Ajukan Surat Keluar</h2>
    <p class="text-sm text-slate-500 mt-1">Surat keluar akan berstatus "Menunggu Approval" setelah diajukan.</p>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 max-w-4xl">
    <form action="{{ route('surat-keluar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-2 gap-6">
            <!-- Nomor Surat -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Surat</label>
                <input type="text" disabled placeholder="[Dibuat Otomatis oleh Sistem]" class="w-full bg-slate-100 border border-slate-200 rounded-lg px-4 py-2.5 text-sm text-slate-500 cursor-not-allowed">
            </div>

            <!-- Tanggal Surat -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Surat <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_surat" required value="{{ date('Y-m-d') }}" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>
        </div>

        <!-- Tujuan Surat -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Tujuan Surat <span class="text-red-500">*</span></label>
            <input type="text" name="tujuan_surat" required placeholder="Contoh: PT. Mitra Jaya / Dinas Kesehatan" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>

        <!-- Perihal -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Perihal <span class="text-red-500">*</span></label>
            <input type="text" name="perihal" required placeholder="Tulis perihal atau inti surat..." class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>

        <!-- File Upload -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Unggah Draft Surat <span class="text-red-500">*</span></label>
            <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 flex flex-col items-center justify-center bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer relative">
                <svg class="w-10 h-10 text-blue-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                <p class="text-slate-700 font-medium mb-1">Klik untuk memilih file draft</p>
                <p class="text-xs text-slate-500">Maksimal 10MB (PDF, DOCX)</p>
                <input type="file" name="file_surat" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
            <a href="{{ route('surat-keluar.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-medium text-sm transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium text-sm transition-colors">Ajukan Approval</button>
        </div>
    </form>
</div>
@endsection