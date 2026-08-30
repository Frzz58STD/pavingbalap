<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_bakus', function (Blueprint $table) {
            $table->id();

            $table->enum('kategori', [
                'semen',
                'pasir',
            ]);

            $table->string('nama');

            $table->decimal('jumlah', 12, 2)
                ->default(0);

            $table->enum('satuan', [
                'sak',
                'm3',
            ]);

            $table->decimal('harga', 15, 2)
                ->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_bakus');
    }
};