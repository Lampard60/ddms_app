<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun contoh untuk uji coba tampilan/login sesuai 3 role di SRS
     * (FR-USER-05): Admin, Pengguna, Approver. Password sama untuk
     * kemudahan uji coba prototype -- ganti/hapus sebelum ke produksi.
     */
    public function run(): void
    {
        $akun = [
            ['name' => 'Admin DDMS', 'email' => 'admin@ddms.test', 'role' => 'admin'],
            ['name' => 'Pengguna DDMS', 'email' => 'pengguna@ddms.test', 'role' => 'pengguna'],
            ['name' => 'Approver DDMS', 'email' => 'approver@ddms.test', 'role' => 'approver'],
        ];

        foreach ($akun as $item) {
            User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'role' => $item['role'],
                    'status' => 'aktif',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}