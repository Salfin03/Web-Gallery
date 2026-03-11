<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@test.com',
        ], [
            'username' => 'admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('admin123'),
            'nama_lengkap' => 'Administrator Galeri',
            'alamat' => 'Malang City',  
            'role' => 'admin',
        ]);

        User::updateOrCreate([
            'email' => 'user@test.com',
        ], [
            'username' => 'user',
            'email' => 'user@test.com',
            'password' => Hash::make('user12345'),
            'nama_lengkap' => 'User Galeri',
            'alamat' => 'Malang City',
            'role' => 'pengguna',
        ]);
    }
}