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
    }
}