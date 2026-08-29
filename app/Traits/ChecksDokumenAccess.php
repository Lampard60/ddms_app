<?php

namespace App\Traits;

use App\Models\Approval;
use App\Models\Dokumen;

trait ChecksDokumenAccess
{
    /**
     * Cek apakah user yang sedang login boleh mengakses/mengunduh berkas dokumen ini.
     *
     * Sesuai Matriks Hak Akses (SRS 3.5):
     * - Admin: selalu boleh.
     * - Pengguna: boleh (sejalan dengan perilaku modul lain di aplikasi ini yang menampilkan
     *   seluruh dokumen ke semua pengguna, bukan hanya milik sendiri).
     * - Approver: hanya boleh untuk dokumen yang pernah/sedang ditugaskan approval kepadanya
     *   (baris matriks: "Download Dokumen ... Approver *" = berdasarkan kewenangan yang diberikan).
     */
    protected function bolehAksesDokumen(Dokumen $dokumen): bool
    {
        $user = auth()->user();

        if (in_array($user->role, ['admin', 'pengguna'])) {
            return true;
        }

        if ($user->role === 'approver') {
            return Approval::where('dokumen_id', $dokumen->id)
                ->where('approver_id', $user->id)
                ->exists();
        }

        return false;
    }
}