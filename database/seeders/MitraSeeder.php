<?php

namespace Database\Seeders;

use App\Models\Mitra;
use Illuminate\Database\Seeder;

class MitraSeeder extends Seeder
{
    public function run(): void
    {
        Mitra::create([
            'owner_id' => 2, // ID Budi Pemilik
            'nama_barbershop' => 'Gentlemen Cut',
            'deskripsi' => 'Barbershop khusus pria dengan pelayanan premium.',
            'alamat' => 'Jl. Merdeka No. 123, Jakarta',
            'no_telepon' => '081234567890',
            'jam_buka' => '09:00:00',
            'jam_tutup' => '21:00:00',
            'status' => 'aktif',
        ]);
    }
}