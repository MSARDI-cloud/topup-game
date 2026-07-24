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
    Schema::create('diamond_packages', function (Blueprint $table) {
        $table->id();
        // Foreign Key yang menghubungkan ke tabel games
        $table->foreignId('game_id')->constrained()->onDelete('cascade');
        $table->string('name');          // Contoh: "100 Diamonds" atau "Weekly Diamond Pass"
        $table->integer('amount');       // Jumlah nominal diamond (contoh: 100)
        $table->decimal('price', 12, 2); // Harga dalam rupiah (contoh: 25000.00)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diamond_packages');
    }
};
