<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Mitra;
use App\Models\User;

class DashboardAdmin extends Component
{
    public function render()
    {
        // Mengambil semua data mitra dan user untuk ditampilkan di dashboard admin
        $mitras = Mitra::with('owner')->get();
        $totalUsers = User::count();

        return view('livewire.dashboard-admin', [
            'mitras' => $mitras,
            'totalUsers' => $totalUsers
        ])->layout('layouts.app');
    }
}