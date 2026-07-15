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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengguna')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_alamat')->constrained('alamat')->onDelete('cascade');
            $table->decimal('total_harga', 10, 2);
            $table->string('metode_pembayaran', 50)->default('COD');
            $table->string('status_pesanan', 50)->default('Pending');
            $table->string('metode_pengiriman', 50)->nullable();
            $table->dateTime('dibuat_pada')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
