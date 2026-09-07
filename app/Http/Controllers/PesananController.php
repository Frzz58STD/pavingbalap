<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['pelanggan', 'produk'])->latest('created_at')->get();

        return view('backend.pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $produks = Produk::orderBy('nama')->get();

        return view('backend.pesanan.create', compact('pelanggans', 'produks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'produk_id'    => ['required', 'exists:produks,id'],
            'jumlah'       => ['required', 'numeric', 'min:0.01'],
            'dp'           => ['required', 'numeric', 'min:0'],
            'status'       => ['required', 'in:menunggu,diproses,selesai,lunas,dibatalkan'],
            'catatan'      => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            $pelanggan = Pelanggan::findOrFail($validated['pelanggan_id']);
            $produk = Produk::where('id', $validated['produk_id'])->lockForUpdate()->firstOrFail();

            if ($validated['status'] !== 'dibatalkan' && $produk->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok produk tidak mencukupi. Stok tersedia: '
                        . number_format($produk->stok, 2, ',', '.') . ' m².',
                ]);
            }

            $harga = (float) $produk->harga;
            $jumlah = (float) $validated['jumlah'];
            $total = $harga * $jumlah;
            $dp = (float) $validated['dp'];

            if ($validated['status'] === 'lunas') {
                $dp = $total;
            }

            if ($dp > $total) {
                throw ValidationException::withMessages([
                    'dp' => 'DP tidak boleh lebih besar dari total pesanan.',
                ]);
            }

            $pelunasan = $validated['status'] === 'lunas' ? 0 : $total - $dp;

            Pesanan::create([
                'pelanggan_id'  => $pelanggan->id,
                'produk_id'     => $produk->id,
                'alamat'        => $pelanggan->alamat,
                'jumlah'        => $jumlah,
                'harga'         => $harga,
                'total'         => $total,
                'dp'            => $dp,
                'pelunasan'     => $pelunasan,
                'status'        => $validated['status'],
                'tanggal_pesan' => now(),
                'catatan'       => $validated['catatan'] ?? null,
            ]);

            if ($validated['status'] !== 'dibatalkan') {
                $produk->decrement('stok', $jumlah);
            }
        });

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat dan stok telah diperbarui.');
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'produk']);

        return view('backend.pesanan.show', compact('pesanan'));
    }

    public function edit(Pesanan $pesanan)
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $produks = Produk::orderBy('nama')->get();

        return view('backend.pesanan.edit', compact('pesanan', 'pelanggans', 'produks'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'produk_id' => ['required', 'exists:produks,id'],
            'jumlah'    => ['required', 'numeric', 'min:0.01'],
            'dp'        => ['required', 'numeric', 'min:0'],
            'status'    => ['required', 'in:menunggu,diproses,selesai,lunas,dibatalkan'],
            'catatan'   => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $pesanan) {
            if ($pesanan->status !== 'dibatalkan') {
                $produkLama = Produk::where('id', $pesanan->produk_id)->lockForUpdate()->first();
                $produkLama?->increment('stok', $pesanan->jumlah);
            }

            $produkBaru = Produk::where('id', $validated['produk_id'])->lockForUpdate()->firstOrFail();

            if ($validated['status'] !== 'dibatalkan' && $produkBaru->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok produk tidak mencukupi. Stok tersedia: '
                        . number_format($produkBaru->stok, 2, ',', '.') . ' m².',
                ]);
            }

            $harga = (float) $produkBaru->harga;
            $jumlah = (float) $validated['jumlah'];
            $total = $harga * $jumlah;
            $dp = (float) $validated['dp'];

            if ($validated['status'] === 'lunas') {
                $dp = $total;
            }

            if ($dp > $total) {
                throw ValidationException::withMessages([
                    'dp' => 'DP tidak boleh lebih besar dari total pesanan.',
                ]);
            }

            $pelunasan = $validated['status'] === 'lunas' ? 0 : $total - $dp;

            $pesanan->update([
                'produk_id' => $produkBaru->id,
                'jumlah'    => $jumlah,
                'harga'     => $harga,
                'total'     => $total,
                'dp'        => $dp,
                'pelunasan' => $pelunasan,
                'status'    => $validated['status'],
                'catatan'   => $validated['catatan'] ?? null,
            ]);

            if ($validated['status'] !== 'dibatalkan') {
                $produkBaru->decrement('stok', $jumlah);
            }
        });

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil diperbarui dan stok telah disesuaikan.');
    }

    public function previewInvoice($id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'produk'])->findOrFail($id);

        return view('backend.pesanan.invoice-preview', compact('pesanan'));
    }

    public function printInvoice($id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'produk'])->findOrFail($id);

        return view('backend.pesanan.invoice-print', compact('pesanan'));
    }

    public function destroy(Pesanan $pesanan)
    {
        DB::transaction(function () use ($pesanan) {
            if ($pesanan->status !== 'dibatalkan') {
                $produk = Produk::where('id', $pesanan->produk_id)->lockForUpdate()->first();
                $produk?->increment('stok', $pesanan->jumlah);
            }

            $pesanan->delete();
        });

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus dan stok dikembalikan.');
    }
}