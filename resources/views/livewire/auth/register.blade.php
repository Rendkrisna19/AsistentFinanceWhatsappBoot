<?php

use Livewire\Volt\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';

    public function register()
    {
        $validated = $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        Auth::login($user);

        return redirect()->intended('/dashboard');
    }
}; ?>

<div class="bg-brand-card p-8 rounded-2xl shadow-xl border border-gray-800">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white">Buat Akun</h1>
        <p class="text-sm text-gray-400 mt-2">Daftar untuk mulai mencatat keuanganmu</p>
    </div>

    <form wire:submit="register" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Nama Lengkap</label>
            <input type="text" wire:model="name" class="w-full bg-brand-dark border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-orange focus:ring-1 focus:ring-brand-orange transition" placeholder="Masukkan nama">
            @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
            <input type="email" wire:model="email" class="w-full bg-brand-dark border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-orange focus:ring-1 focus:ring-brand-orange transition" placeholder="nama@email.com">
            @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Password</label>
            <input type="password" wire:model="password" class="w-full bg-brand-dark border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-orange focus:ring-1 focus:ring-brand-orange transition" placeholder="Minimal 6 karakter">
            @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Konfirmasi Password</label>
            <input type="password" wire:model="password_confirmation" class="w-full bg-brand-dark border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-orange focus:ring-1 focus:ring-brand-orange transition" placeholder="Ulangi password">
        </div>

        <button type="submit" class="w-full bg-brand-orange text-white font-semibold py-3 rounded-xl hover:bg-orange-600 transition flex justify-center mt-6">
            <span wire:loading.remove wire:target="register">Daftar Sekarang</span>
            <span wire:loading wire:target="register">Memproses...</span>
        </button>
    </form>

    <p class="text-center text-sm text-gray-400 mt-6">
        Sudah punya akun? <a href="/login" class="text-brand-orange hover:underline font-medium" wire:navigate>Login di sini</a>
    </p>
</div>