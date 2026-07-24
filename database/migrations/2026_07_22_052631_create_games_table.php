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
    Schema::create('games', function (Blueprint $table) {
        $table->id();
        $table->string('title');       // Contoh: Mobile Legends, Free Fire, Genshin Impact
        $table->string('slug')->unique(); // Contoh: mobile-legends (untuk URL yang rapi)
        $table->string('developer');   // Contoh: Moonton, Garena, HoYoverse
        $table->text('description')->nullable();
        $table->string('image')->nullable(); // Menampung nama/path file foto banner game
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
