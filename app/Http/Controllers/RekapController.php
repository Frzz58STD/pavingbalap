<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | BULAN & TAHUN
        |--------------------------------------------------------------------------
        */

        $bulan = (int) $request->get(
            'bulan',
            now()->month
        );

        $tahun = (int) $request->get(
            'tahun',
            now()->year
        );


        /*
        |--------------------------------------------------------------------------
        | DATA PESANAN BULAN TERPILIH
        |--------------------------------------------------------------------------
        */

        $pesanans = Pesanan::with([
                'pelanggan',
                'produk'
            ])
            ->whereYear(
                'tanggal_pesan',
                $tahun
            )
            ->whereMonth(
                'tanggal_pesan',
                $bulan
            )
            ->latest('tanggal_pesan')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | TOTAL PESANAN
        |--------------------------------------------------------------------------
        */

        $totalPesanan = $pesanans->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL METER / M² TERJUAL
        |--------------------------------------------------------------------------
        */

        $totalMeter = $pesanans->sum(
            'jumlah'
        );


        /*
        |--------------------------------------------------------------------------
        | TOTAL OMZET
        |--------------------------------------------------------------------------
        */

        $totalOmzet = $pesanans->sum(
            'total'
        );


        /*
        |--------------------------------------------------------------------------
        | TOTAL DP
        |--------------------------------------------------------------------------
        */

        $totalDp = $pesanans->sum(
            'dp'
        );


        /*
        |--------------------------------------------------------------------------
        | TOTAL PELUNASAN
        |--------------------------------------------------------------------------
        */

        $totalPelunasan = $pesanans->sum(
            'pelunasan'
        );


        /*
        |--------------------------------------------------------------------------
        | TOTAL PIUTANG
        |--------------------------------------------------------------------------
        */

        $totalPiutang = $pesanans->sum(
            function ($pesanan) {

                return max(
                    0,
                    ($pesanan->total ?? 0)
                    - ($pesanan->dp ?? 0)
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | STATUS PESANAN
        |--------------------------------------------------------------------------
        */

        $pesananMenunggu = $pesanans
            ->where('status', 'menunggu')
            ->count();

        $pesananDiproses = $pesanans
            ->where('status', 'diproses')
            ->count();

        $pesananSelesai = $pesanans
            ->where('status', 'selesai')
            ->count();

        $pesananDibatalkan = $pesanans
            ->where('status', 'dibatalkan')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | PRODUK TERLARIS
        |--------------------------------------------------------------------------
        */

        $produkTerlaris = $pesanans
            ->groupBy('produk_id')
            ->map(function ($items) {

                $produk = $items->first()->produk;

                return [
                    'produk' => $produk,
                    'jumlah' => $items->sum('jumlah'),
                    'omzet' => $items->sum('total'),
                    'transaksi' => $items->count(),
                ];

            })
            ->sortByDesc('jumlah')
            ->values();


        /*
        |--------------------------------------------------------------------------
        | PELANGGAN TERBESAR
        |--------------------------------------------------------------------------
        */

        $pelangganTerbesar = $pesanans
            ->groupBy('pelanggan_id')
            ->map(function ($items) {

                $pelanggan = $items->first()->pelanggan;

                return [
                    'pelanggan' => $pelanggan,
                    'transaksi' => $items->count(),
                    'jumlah' => $items->sum('jumlah'),
                    'total' => $items->sum('total'),
                ];

            })
            ->sortByDesc('total')
            ->values();

        $namaBulan = Carbon::create(
            $tahun,
            $bulan,
            1
        )->translatedFormat('F');


        /*
        |--------------------------------------------------------------------------
        | LIST TAHUN
        |--------------------------------------------------------------------------
        */

        $tahunSekarang = now()->year;

        $tahunMulai = $tahunSekarang - 5;

        $tahunList = range(
            $tahunMulai,
            $tahunSekarang
        );


        return view(
            'backend.rekap.index',
            compact(
                'bulan',
                'tahun',
                'namaBulan',
                'tahunList',
                'pesanans',
                'totalPesanan',
                'totalMeter',
                'totalOmzet',
                'totalDp',
                'totalPelunasan',
                'totalPiutang',
                'pesananMenunggu',
                'pesananDiproses',
                'pesananSelesai',
                'pesananDibatalkan',
                'produkTerlaris',
                'pelangganTerbesar'
            )
        );
    }

  
   public function exportExcel(Request $request)
{
    $bulan = (int) $request->input('bulan', now()->month);
    $tahun = (int) $request->input('tahun', now()->year);

    $data = Pesanan::with(['pelanggan', 'produk'])
        ->whereYear('tanggal_pesan', $tahun)
        ->whereMonth('tanggal_pesan', $bulan)
        ->latest('tanggal_pesan')
        ->get();

    // Pastikan view ditemukan, jika lokasi view di 'backend.rekap.excel', sesuaikan nama view-nya
    $viewPath = view()->exists('admin.rekap.excel') ? 'admin.rekap.excel' : 'backend.rekap.excel';
    
    $html = view($viewPath, compact('data', 'bulan', 'tahun'))->render();

    $fileName = 'Rekap_Bulanan_' . $bulan . '_' . $tahun . '.xls';

    // Bersihkan output buffer jika ada isi tersisa agar tidak memicu ERR_INVALID_RESPONSE
    if (ob_get_length()) {
        ob_end_clean();
    }

    return response($html, 200, [
        'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
        'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        'Cache-Control' => 'max-age=0, no-cache, must-revalidate',
        'Pragma' => 'public',
    ]);
}
}