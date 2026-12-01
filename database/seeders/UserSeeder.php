<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin Sistem',
            'email' => 'admin@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Budi Pemilik',
            'email' => 'mitra@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'mitra',
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Joko Kapster',
            'email' => 'kapster@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'kapster',
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Andi Pelanggan',
            'email' => 'pelanggan@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Andi Pemilik',
            'email' => 'mitra2@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'mitra',
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Rizky Pemilik',
            'email' => 'mitra3@barbershop.test',
            'password' => Hash::make('password'),
            'role' => 'mitra',
            'status' => 'aktif',
        ]);
    }
}
