<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\BahanBaku;

class DashboardController extends Controller
{
    public function index()
{
    $countProduk = Produk::count();

    $countPelanggan = Pelanggan::count();

    $countPesanan = Pesanan::count();

    $bahanBakus = BahanBaku::orderBy('kategori')
        ->orderBy('nama')
        ->get()
        ->groupBy('kategori');
    $pesananTerbaru = Pesanan::with([
        'pelanggan',
        'produk'
    ])
    ->latest()
    ->take(5)
    ->get();

    return view('backend.dashboard', compact(
        'countProduk',
        'countPelanggan',
        'countPesanan',
        'bahanBakus',
        'pesananTerbaru'
    ));
}
}