<?php

namespace App\Traits;

use App\Models\Dokumen;
use App\Models\VersiDokumen;

trait ManagesVersiDokumen
{
    /**
     * Simpan file yang sedang aktif pada $dokumen sebagai satu baris riwayat versi,
     * SEBELUM file tersebut digantikan oleh file baru.
     *
     * Sesuai FR-DOC-07: file lama tidak boleh dihapus/ditimpa saat dokumen diperbarui.
     * File fisik lama dibiarkan tetap ada di storage (tidak dipanggil Storage::delete()),
     * hanya path-nya yang dicatat di tabel versi_dokumen supaya bisa diunduh lagi nanti.
     *
     * Panggil method ini SEBELUM meng-update kolom file_path pada $dokumen.
     */
    protected function simpanVersiLama(Dokumen $dokumen): ?VersiDokumen
    {
        if (! $dokumen->file_path) {
            // Belum ada file sebelumnya, tidak ada yang perlu diarsipkan sebagai versi.
            return null;
        }

        $nomorVersiBerikutnya = (int) VersiDokumen::where('dokumen_id', $dokumen->id)->max('nomor_versi') + 1;

        return VersiDokumen::create([
            'dokumen_id' => $dokumen->id,
            'file_path' => $dokumen->file_path,
            'nomor_versi' => $nomorVersiBerikutnya,
            'uploaded_by' => auth()->id(),
        ]);
    }
}
