<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin (Full Akses: Lihat, Tambah, Ubah, Hapus)
        User::updateOrCreate(
            ['email' => 'admin@eventcraft.com'],
            [
                'name'     => 'Syakil Gufran (Admin)',
                'role'     => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Akun Staff / Petugas (Role ke-2: Lihat, Tambah, Ubah - Tanpa Hapus)
        User::updateOrCreate(
            ['email' => 'staff@eventcraft.com'],
            [
                'name'     => 'Petugas EventCraft (Staff)',
                'role'     => 'staff',
                'password' => 'staff123', // akan otomatis di-hash via User model $casts password => hashed
            ]
        );
    }
}
