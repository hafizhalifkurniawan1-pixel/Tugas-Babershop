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
    }
}