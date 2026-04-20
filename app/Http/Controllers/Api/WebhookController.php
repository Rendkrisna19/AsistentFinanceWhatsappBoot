<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WebhookController extends Controller
{
    public function handleFonnte(Request $request)
    {
        $sender = $request->input('sender'); // Nomor WA pengirim
        $message = $request->input('message'); // Isi pesan WA

        // 1. Cari user berdasarkan nomor WA
        $user = User::where('wa_number', $sender)->first();

        if (!$user) {
            return $this->replyFonnte($sender, "Maaf, nomor WA kamu belum terdaftar di sistem. Silakan update profil di website.");
        }

        // 2. Kirim pesan ke Gemini untuk di-parsing
        try {
            $aiResult = GeminiService::parseChat($message);

            // Validasi hasil parsing Gemini
            if (!isset($aiResult['type']) || !isset($aiResult['amount'])) {
                return $this->replyFonnte($sender, "Saya kurang paham. Coba gunakan format: 'Beli nasi goreng 20rb' atau 'Masuk gaji 5jt'.");
            }

            // 3. Simpan Transaksi ke Database
            $transaction = Transaction::create([
                'user_id'     => $user->id,
                'type'        => $aiResult['type'],
                'amount'      => $aiResult['amount'],
                'category'    => $aiResult['category'] ?? 'Lainnya',
                'description' => $aiResult['description'] ?? $message,
                'wa_number'   => $sender,
                'raw_message' => $message
            ]);

            // 4. Hitung Sisa Saldo User
            $in = Transaction::where('user_id', $user->id)->where('type', 'in')->sum('amount');
            $out = Transaction::where('user_id', $user->id)->where('type', 'out')->sum('amount');
            $balance = $in - $out;

            $status = $aiResult['type'] == 'in' ? 'Pemasukan' : 'Pengeluaran';
            $responseMsg = "✅ *{$status} Berhasil Dicatat!*\n\n";
            $responseMsg .= "Nominal: Rp " . number_format($aiResult['amount'], 0, ',', '.') . "\n";
            $responseMsg .= "Ket: " . ($aiResult['description'] ?? '-') . "\n";
            $responseMsg .= "---------------------------\n";
            $responseMsg .= "💰 *Sisa Saldo: Rp " . number_format($balance, 0, ',', '.') . "*";

            return $this->replyFonnte($sender, $responseMsg);

        } catch (\Exception $e) {
            return $this->replyFonnte($sender, "Waduh, ada kendala teknis nih. Coba lagi ya nanti.");
        }
    }

    private function replyFonnte($target, $message)
    {
        // Fungsi helper untuk membalas pesan via API Fonnte
        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN'), // Tambahkan FONNTE_TOKEN di .env
        ])->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
        ]);

        return response()->json(['status' => 'ok']);
    }
}