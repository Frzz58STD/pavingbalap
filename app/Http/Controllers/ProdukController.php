<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::latest()->get();

        return view(
            'backend.produk.index',
            compact('produks')
        );
    }


    public function create()
    {
        return view(
            'backend.produk.create'
        );
    }


    public function store(Request $request)
    {
        $validated = $request->validate([

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'motif' => [
                'nullable',
                'string',
                'max:255',
            ],

            'warna' => [
                'nullable',
                'string',
                'max:255',
            ],

            'ukuran' => [
                'nullable',
                'string',
                'max:255',
            ],

            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],

            'stok' => [
                'required',
                'numeric',
                'min:0',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | UPLOAD FOTO
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto')) {

            $validated['foto'] =
                $request->file('foto')->store(
                    'produk',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN PRODUK
        |--------------------------------------------------------------------------
        */

        Produk::create($validated);


        return redirect()
            ->route('admin.produk.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan.'
            );
    }


    public function show(Produk $produk)
    {
        $produk->load(
            'pesanans.pelanggan'
        );

        return view(
            'backend.produk.show',
            compact('produk')
        );
    }


    public function edit(Produk $produk)
    {
        return view(
            'backend.produk.edit',
            compact('produk')
        );
    }


    public function update(
        Request $request,
        Produk $produk
    ) {

        $validated = $request->validate([

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

                'motif' => [
                'nullable',
                'string',
                'max:255',
            ],


            'warna' => [
                'nullable',
                'string',
                'max:255',
            ],

            'ukuran' => [
                'nullable',
                'string',
                'max:255',
            ],

            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],

            'stok' => [
                'required',
                'numeric',
                'min:0',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | GANTI FOTO
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto')) {

            // Hapus foto lama
            if (
                $produk->foto &&
                Storage::disk('public')->exists($produk->foto)
            ) {

                Storage::disk('public')->delete(
                    $produk->foto
                );
            }


            // Simpan foto baru
            $validated['foto'] =
                $request->file('foto')->store(
                    'produk',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE PRODUK
        |--------------------------------------------------------------------------
        */

        $produk->update(
            $validated
        );


        return redirect()
            ->route('admin.produk.index')
            ->with(
                'success',
                'Produk berhasil diperbarui.'
            );
    }


    public function destroy(Produk $produk)
    {
        if ($produk->pesanans()->exists()) {

            return redirect()
                ->route('admin.produk.index')
                ->with(
                    'error',
                    'Produk tidak dapat dihapus karena sudah digunakan dalam pesanan.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | HAPUS FOTO
        |--------------------------------------------------------------------------
        */

        if (
            $produk->foto &&
            Storage::disk('public')->exists($produk->foto)
        ) {

            Storage::disk('public')->delete(
                $produk->foto
            );
        }


        /*
        |--------------------------------------------------------------------------
        | HAPUS PRODUK
        |--------------------------------------------------------------------------
        */

        $produk->delete();


        return redirect()
            ->route('admin.produk.index')
            ->with(
                'success',
                'Produk berhasil dihapus.'
            );
    }
}

