<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\User;

class ApprovalDispatcher
{
    /**
     * Jalankan proses distribusi atau pengajuan approval dokumen.
     */
    public function dispatchFor($dokumen)
    {
        // 1. Ubah status di tabel dokumen menjadi menunggu_approval
        $dokumen->update(['status' => 'menunggu_approval']);

        // 2. Cari akun yang bertugas sebagai approver (mengambil approver pertama di database)
        $approver = User::where('role', 'approver')->first();

        // 3. Masukkan data ke tabel approval jika akun approver ditemukan
        if ($approver) {
            Approval::create([
                'dokumen_id'  => $dokumen->id,
                'approver_id' => $approver->id,
                'status'      => 'menunggu', // Sesuai dengan ENUM di migration
            ]);
        }
    }
}