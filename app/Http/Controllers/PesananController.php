<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with([
            'pelanggan',
            'produk',
        ])
            ->latest('created_at')
            ->get();


        return view(
            'backend.pesanan.index',
            compact('pesanans')
        );
    }


    public function create()
    {
        $pelanggans = Pelanggan::orderBy(
            'nama'
        )->get();


        $produks = Produk::orderBy(
            'nama'
        )->get();


        return view(
            'backend.pesanan.create',
            compact(
                'pelanggans',
                'produks'
            )
        );
    }


    public function store(Request $request)
    {
        $validated = $request->validate([

            'pelanggan_id' => [
                'required',
                'exists:pelanggans,id',
            ],

            'produk_id' => [
                'required',
                'exists:produks,id',
            ],

            'jumlah' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'dp' => [
                'required',
                'numeric',
                'min:0',
            ],

            'status' => [
                'required',
                'in:menunggu,diproses,selesai,lunas,dibatalkan',
            ],

        ]);


        DB::transaction(function () use (
            $validated
        ) {

            $pelanggan =
                Pelanggan::findOrFail(
                    $validated['pelanggan_id']
                );


            $produk =
                Produk::where(
                    'id',
                    $validated['produk_id']
                )
                ->lockForUpdate()
                ->firstOrFail();


            /*
            |--------------------------------------------------------------------------
            | CEK STOK
            |--------------------------------------------------------------------------
            */

            if (
                $validated['status'] !== 'dibatalkan' &&
                $produk->stok < $validated['jumlah']
            ) {

                throw ValidationException::withMessages([

                    'jumlah' =>
                        'Stok produk tidak mencukupi. ' .
                        'Stok tersedia: ' .
                        number_format(
                            $produk->stok,
                            2,
                            ',',
                            '.'
                        ) .
                        ' m².'

                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | HARGA
            |--------------------------------------------------------------------------
            */

            $harga =
                (float) $produk->harga;


            $jumlah =
                (float) $validated['jumlah'];


            $total =
                $harga * $jumlah;


            /*
            |--------------------------------------------------------------------------
            | DP
            |--------------------------------------------------------------------------
            */

            $dp =
                (float) $validated['dp'];


            /*
            |--------------------------------------------------------------------------
            | STATUS LUNAS
            |--------------------------------------------------------------------------
            */

            if (
                $validated['status'] === 'lunas'
            ) {

                $dp =
                    $total;

            }


            if ($dp > $total) {

                throw ValidationException::withMessages([

                    'dp' =>
                        'DP tidak boleh lebih besar dari total pesanan.'

                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | PELUNASAN
            |--------------------------------------------------------------------------
            */

            $pelunasan =
                $total - $dp;


            if (
                $validated['status'] === 'lunas'
            ) {

                $pelunasan = 0;

            }


            /*
            |--------------------------------------------------------------------------
            | SIMPAN PESANAN
            |--------------------------------------------------------------------------
            */

            $pesanan =
                Pesanan::create([

                    'pelanggan_id' =>
                        $pelanggan->id,

                    'produk_id' =>
                        $produk->id,

                    'alamat' =>
                        $pelanggan->alamat,

                    'jumlah' =>
                        $jumlah,

                    'harga' =>
                        $harga,

                    'total' =>
                        $total,

                    'dp' =>
                        $dp,

                    'pelunasan' =>
                        $pelunasan,

                    'status' =>
                        $validated['status'],

                    'tanggal_pesan' =>
                        now(),

                ]);


            /*
            |--------------------------------------------------------------------------
            | KURANGI STOK
            |--------------------------------------------------------------------------
            */

            if (
                $validated['status'] !== 'dibatalkan'
            ) {

                $produk->decrement(
                    'stok',
                    $jumlah
                );
            }
        });


        return redirect()
            ->route('admin.pesanan.index')
            ->with(
                'success',
                'Pesanan berhasil dibuat dan stok telah diperbarui.'
            );
    }


    public function show(Pesanan $pesanan)
    {
        $pesanan->load([
            'pelanggan',
            'produk',
        ]);


        return view(
            'backend.pesanan.show',
            compact('pesanan')
        );
    }


    public function edit(Pesanan $pesanan)
    {
        $pelanggans = Pelanggan::orderBy(
            'nama'
        )->get();


        $produks = Produk::orderBy(
            'nama'
        )->get();


        return view(
            'backend.pesanan.edit',
            compact(
                'pesanan',
                'pelanggans',
                'produks'
            )
        );
    }


    public function update(
        Request $request,
        Pesanan $pesanan
    ) {

        $validated = $request->validate([

            'produk_id' => [
                'required',
                'exists:produks,id',
            ],

            'jumlah' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'dp' => [
                'required',
                'numeric',
                'min:0',
            ],

            'status' => [
                'required',
                'in:menunggu,diproses,selesai,lunas,dibatalkan',
            ],

        ]);


        DB::transaction(function () use (
            $validated,
            $pesanan
        ) {

            if (
                $pesanan->status !== 'dibatalkan'
            ) {

                $produkLama =
                    Produk::where(
                        'id',
                        $pesanan->produk_id
                    )
                    ->lockForUpdate()
                    ->first();


                if ($produkLama) {

                    $produkLama->increment(
                        'stok',
                        $pesanan->jumlah
                    );
                }
            }

            $produkBaru =
                Produk::where(
                    'id',
                    $validated['produk_id']
                )
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $validated['status'] !== 'dibatalkan' &&
                $produkBaru->stok < $validated['jumlah']
            ) {

                throw ValidationException::withMessages([

                    'jumlah' =>
                        'Stok produk tidak mencukupi. ' .
                        'Stok tersedia: ' .
                        number_format(
                            $produkBaru->stok,
                            2,
                            ',',
                            '.'
                        ) .
                        ' m².'

                ]);
            }


            $harga =
                (float) $produkBaru->harga;


            $jumlah =
                (float) $validated['jumlah'];


            $total =
                $harga * $jumlah;

            $dp =
                (float) $validated['dp'];


            if (
                $validated['status'] === 'lunas'
            ) {

                $dp =
                    $total;
            }


            if ($dp > $total) {

                throw ValidationException::withMessages([

                    'dp' =>
                        'DP tidak boleh lebih besar dari total pesanan.'

                ]);
            }


            $pelunasan =
                $total - $dp;


            if (
                $validated['status'] === 'lunas'
            ) {

                $pelunasan = 0;

            }


            $pesanan->update([

                'produk_id' =>
                    $produkBaru->id,

                'jumlah' =>
                    $jumlah,

                'harga' =>
                    $harga,

                'total' =>
                    $total,

                'dp' =>
                    $dp,

                'pelunasan' =>
                    $pelunasan,

                'status' =>
                    $validated['status'],

            ]);
//kurangi stok

            if (
                $validated['status'] !== 'dibatalkan'
            ) {

                $produkBaru->decrement(
                    'stok',
                    $jumlah
                );
            }
        });


        return redirect()
            ->route('admin.pesanan.index')
            ->with(
                'success',
                'Pesanan berhasil diperbarui dan stok telah disesuaikan.'
            );
    }


//inovis
public function downloadInvoice($id)
{
    // Ambil data pesanan beserta relasi pelanggan dan detail produknya
    $pesanan = Pesanan::with(['pelanggan', 'produk'])->findOrFail($id);

    $pdf = Pdf::loadView('backend.pesanan.pdf_invoice', compact('pesanan'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('Invoice-' . $pesanan->no_resi . '.pdf');
}

public function downloadSuratJalan($id)
{
    $pesanan = Pesanan::with(['pelanggan', 'produk'])->findOrFail($id);

    $pdf = Pdf::loadView('backend.pesanan.pdf_surat_jalan', compact('pesanan'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('Surat-Jalan-' . $pesanan->no_resi . '.pdf');
}


    public function destroy(Pesanan $pesanan)
    {
        DB::transaction(function () use (
            $pesanan
        ) {

            /*
            |--------------------------------------------------------------------------
            | KEMBALIKAN STOK
            |--------------------------------------------------------------------------
            */

            if (
                $pesanan->status !== 'dibatalkan'
            ) {

                $produk =
                    Produk::where(
                        'id',
                        $pesanan->produk_id
                    )
                    ->lockForUpdate()
                    ->first();


                if ($produk) {

                    $produk->increment(
                        'stok',
                        $pesanan->jumlah
                    );
                }
            }

            $pesanan->delete();
        });


        return redirect()
            ->route('admin.pesanan.index')
            ->with(
                'success',
                'Pesanan berhasil dihapus dan stok dikembalikan.'
            );
    }
}