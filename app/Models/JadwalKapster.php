<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKapster extends Model
{
    protected $table = 'jadwal_kapster';
    protected $fillable = ['kapster_id', 'hari', 'jam_mulai', 'jam_selesai', 'tersedia'];

    public function kapster() { return $this->belongsTo(Kapster::class); }
}