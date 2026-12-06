<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin yang akan menerima notifikasi "pengguna baru"
        User::updateOrCreate(
            ['email' => 'admin@ssologin.test'],
            [
                'name'     => 'Admin Aplikasi',
                'password' => 'password123',   // otomatis di-hash oleh cast 'hashed'
                'role'     => 'admin',
            ]
        );
    }
}
