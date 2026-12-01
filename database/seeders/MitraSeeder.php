<?php

namespace Database\Seeders;

use App\Models\Mitra;
use Illuminate\Database\Seeder;

class MitraSeeder extends Seeder
{
    public function run(): void
    {
        Mitra::create([
            'owner_id' => 2,
            'nama_barbershop' => 'Gentlemen Cut',
            'deskripsi' => 'Barbershop khusus pria dengan pelayanan premium.',
            'alamat' => 'Jl. Merdeka No. 123, Jakarta',
            'no_telepon' => '081234567890',
            'jam_buka' => '09:00:00',
            'jam_tutup' => '21:00:00',
            'status' => 'aktif',
        ]);

        Mitra::create([
            'owner_id' => 5,
            'nama_barbershop' => 'Kings Barber',
            'deskripsi' => 'Spesialis potong fade dan grooming pria modern.',
            'alamat' => 'Jl. Sudirman No. 45, Banyuwangi',
            'no_telepon' => '089876543210',
            'jam_buka' => '10:00:00',
            'jam_tutup' => '21:00:00',
            'status' => 'aktif',
        ]);

        Mitra::create([
            'owner_id' => 6,
            'nama_barbershop' => 'Urban Blade Studio',
            'deskripsi' => 'Cukur klasik, hair spa, dan perawatan rambut pria.',
            'alamat' => 'Jl. Ahmad Yani No. 88, Banyuwangi',
            'no_telepon' => '085712345678',
            'jam_buka' => '09:00:00',
            'jam_tutup' => '21:30:00',
            'status' => 'aktif',
        ]);
    }
}
