<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';

    protected $fillable = ['dokumen_id', 'nomor_surat', 'asal_surat', 'perihal', 'tanggal_diterima'];

    protected $casts = [
        'tanggal_diterima' => 'date',
    ];

    public function dokumen(): BelongsTo
    {
        return $this->belongsTo(Dokumen::class);
    }
}