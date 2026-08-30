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
        Schema::create('pesanans', function (Blueprint $table) {

            $table->id();

            // Pelanggan
            $table->foreignId('pelanggan_id')
                ->constrained('pelanggans')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Produk paving
            $table->foreignId('produk_id')
                ->constrained('produks')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Jumlah pesanan dalam m²
            $table->decimal('jumlah', 10, 2);

            // Harga produk saat pesanan dibuat
            $table->decimal('harga', 15, 2);

            // Total harga pesanan
            $table->decimal('total', 15, 2);

            // Uang muka
            $table->decimal('dp', 15, 2)
                ->default(0);

            // Sisa pembayaran
            $table->decimal('pelunasan', 15, 2)
                ->default(0);

            // Status pesanan
            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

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