<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    /**
     * Menampilkan semua bahan baku
     */
    public function index()
    {
        $bahanBakus = BahanBaku::latest()->get();

        return view(
            'backend.bahan_baku.index',
            compact('bahanBakus')
        );
    }


    /**
     * Form tambah bahan baku
     */
    public function create()
    {
        return view('backend.bahan_baku.create');
    }


    /**
     * Simpan bahan baku
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' => [
                'required',
                'string',
                'max:100',
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'jumlah' => [
                'required',
                'numeric',
                'min:0',
            ],

            'satuan' => [
                'required',
                'in:kg,sak,m³',
            ],

            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],
        ], [
            'kategori.required' => 'Kategori bahan wajib diisi.',
            'kategori.max' => 'Kategori bahan maksimal 100 karakter.',

            'nama.required' => 'Nama bahan wajib diisi.',
            'nama.max' => 'Nama bahan maksimal 255 karakter.',

            'jumlah.required' => 'Jumlah stok wajib diisi.',
            'jumlah.numeric' => 'Jumlah stok harus berupa angka.',
            'jumlah.min' => 'Jumlah stok tidak boleh kurang dari 0.',

            'satuan.required' => 'Satuan wajib dipilih.',
            'satuan.in' => 'Satuan hanya boleh kg, sak, atau m³.',

            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
        ]);


        BahanBaku::create([
            'kategori' => $validated['kategori'],
            'nama' => $validated['nama'],
            'jumlah' => $validated['jumlah'],
            'satuan' => $validated['satuan'],
            'harga' => $validated['harga'],
        ]);


        return redirect()
            ->route('admin.bahan_baku.index')
            ->with(
                'success',
                'Bahan baku berhasil ditambahkan.'
            );
    }


    /**
     * Detail bahan baku
     */
    public function show(BahanBaku $bahanBaku)
    {
        return view(
            'backend.bahan_baku.show',
            compact('bahanBaku')
        );
    }


    /**
     * Form edit
     */
    public function edit(BahanBaku $bahanBaku)
    {
        return view(
            'backend.bahan_baku.edit',
            compact('bahanBaku')
        );
    }


    /**
     * Update bahan baku
     */
    public function update(
        Request $request,
        BahanBaku $bahanBaku
    ) {
        $validated = $request->validate([
            'kategori' => [
                'required',
                'string',
                'max:100',
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'jumlah' => [
                'required',
                'numeric',
                'min:0',
            ],

            'satuan' => [
                'required',
                'in:kg,sak,m³',
            ],

            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],
        ], [
            'kategori.required' => 'Kategori bahan wajib diisi.',
            'kategori.max' => 'Kategori bahan maksimal 100 karakter.',

            'nama.required' => 'Nama bahan wajib diisi.',
            'nama.max' => 'Nama bahan maksimal 255 karakter.',

            'jumlah.required' => 'Jumlah stok wajib diisi.',
            'jumlah.numeric' => 'Jumlah stok harus berupa angka.',
            'jumlah.min' => 'Jumlah stok tidak boleh kurang dari 0.',

            'satuan.required' => 'Satuan wajib dipilih.',
            'satuan.in' => 'Satuan hanya boleh kg, sak, atau m³.',

            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
        ]);


        $bahanBaku->update([
            'kategori' => $validated['kategori'],
            'nama' => $validated['nama'],
            'jumlah' => $validated['jumlah'],
            'satuan' => $validated['satuan'],
            'harga' => $validated['harga'],
        ]);


        return redirect()
            ->route('admin.bahan_baku.index')
            ->with(
                'success',
                'Bahan baku berhasil diperbarui.'
            );
    }


    /**
     * Hapus bahan baku
     */
    public function destroy(BahanBaku $bahanBaku)
    {
        $bahanBaku->delete();

        return redirect()
            ->route('admin.bahan_baku.index')
            ->with(
                'success',
                'Bahan baku berhasil dihapus.'
            );
    }
}

