<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $fillable = ['pelanggan_id', 'kapster_id', 'tanggal_reservasi', 'jam_mulai', 'jam_selesai', 'status', 'catatan'];

    public function pelanggan() { return $this->belongsTo(User::class, 'pelanggan_id'); }
    public function kapster() { return $this->belongsTo(Kapster::class); }
    public function detailReservasis() { return $this->hasMany(DetailReservasi::class); }
}