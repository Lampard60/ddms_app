<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';

    protected $fillable = ['dokumen_id', 'nomor_surat', 'tujuan_surat', 'perihal', 'tanggal_surat'];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];

    public function dokumen(): BelongsTo
    {
        return $this->belongsTo(Dokumen::class);
    }
}