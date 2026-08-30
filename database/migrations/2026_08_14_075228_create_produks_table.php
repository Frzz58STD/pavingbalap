<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();

            $table->string('nama');

            $table->string('ukuran')->nullable();

            $table->string('warna')->nullable();

            $table->string('motif')->nullable();

            $table->decimal('harga', 15, 2);

            $table->decimal('stok', 15, 2)->default(0);

            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};