<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Mitra;
use Illuminate\Support\Facades\Auth;

class DashboardMitra extends Component
{
    public function render()
    {
        // Mengambil data mitra milik user yang sedang login
        $mitra = Mitra::where('owner_id', Auth::id())->first();

        return view('livewire.dashboard-mitra', [
            'mitra' => $mitra
        ])->layout('layouts.app');
    }
}