<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Layanan;
use App\Models\Mitra;
use Illuminate\Support\Facades\Auth;

class KelolaLayanan extends Component
{
    public $layanans;
    public $nama, $deskripsi, $durasi_menit, $harga;
    public $layanan_id;
    public $isEdit = false;

    public function mount()
    {
        $this->loadLayanan();
    }

    public function loadLayanan()
    {
        $mitra = Mitra::where('owner_id', Auth::id())->first();
        if ($mitra) {
            $this->layanans = Layanan::where('mitra_id', $mitra->id)->get();
        } else {
            $this->layanans = collect(); // Jika user bukan mitra
        }
    }

    public function resetForm()
    {
        $this->nama = '';
        $this->deskripsi = '';
        $this->durasi_menit = '';
        $this->harga = '';
        $this->layanan_id = null;
        $this->isEdit = false;
    }

    public function simpan()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'durasi_menit' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
        ]);

        $mitra = Mitra::where('owner_id', Auth::id())->firstOrFail();

        if ($this->isEdit) {
            $layanan = Layanan::find($this->layanan_id);
            $layanan->update([
                'nama' => $this->nama,
                'deskripsi' => $this->deskripsi,
                'durasi_menit' => $this->durasi_menit,
                'harga' => $this->harga,
            ]);
        } else {
            Layanan::create([
                'mitra_id' => $mitra->id,
                'nama' => $this->nama,
                'deskripsi' => $this->deskripsi,
                'durasi_menit' => $this->durasi_menit,
                'harga' => $this->harga,
                'status' => 'aktif'
            ]);
        }

        $this->resetForm();
        $this->loadLayanan();
        session()->flash('message', 'Data Layanan berhasil disimpan!');
    }

    public function edit($id)
    {
        $layanan = Layanan::find($id);
        $this->layanan_id = $layanan->id;
        $this->nama = $layanan->nama;
        $this->deskripsi = $layanan->deskripsi;
        $this->durasi_menit = $layanan->durasi_menit;
        $this->harga = $layanan->harga;
        $this->isEdit = true;
    }

    public function hapus($id)
    {
        Layanan::find($id)->delete();
        $this->loadLayanan();
        session()->flash('message', 'Layanan berhasil dihapus!');
    }

    public function render()
    {
        return view('livewire.kelola-layanan')->layout('layouts.app');
    }
}