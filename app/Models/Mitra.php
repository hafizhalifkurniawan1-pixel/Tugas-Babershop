<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $table = 'mitra';
    protected $fillable = ['owner_id', 'nama_barbershop', 'deskripsi', 'alamat', 'latitude', 'longitude', 'no_telepon', 'email', 'logo', 'jam_buka', 'jam_tutup', 'status'];

    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }
    public function layanans() { return $this->hasMany(Layanan::class); }
    public function kapsters() { return $this->hasMany(Kapster::class); }
}