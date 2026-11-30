<?php

namespace Database\Seeders;

use App\Models\JadwalKapster;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $hariKerja = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        
        // Jadwal untuk Kapster 1 (Joko)
        foreach ($hariKerja as $hari) {
            JadwalKapster::create([
                'kapster_id' => 1,
                'hari' => $hari,
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '17:00:00',
                'tersedia' => true,
            ]);
        }

        // Jadwal untuk Kapster 2 (Rian)
        foreach ($hariKerja as $hari) {
            JadwalKapster::create([
                'kapster_id' => 2,
                'hari' => $hari,
                'jam_mulai' => '12:00:00',
                'jam_selesai' => '20:00:00',
                'tersedia' => true,
            ]);
        }
    }
}