<?php

namespace App\Traits;

use App\Models\Riwayat;

trait LogsRiwayat
{
    /**
     * Catat riwayat aktivitas ke database.
     *
     * @param string $aksi Contoh: 'Surat Masuk dibuat'
     * @param \App\Models\Dokumen|null $dokumen
     * @param string|null $keterangan
     */
    public function catatRiwayat($aksi, $dokumen = null, $keterangan = null)
    {
        Riwayat::create([
            'user_id'    => auth()->id(), // Mengambil ID user yang sedang login
            'dokumen_id' => $dokumen ? $dokumen->id : null,
            'aktivitas'  => $aksi,
            'keterangan' => $keterangan,
        ]);
    }
}