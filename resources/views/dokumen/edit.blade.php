@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Edit Dokumen</h2>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 max-w-4xl">
    <form action="{{ route('dokumen.update', $dokumen->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-6">
            <!-- Judul Dokumen -->
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Judul Dokumen <span class="text-red-500">*</span></label>
                <input type="text" name="judul" required value="{{ old('judul', $dokumen->judul) }}" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                @error('judul') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Jenis Dokumen -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Dokumen <span class="text-red-500">*</span></label>
                <select name="jenis_dokumen_id" required class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white">
                    <option value="">Pilih Jenis Dokumen...</option>
                    @foreach($jenisDokumen as $jenis)
                        <option value="{{ $jenis->id }}" @selected(old('jenis_dokumen_id', $dokumen->jenis_dokumen_id) == $jenis->id)>{{ $jenis->nama }}</option>
                    @endforeach
                </select>
                @error('jenis_dokumen_id') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Tanggal Dokumen -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Dokumen</label>
                <input type="date" name="tanggal_dokumen" value="{{ old('tanggal_dokumen', optional($dokumen->tanggal_dokumen)->format('Y-m-d')) }}" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi / Keterangan</label>
            <textarea name="deskripsi" rows="3" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">{{ old('deskripsi', $dokumen->deskripsi) }}</textarea>
        </div>

        <!-- File Upload -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Ganti File Dokumen</label>
            @if($dokumen->file_path)
                <p class="text-xs text-slate-500 mb-2">File saat ini: <a href="{{ route('dokumen.download', $dokumen->id) }}" class="text-blue-600 hover:underline">Unduh berkas</a></p>
            @endif
            <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 flex flex-col items-center justify-center bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer relative">
                <svg class="w-10 h-10 text-blue-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                <p class="text-slate-700 font-medium mb-1">Klik untuk mengganti file (opsional)</p>
                <p class="text-xs text-slate-500">Maksimal 10MB (PDF, JPG, PNG)</p>
                <input type="file" name="file_dokumen" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
            </div>
            @error('file_dokumen') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Buttons -->
        <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
            <a href="{{ route('dokumen.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-medium text-sm transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-[#10b981] hover:bg-[#059669] text-white rounded-lg font-medium text-sm transition-colors">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection