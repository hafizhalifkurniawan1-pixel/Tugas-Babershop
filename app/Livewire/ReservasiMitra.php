<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Reservasi;
use App\Models\Mitra;
use Illuminate\Support\Facades\Auth;

class ReservasiMitra extends Component
{
    public $reservasis;

    public function mount()
    {
        $this->loadReservasi();
    }

    public function loadReservasi()
    {
        $mitra = Mitra::where('owner_id', Auth::id())->first();
        if ($mitra) {
            // Mengambil reservasi yang kapsternya milik mitra ini
            $this->reservasis = Reservasi::whereHas('kapster', function($q) use ($mitra) {
                $q->where('mitra_id', $mitra->id);
            })->with(['pelanggan', 'kapster', 'detailReservasis.layanan'])->latest()->get();
        } else {
            $this->reservasis = collect();
        }
    }

    public function ubahStatus($id, $status)
    {
        $reservasi = Reservasi::find($id);
        $reservasi->update(['status' => $status]);
        $this->loadReservasi();
        session()->flash('message', 'Status reservasi berhasil diubah menjadi ' . $status);
    }

    public function render()
    {
        return view('livewire.reservasi-mitra')->layout('layouts.app');
    }
}