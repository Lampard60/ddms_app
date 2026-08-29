@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Edit Surat Masuk</h2>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 max-w-4xl">
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-600">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('surat-masuk.update', $suratMasuk->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-6">
            <!-- Nomor Surat -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Surat</label>
                <input type="text" disabled value="{{ $suratMasuk->nomor_surat }}" class="w-full bg-slate-100 border border-slate-200 rounded-lg px-4 py-2.5 text-sm text-slate-500 cursor-not-allowed">
            </div>

            <!-- Asal Surat -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Asal Surat <span class="text-red-500">*</span></label>
                <input type="text" name="asal_surat" required value="{{ old('asal_surat', $suratMasuk->asal_surat) }}" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <!-- Tanggal Surat -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Surat <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_surat" required value="{{ old('tanggal_surat', optional($suratMasuk->dokumen->tanggal_dokumen ?? null)->format('Y-m-d')) }}" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>

            <!-- Tanggal Diterima -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Diterima <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_diterima" required value="{{ old('tanggal_diterima', optional($suratMasuk->tanggal_diterima)->format('Y-m-d')) }}" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>
        </div>

        <!-- Perihal -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Perihal <span class="text-red-500">*</span></label>
            <input type="text" name="perihal" required value="{{ old('perihal', $suratMasuk->perihal) }}" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>

        <!-- Catatan -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Catatan</label>
            <textarea name="catatan" rows="3" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">{{ old('catatan', $suratMasuk->dokumen->deskripsi ?? '') }}</textarea>
        </div>

        <!-- File Upload -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Ganti Berkas Surat</label>
            @if($suratMasuk->dokumen && $suratMasuk->dokumen->file_path)
                <p class="text-xs text-slate-500 mb-2">File saat ini: <a href="{{ route('dokumen.download', $suratMasuk->dokumen->id) }}" class="text-blue-600 hover:underline">Unduh berkas</a></p>
            @endif
            <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 flex flex-col items-center justify-center bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer relative">
                <svg class="w-10 h-10 text-blue-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                <p class="text-slate-700 font-medium mb-1">Klik untuk mengganti file (opsional)</p>
                <p class="text-xs text-slate-500">Maksimal 10MB (PDF, JPG, PNG)</p>
                <input type="file" name="file_surat" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
            <a href="{{ route('surat-masuk.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-medium text-sm transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium text-sm transition-colors">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection