<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';

    protected $fillable = [
        'pelanggan_id',
        'produk_id',
        'alamat',
        'jumlah',
        'harga',
        'total',
        'dp',
        'pelunasan',
        'status',
        'tanggal_pesan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'harga' => 'decimal:2',
        'total' => 'decimal:2',
        'dp' => 'decimal:2',
        'pelunasan' => 'decimal:2',
        'tanggal_pesan' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function pelanggan()
    {
        return $this->belongsTo(
            Pelanggan::class,
            'pelanggan_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI PRODUK
    |--------------------------------------------------------------------------
    */

    public function produk()
    {
        return $this->belongsTo(
            Produk::class,
            'produk_id'
        );
    }
}