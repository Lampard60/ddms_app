<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VersiDokumen extends Model
{
    protected $table = 'versi_dokumen';

    protected $primaryKey = 'id_versi';

    protected $fillable = ['dokumen_id', 'file_path', 'nomor_versi', 'uploaded_by'];

    public function dokumen(): BelongsTo
    {
        return $this->belongsTo(Dokumen::class);
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}