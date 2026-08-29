<?php

namespace Database\Seeders;

use App\Models\JenisDokumen;
use Illuminate\Database\Seeder;

class JenisDokumenSeeder extends Seeder
{
    public function run(): void
    {
        $jenis = [
            ['nama' => 'Dokumen Umum', 'deskripsi' => 'Dokumen internal umum', 'is_bawaan' => true],
            ['nama' => 'Surat Keputusan', 'deskripsi' => 'SK resmi organisasi', 'is_bawaan' => true],
            ['nama' => 'Kontrak', 'deskripsi' => 'Perjanjian/kontrak kerja sama', 'is_bawaan' => true],
        ];

        foreach ($jenis as $item) {
            JenisDokumen::updateOrCreate(['nama' => $item['nama']], $item);
        }
    }
}