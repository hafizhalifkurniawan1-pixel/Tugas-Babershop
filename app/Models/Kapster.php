<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kapster extends Model
{
    protected $table = 'kapster';
    protected $fillable = ['mitra_id', 'nama', 'foto', 'keahlian', 'no_telepon', 'status'];

    public function mitra() { return $this->belongsTo(Mitra::class); }
    public function jadwals() { return $this->hasMany(JadwalKapster::class); }
    public function reservasis() { return $this->hasMany(Reservasi::class); }
}