<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->enum('type', ['in', 'out']); // Masuk atau Keluar
        $table->decimal('amount', 15, 2);
        $table->string('category')->nullable(); // Misal: Makanan, Transportasi
        $table->text('description');
        $table->string('wa_number')->nullable(); // Untuk tracking pengirim
        $table->string('image_path')->nullable(); // Simpan link bukti transaksi
        $table->text('raw_message')->nullable(); // Simpan chat asli dari WA (untuk audit)
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
