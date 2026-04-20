<?php
use Livewire\Volt\Component;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public function with() {
        return [
            'balance' => Transaction::where('user_id', Auth::id())->where('type', 'in')->sum('amount') - 
                         Transaction::where('user_id', Auth::id())->where('type', 'out')->sum('amount'),
            'recentTransactions' => Transaction::where('user_id', Auth::id())->latest()->take(5)->get(),
        ];
    }
    
    public function logout() {
        Auth::logout();
        return redirect()->route('login');
    }
}; ?>

<div class="pb-24">
    <div class="flex justify-between items-center mb-8">
        <div>
            <p class="text-gray-400 text-sm">Halo, Selamat Datang</p>
            <h2 class="text-xl font-bold text-white">{{ Auth::user()->name }}</h2>
        </div>
        <button wire:click="logout" class="p-2 bg-gray-800 rounded-lg text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
        </button>
    </div>

    <div class="bg-gradient-to-br from-brand-orange to-orange-600 p-6 rounded-3xl shadow-2xl shadow-orange-900/20 mb-8">
        <p class="text-orange-100 text-sm font-medium">Sisa Saldo Kamu</p>
        <h1 class="text-3xl font-bold text-white mt-1">Rp {{ number_format($balance, 0, ',', '.') }}</h1>
    </div>

    <div class="space-y-4">
        <h3 class="text-white font-semibold text-lg">Transaksi Terakhir</h3>
        @forelse($recentTransactions as $trx)
            <div class="bg-brand-card p-4 rounded-2xl border border-gray-800 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $trx->type == 'in' ? 'bg-green-500/10 text-green-500' : 'bg-red-500/10 text-red-500' }}">
                        {!! $trx->type == 'in' ? '↓' : '↑' !!}
                    </div>
                    <div>
                        <p class="text-white font-medium">{{ $trx->description }}</p>
                        <p class="text-gray-500 text-xs">{{ $trx->category }} • {{ $trx->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <p class="font-bold {{ $trx->type == 'in' ? 'text-green-500' : 'text-white' }}">
                    {{ $trx->type == 'in' ? '+' : '-' }} {{ number_format($trx->amount, 0, ',', '.') }}
                </p>
            </div>
        @empty
            <p class="text-gray-500 text-center py-10">Belum ada transaksi.</p>
        @endforelse
    </div>

    <div class="fixed bottom-6 left-4 right-4 bg-brand-card/80 backdrop-blur-lg border border-gray-700 h-16 rounded-2xl flex items-center justify-around px-6">
        <button class="text-brand-orange"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg></button>
        <button class="text-gray-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path></svg></button>
        <button class="text-gray-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></button>
    </div>
</div>