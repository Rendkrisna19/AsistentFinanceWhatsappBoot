<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public $email = '';
    public $password = '';

    public function login()
    {
        $credentials = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        $this->addError('email', 'Email atau password salah.');
    }
}; ?>

<div class="bg-brand-card p-8 rounded-2xl shadow-xl border border-gray-800">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white">Selamat Datang</h1>
        <p class="text-sm text-gray-400 mt-2">Silakan login ke sistem</p>
    </div>

    <form wire:submit="login" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
            <input type="email" wire:model="email" class="w-full bg-brand-dark border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-orange focus:ring-1 focus:ring-brand-orange transition" placeholder="nama@email.com">
            @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Password</label>
            <input type="password" wire:model="password" class="w-full bg-brand-dark border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-orange focus:ring-1 focus:ring-brand-orange transition" placeholder="Masukkan password">
            @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full bg-brand-orange text-white font-semibold py-3 rounded-xl hover:bg-orange-600 transition flex justify-center mt-6">
            <span wire:loading.remove wire:target="login">Masuk</span>
            <span wire:loading wire:target="login">Memproses...</span>
        </button>
    </form>

    <p class="text-center text-sm text-gray-400 mt-6">
        Belum punya akun? <a href="/register" class="text-brand-orange hover:underline font-medium" wire:navigate>Daftar sekarang</a>
    </p>
</div>