<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Home;
use App\Livewire\Login;
use App\Livewire\Register;
use App\Livewire\DashboardMitra;
use App\Livewire\KelolaLayanan;
use App\Livewire\KelolaKapster;
use App\Livewire\ReservasiMitra;
use App\Livewire\KelolaJadwal;
use App\Livewire\ProfilMitra;
use App\Livewire\DashboardAdmin;
use App\Livewire\BuatReservasi;

Route::get('/', Home::class)->name('home');
Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');

Route::get('/reservasi/{mitra_id}', BuatReservasi::class)->middleware('auth')->name('reservasi.create');

Route::middleware('auth')->group(function () {
    Route::get('/mitra', DashboardMitra::class)->name('mitra.dashboard');
    Route::get('/mitra/layanan', KelolaLayanan::class)->name('mitra.layanan');
    Route::get('/mitra/kapster', KelolaKapster::class)->name('mitra.kapster');
    Route::get('/mitra/reservasi', ReservasiMitra::class)->name('mitra.reservasi');
    Route::get('/mitra/jadwal', KelolaJadwal::class)->name('mitra.jadwal');
    Route::get('/mitra/profil', ProfilMitra::class)->name('mitra.profil');
    
    Route::get('/admin', DashboardAdmin::class)->name('admin.dashboard');
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
