<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Kapster;
use App\Models\Mitra;
use Illuminate\Support\Facades\Auth;

class KelolaKapster extends Component
{
    public $kapsters, $nama, $keahlian, $no_telepon, $kapster_id;
    public $isEdit = false;

    public function mount()
    {
        $this->loadKapster();
    }

    public function loadKapster()
    {
        $mitra = Mitra::where('owner_id', Auth::id())->first();
        $this->kapsters = $mitra ? Kapster::where('mitra_id', $mitra->id)->get() : collect();
    }

    public function resetForm()
    {
        $this->nama = '';
        $this->keahlian = '';
        $this->no_telepon = '';
        $this->kapster_id = null;
        $this->isEdit = false;
    }

    public function simpan()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'keahlian' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
        ]);

        $mitra = Mitra::where('owner_id', Auth::id())->firstOrFail();

        if ($this->isEdit) {
            Kapster::find($this->kapster_id)->update([
                'nama' => $this->nama,
                'keahlian' => $this->keahlian,
                'no_telepon' => $this->no_telepon,
            ]);
        } else {
            Kapster::create([
                'mitra_id' => $mitra->id,
                'nama' => $this->nama,
                'keahlian' => $this->keahlian,
                'no_telepon' => $this->no_telepon,
                'status' => 'aktif',
            ]);
        }

        $this->resetForm();
        $this->loadKapster();
        session()->flash('message', 'Data Kapster berhasil disimpan!');
    }

    public function edit($id)
    {
        $k = Kapster::find($id);
        $this->kapster_id = $k->id;
        $this->nama = $k->nama;
        $this->keahlian = $k->keahlian;
        $this->no_telepon = $k->no_telepon;
        $this->isEdit = true;
    }

    public function hapus($id)
    {
        Kapster::find($id)->delete();
        $this->loadKapster();
        session()->flash('message', 'Kapster berhasil dihapus!');
    }

    public function render()
    {
        return view('livewire.kelola-kapster')->layout('layouts.app');
    }
}