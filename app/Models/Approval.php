<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Approval extends Model
{
    protected $table = 'approval';

    protected $fillable = ['dokumen_id', 'approver_id', 'status', 'catatan', 'tanggal_keputusan'];

    protected $casts = [
        'tanggal_keputusan' => 'datetime',
    ];

    public function dokumen(): BelongsTo
    {
        return $this->belongsTo(Dokumen::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}