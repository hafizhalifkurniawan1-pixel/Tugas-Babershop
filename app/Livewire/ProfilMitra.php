<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Mitra;
use Illuminate\Support\Facades\Auth;

class ProfilMitra extends Component
{
    public $mitra;
    public $nama_barbershop, $deskripsi, $alamat, $no_telepon, $email, $jam_buka, $jam_tutup;

    public function mount()
    {
        $this->mitra = Mitra::where('owner_id', Auth::id())->firstOrFail();
        
        $this->nama_barbershop = $this->mitra->nama_barbershop;
        $this->deskripsi = $this->mitra->deskripsi;
        $this->alamat = $this->mitra->alamat;
        $this->no_telepon = $this->mitra->no_telepon;
        $this->email = $this->mitra->email;
        $this->jam_buka = $this->mitra->jam_buka;
        $this->jam_tutup = $this->mitra->jam_tutup;
    }

    public function simpan()
    {
        $this->validate([
            'nama_barbershop' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jam_buka' => 'required',
            'jam_tutup' => 'required|after:jam_buka',
        ]);

        $this->mitra->update([
            'nama_barbershop' => $this->nama_barbershop,
            'deskripsi' => $this->deskripsi,
            'alamat' => $this->alamat,
            'no_telepon' => $this->no_telepon,
            'email' => $this->email,
            'jam_buka' => $this->jam_buka,
            'jam_tutup' => $this->jam_tutup,
        ]);

        session()->flash('message', 'Profil Barbershop berhasil diperbarui!');
    }

    public function render()
    {
        return view('livewire.profil-mitra')->layout('layouts.app');
    }
}