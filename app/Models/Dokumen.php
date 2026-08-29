<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Dokumen extends Model
{
    protected $table = 'dokumen';

    protected $fillable = [
        'judul',
        'nomor_dokumen',
        'jenis_dokumen_id',
        'user_id',
        'tanggal_dokumen',
        'deskripsi',
        'file_path',
        'status',
    ];

    protected $casts = [
        'tanggal_dokumen' => 'date',
    ];

    public function jenisDokumen(): BelongsTo
    {
        return $this->belongsTo(JenisDokumen::class, 'jenis_dokumen_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function suratMasuk(): HasOne
    {
        return $this->hasOne(SuratMasuk::class);
    }

    public function suratKeluar(): HasOne
    {
        return $this->hasOne(SuratKeluar::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(Riwayat::class);
    }

    public function versiDokumen(): HasMany
    {
        return $this->hasMany(VersiDokumen::class)->orderByDesc('nomor_versi');
    }
}