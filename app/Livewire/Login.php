<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email = '';
    public $password = '';

    protected $messages = [
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format alamat email tidak valid.',
        'password.required' => 'Password wajib diisi.',
    ];

    public function login()
    {
        $credentials = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->status !== 'aktif') {
                Auth::logout();
                $this->addError('email', 'Akun Anda sedang dinonaktifkan. Silakan hubungi Admin.');
                return;
            }

            session()->regenerate();

            $role = Auth::user()->role;
            if ($role === 'admin') {
                return redirect()->intended('/admin');
            } elseif ($role === 'mitra') {
                return redirect()->intended('/mitra');
            }

            return redirect()->intended('/');
        }

        $this->addError('email', 'Email atau password yang Anda masukkan salah.');
    }

    public function render()
    {
        return view('livewire.login')->layout('layouts.app');
    }
}