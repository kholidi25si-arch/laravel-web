<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Akun Admin pertama dibuat lewat seeder.
     * Dicari berdasarkan username (unik), password di-hash otomatis oleh cast 'hashed'.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Admin', 'email' => 'admin@email.com',
            'password' => 'password123', 'role' => 'Admin']
        );

        User::updateOrCreate(
            ['username' => 'pemilik'],
            ['name' => 'Pemilik Hewan', 'email' => 'pemilik@gmail.com',
            'password' => 'password123', 'role' => 'Pemilik Hewan']
        );

        // Data contoh pasien hewan (untuk uji search, filter, pagination)
        $this->call(PasienHewanSeeder::class);
    }
}
