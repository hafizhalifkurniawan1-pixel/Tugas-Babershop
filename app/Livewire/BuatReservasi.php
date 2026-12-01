<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Mitra;
use App\Models\Layanan;
use App\Models\Kapster;
use App\Models\Reservasi;
use App\Models\DetailReservasi;
use Illuminate\Support\Facades\Auth;

class BuatReservasi extends Component
{
    public $mitra, $layanans, $kapsters;
    public $selectedLayanan = '', $selectedKapster = '', $tanggal_reservasi = '', $jam_mulai = '', $catatan = '';

    public function mount($mitra_id)
    {
        $this->mitra = Mitra::findOrFail($mitra_id);
        $this->layanans = Layanan::where('mitra_id', $mitra_id)->where('status', 'aktif')->get();
        $this->kapsters = Kapster::where('mitra_id', $mitra_id)->where('status', 'aktif')->get();
    }

    public function simpan()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Silakan login atau daftar akun terlebih dahulu.');
            return redirect()->route('login');
        }

        $this->validate([
            'selectedLayanan' => 'required|exists:layanan,id',
            'selectedKapster' => 'required|exists:kapster,id',
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required',
        ]);

        $res = Reservasi::create([
            'pelanggan_id' => Auth::id(),
            'kapster_id' => $this->selectedKapster,
            'tanggal_reservasi' => $this->tanggal_reservasi,
            'jam_mulai' => $this->jam_mulai,
            'jam_selesai' => $this->jam_mulai,
            'status' => 'menunggu',
            'catatan' => $this->catatan,
        ]);

        $layanan = Layanan::find($this->selectedLayanan);
        DetailReservasi::create([
            'reservasi_id' => $res->id,
            'layanan_id' => $layanan->id,
            'harga_satuan' => $layanan->harga,
            'jumlah' => 1,
        ]);

        session()->flash('message', 'Reservasi berhasil dibuat!');
        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.buat-reservasi')->layout('layouts.app');
    }
}