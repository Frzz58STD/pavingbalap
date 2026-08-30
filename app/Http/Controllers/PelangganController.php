<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::latest()->get();

        return view(
            'backend.pelanggan.index',
            compact('pelanggans')
        );
    }


    public function create()
    {
        return view(
            'backend.pelanggan.create'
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

            'alamat' => [
                'required',
                'string',
            ],

            'no_hp' => [
                'required',
                'string',
                'max:20',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

        ]);


        Pelanggan::create($validated);


        return redirect()
            ->route('admin.pelanggan.index')
            ->with(
                'success',
                'Pelanggan berhasil ditambahkan.'
            );
    }


    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load('pesanans.produk');

        return view(
            'backend.pelanggan.show',
            compact('pelanggan')
        );
    }


    public function edit(Pelanggan $pelanggan)
    {
        return view(
            'backend.pelanggan.edit',
            compact('pelanggan')
        );
    }


    public function update(
        Request $request,
        Pelanggan $pelanggan
    ) {

        $validated = $request->validate([

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'no_hp' => [
                'required',
                'string',
                'max:20',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

        ]);


        $pelanggan->update(
            $validated
        );


        return redirect()
            ->route('admin.pelanggan.index')
            ->with(
                'success',
                'Pelanggan berhasil diperbarui.'
            );
    }


    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->pesanans()->exists()) {

            return redirect()
                ->route('admin.pelanggan.index')
                ->with(
                    'error',
                    'Pelanggan tidak dapat dihapus karena masih memiliki pesanan.'
                );
        }


        $pelanggan->delete();


        return redirect()
            ->route('admin.pelanggan.index')
            ->with(
                'success',
                'Pelanggan berhasil dihapus.'
            );
    }
}