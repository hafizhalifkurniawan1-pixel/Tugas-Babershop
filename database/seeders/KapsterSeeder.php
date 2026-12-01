<?php

namespace Database\Seeders;

use App\Models\Kapster;
use Illuminate\Database\Seeder;

class KapsterSeeder extends Seeder
{
    public function run(): void
    {
        Kapster::create([
            'mitra_id' => 1,
            'nama' => 'Joko',
            'keahlian' => 'Fade, Pompadour',
            'no_telepon' => '089876543210',
            'status' => 'aktif',
        ]);

        Kapster::create([
            'mitra_id' => 1,
            'nama' => 'Rian',
            'keahlian' => 'Undercut, Classic',
            'no_telepon' => '089876543211',
            'status' => 'aktif',
        ]);

        Kapster::create([
            'mitra_id' => 2,
            'nama' => 'Dimas',
            'keahlian' => 'Skin Fade, Crop Cut',
            'no_telepon' => '081211112222',
            'status' => 'aktif',
        ]);

        Kapster::create([
            'mitra_id' => 2,
            'nama' => 'Bagas',
            'keahlian' => 'Beard Grooming, Taper',
            'no_telepon' => '081211112223',
            'status' => 'aktif',
        ]);

        Kapster::create([
            'mitra_id' => 3,
            'nama' => 'Fajar',
            'keahlian' => 'Classic Cut, Side Part',
            'no_telepon' => '085733334444',
            'status' => 'aktif',
        ]);

        Kapster::create([
            'mitra_id' => 3,
            'nama' => 'Gilang',
            'keahlian' => 'Hair Spa, Mullet Modern',
            'no_telepon' => '085733334445',
            'status' => 'aktif',
        ]);
    }
}
