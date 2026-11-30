<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\Login;
use App\Livewire\Register;

Route::get('/', Home::class)->name('home');
Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
use App\Livewire\DashboardMitra;
Route::get('/mitra', DashboardMitra::class)->middleware('auth')->name('mitra.dashboard');
use App\Livewire\KelolaLayanan;
Route::get('/mitra/layanan', KelolaLayanan::class)->middleware('auth')->name('mitra.layanan');
use App\Livewire\DashboardAdmin;
Route::get('/admin', DashboardAdmin::class)->middleware('auth')->name('admin.dashboard');
use App\Livewire\ReservasiMitra;
Route::get('/mitra/reservasi', ReservasiMitra::class)->middleware('auth')->name('mitra.reservasi');
use App\Livewire\KelolaJadwal;
Route::get('/mitra/jadwal', KelolaJadwal::class)->middleware('auth')->name('mitra.jadwal');
use App\Livewire\ProfilMitra;
Route::get('/mitra/profil', ProfilMitra::class)->middleware('auth')->name('mitra.profil');