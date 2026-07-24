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
        Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('order_code')->unique(); // Contoh: ORD-20260722-001
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('diamond_package_id')->constrained()->onDelete('cascade');
        $table->string('target_user_id'); // User ID Game & Server (misal: 12345 (2001))
        $table->string('payment_method'); // 'QRIS' atau 'VA_BANK'
        $table->string('payment_code');   // Kode VA atau string QR palsu
        $table->decimal('total_price', 12, 2);
        
        // Status pesanan: pending, antrian, diterima, selesai, ditolak
        $table->enum('status', ['pending', 'antrian', 'diterima', 'selesai', 'ditolak'])->default('pending');
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
