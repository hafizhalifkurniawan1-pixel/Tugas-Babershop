<?php

namespace App\Livewire;

use App\Models\Mitra;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        $mitras = Mitra::with('layanans')->where('status', 'aktif')->get();

        return view('livewire.home', [
            'mitras' => $mitras
        ])->layout('layouts.app');
    }
}