<?php
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Volt::route('/register', 'auth.register')->name('register');
    Volt::route('/login', 'auth.login')->name('login');
});

// Route untuk yang sudah Login
Route::middleware('auth')->group(function () {
    Volt::route('/dashboard', 'dashboard')->name('dashboard');
});

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});
