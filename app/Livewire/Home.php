<?php

namespace App\Livewire;

use App\Models\Mitra;
use Livewire\Component;

class Home extends Component
{
    public $search = '';

    public function render()
    {
        $mitras = Mitra::with(['layanans', 'kapsters'])
            ->where('status', 'aktif')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nama_barbershop', 'like', '%' . $this->search . '%')
                      ->orWhere('alamat', 'like', '%' . $this->search . '%');
                });
            })
            ->get();

        return view('livewire.home', [
            'mitras' => $mitras
        ])->layout('layouts.app');
    }
}