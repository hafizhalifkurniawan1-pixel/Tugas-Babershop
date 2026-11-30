<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\JadwalKapster;
use App\Models\Kapster;
use App\Models\Mitra;
use Illuminate\Support\Facades\Auth;

class KelolaJadwal extends Component
{
    public $kapsters;
    public $jadwals;
    public $selectedKapster = '';
    
    public $hari = '';
    public $jam_mulai = '';
    public $jam_selesai = '';
    public $isEdit = false;
    public $jadwal_id;

    public function mount()
    {
        $mitra = Mitra::where('owner_id', Auth::id())->first();
        if ($mitra) {
            $this->kapsters = Kapster::where('mitra_id', $mitra->id)->get();
        } else {
            $this->kapsters = collect();
        }
        $this->jadwals = collect();
    }

    public function updatedSelectedKapster()
    {
        $this->loadJadwal();
    }

    public function loadJadwal()
    {
        if ($this->selectedKapster) {
            $this->jadwals = JadwalKapster::where('kapster_id', $this->selectedKapster)->get();
        } else {
            $this->jadwals = collect();
        }
    }

    public function resetForm()
    {
        $this->hari = '';
        $this->jam_mulai = '';
        $this->jam_selesai = '';
        $this->jadwal_id = null;
        $this->isEdit = false;
    }

    public function simpan()
    {
        $this->validate([
            'selectedKapster' => 'required',
            'hari' => 'required|string',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        if ($this->isEdit) {
            $jadwal = JadwalKapster::find($this->jadwal_id);
            $jadwal->update([
                'hari' => $this->hari,
                'jam_mulai' => $this->jam_mulai,
                'jam_selesai' => $this->jam_selesai,
            ]);
        } else {
            JadwalKapster::create([
                'kapster_id' => $this->selectedKapster,
                'hari' => $this->hari,
                'jam_mulai' => $this->jam_mulai,
                'jam_selesai' => $this->jam_selesai,
                'tersedia' => true
            ]);
        }

        $this->resetForm();
        $this->loadJadwal();
        session()->flash('message', 'Jadwal berhasil disimpan!');
    }

    public function edit($id)
    {
        $jadwal = JadwalKapster::find($id);
        $this->jadwal_id = $jadwal->id;
        $this->hari = $jadwal->hari;
        $this->jam_mulai = $jadwal->jam_mulai;
        $this->jam_selesai = $jadwal->jam_selesai;
        $this->isEdit = true;
    }

    public function hapus($id)
    {
        JadwalKapster::find($id)->delete();
        $this->loadJadwal();
        session()->flash('message', 'Jadwal berhasil dihapus!');
    }

    public function render()
    {
        return view('livewire.kelola-jadwal')->layout('layouts.app');
    }
}