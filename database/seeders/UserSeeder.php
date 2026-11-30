<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        User::create([
            'nama' => 'Admin Sistem',
            'email' => 'admin@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        // 2. Pemilik Barbershop (Mitra)
        User::create([
            'nama' => 'Budi Pemilik',
            'email' => 'mitra@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'mitra',
            'status' => 'aktif',
        ]);

        // 3. Kapster
        User::create([
            'nama' => 'Joko Kapster',
            'email' => 'kapster@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'kapster',
            'status' => 'aktif',
        ]);

        // 4. Pelanggan
        User::create([
            'nama' => 'Andi Pelanggan',
            'email' => 'pelanggan@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);
    }
}