<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        Layanan::create([
            'mitra_id' => 1,
            'nama' => 'Potong Rambut Reguler',
            'deskripsi' => 'Potong rambut standar dengan pencucian.',
            'durasi_menit' => 30,
            'harga' => 50000,
            'status' => 'aktif'
        ]);

        Layanan::create([
            'mitra_id' => 1,
            'nama' => 'Cuci + Cukur Jenggot',
            'deskripsi' => 'Perawatan lengkap rambut dan jenggot.',
            'durasi_menit' => 45,
            'harga' => 75000,
            'status' => 'aktif'
        ]);

        Layanan::create([
            'mitra_id' => 1,
            'nama' => 'Hair Tattoo',
            'deskripsi' => 'Tato rambut sementara untuk gaya maskulin.',
            'durasi_menit' => 60,
            'harga' => 100000,
            'status' => 'aktif'
        ]);

        Layanan::create([
            'mitra_id' => 2,
            'nama' => 'Skin Fade + Styling',
            'deskripsi' => 'Potongan fade presisi dengan pomade premium.',
            'durasi_menit' => 45,
            'harga' => 60000,
            'status' => 'aktif'
        ]);

        Layanan::create([
            'mitra_id' => 2,
            'nama' => 'Beard Trim & Hot Towel',
            'deskripsi' => 'Perapihan jenggot dan kumis dengan handuk hangat.',
            'durasi_menit' => 30,
            'harga' => 40000,
            'status' => 'aktif'
        ]);

        Layanan::create([
            'mitra_id' => 3,
            'nama' => 'Classic Gentleman Cut',
            'deskripsi' => 'Potongan klasik rapi + pijat kepala ringan.',
            'durasi_menit' => 40,
            'harga' => 55000,
            'status' => 'aktif'
        ]);

        Layanan::create([
            'mitra_id' => 3,
            'nama' => 'Hair Spa & Creambath Pria',
            'deskripsi' => 'Perawatan nutrisi kulit kepala dan rambut.',
            'durasi_menit' => 60,
            'harga' => 85000,
            'status' => 'aktif'
        ]);
    }
}
