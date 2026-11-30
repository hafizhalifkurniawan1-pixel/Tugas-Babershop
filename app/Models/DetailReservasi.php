<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailReservasi extends Model
{
    protected $table = 'detail_reservasi';
    protected $fillable = ['reservasi_id', 'layanan_id', 'harga_satuan', 'jumlah'];

    public function reservasi() { return $this->belongsTo(Reservasi::class); }
    public function layanan() { return $this->belongsTo(Layanan::class); }
}