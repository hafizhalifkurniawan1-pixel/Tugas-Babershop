<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $fillable = ['mitra_id', 'nama', 'deskripsi', 'durasi_menit', 'harga', 'status'];

    public function mitra() { return $this->belongsTo(Mitra::class); }
    public function detailReservasis() { return $this->hasMany(DetailReservasi::class); }
}