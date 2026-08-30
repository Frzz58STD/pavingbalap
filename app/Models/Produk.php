<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    protected $fillable = [
        'nama',
        'warna',
        'motif',
        'ukuran',
        'harga',
        'stok',
        'foto',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'decimal:2',
    ];

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}