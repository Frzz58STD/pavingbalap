<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Article;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama frontend.
     */
    public function index()
    {
        // Ambil produk yang stoknya tersedia
        $produk = Produk::query()
            ->where('stok', '>', 0)
            ->latest()
            ->get();

        // Ambil 3 artikel terbaru yang sudah dipublikasikan
        $articles = Article::query()
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        // Kirim data $produk dan $articles ke view frontend.home
        return view('frontend.home', compact('produk', 'articles'));
    }
}