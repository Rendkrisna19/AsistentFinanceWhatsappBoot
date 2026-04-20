<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    // Daftarkan semua kolom agar bisa diisi (Fillable)
    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'category',
        'description',
        'wa_number',
        'image_path',
        'raw_message'
    ];

    /**
     * Relasi ke User (Satu transaksi dimiliki oleh satu user)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}