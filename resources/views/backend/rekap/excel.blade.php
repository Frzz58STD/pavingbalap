<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Bulanan {{ $bulan }}-{{ $tahun }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }
        th, td {
            border: 1px solid #CBD5E1;
            padding: 8px 10px;
            vertical-align: middle;
        }
        
        /* HEADER LAPORAN */
        .title-main {
            font-size: 16pt;
            font-weight: bold;
            text-align: center;
            color: #1E293B;
        }
        .title-sub {
            font-size: 11pt;
            text-align: center;
            color: #64748B;
        }
        .section-header {
            font-size: 11pt;
            font-weight: bold;
            color: #0F172A;
            background-color: #F1F5F9;
        }

        /* RINGKASAN EKSEKUTIF */
        .summary-label {
            background-color: #F8FAFC;
            font-weight: bold;
            color: #475569;
        }
        .summary-val {
            font-weight: bold;
            text-align: right;
        }

        /* TABEL DETAIL */
        .th-header {
            background-color: #1E3A8A;
            color: #FFFFFF;
            font-weight: bold;
            text-align: center;
        }
        .tfoot-total {
            background-color: #D1FAE5;
            font-weight: bold;
            color: #065F46;
        }

        /* HELPER CLASSES */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .text-danger { color: #DC2626; }
        .text-success { color: #16A34A; }
    </style>
</head>
<body>

    @php
        $namaBulan = \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F');

        // Kalkulasi awal untuk Ringkasan Eksekutif
        $totalPesanan = count($data);
        $sumMeter = 0;
        $sumOmzet = 0;
        $sumDp = 0;
        $sumPelunasan = 0;
        $sumPiutang = 0;

        foreach ($data as $item) {
            $total = $item->total ?? 0;
            $dp = $item->dp ?? 0;
            $pelunasan = $item->pelunasan ?? 0;
            $piutang = max(0, $total - ($dp + $pelunasan));

            $sumMeter += $item->jumlah ?? 0;
            $sumOmzet += $total;
            $sumDp += $dp;
            $sumPelunasan += $pelunasan;
            $sumPiutang += $piutang;
        }
    @endphp

    <!-- 1. JUDUL LAPORAN -->
    <table>
        <tr>
            <td colspan="10" class="title-main">LAPORAN REKAP PENJUALAN PAVING BALAP</td>
        </tr>
        <tr>
            <td colspan="10" class="title-sub">Periode: {{ $namaBulan }} {{ $tahun }}</td>
        </tr>
        <tr><td colspan="10"></td></tr> <!-- Baris Kosong -->
    </table>

    <!-- 2. RINGKASAN PERFORMA (EXECUTIVE SUMMARY) -->
    <table>
        <tr>
            <td colspan="10" class="section-header">RINGKASAN PERFORMA BULANAN</td>
        </tr>
        <tr>
            <td colspan="2" class="summary-label">Total Pesanan</td>
            <td class="summary-val">{{ number_format($totalPesanan, 0, ',', '.') }} Transaksi</td>
            <td colspan="2" class="summary-label">Total Volume Terjual</td>
            <td class="summary-val">{{ number_format($sumMeter, 2, ',', '.') }} m²</td>
            <td colspan="2" class="summary-label">Total Omzet (Kotor)</td>
            <td colspan="2" class="summary-val">Rp {{ number_format($sumOmzet, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="2" class="summary-label">Total Uang Muka (DP)</td>
            <td class="summary-val">Rp {{ number_format($sumDp, 0, ',', '.') }}</td>
            <td colspan="2" class="summary-label">Total Pelunasan Masuk</td>
            <td class="summary-val text-success">Rp {{ number_format($sumPelunasan, 0, ',', '.') }}</td>
            <td colspan="2" class="summary-label">Sisa Piutang (Belum Lunas)</td>
            <td colspan="2" class="summary-val text-danger">Rp {{ number_format($sumPiutang, 0, ',', '.') }}</td>
        </tr>
        <tr><td colspan="10"></td></tr> <!-- Baris Kosong -->
    </table>

    <!-- 3. TABEL DETAIL TRANSAKSI -->
    <table>
        <thead>
            <tr>
                <td colspan="10" class="section-header">RINCIAN TRANSAKSI DETAIL</td>
            </tr>
            <tr>
                <th class="th-header" width="5">No</th>
                <th class="th-header" width="14">Tanggal Pesan</th>
                <th class="th-header" width="22">Nama Pelanggan</th>
                <th class="th-header" width="24">Produk</th>
                <th class="th-header" width="14">Volume (m²)</th>
                <th class="th-header" width="18">Total Omzet (Rp)</th>
                <th class="th-header" width="16">DP Masuk (Rp)</th>
                <th class="th-header" width="16">Pelunasan (Rp)</th>
                <th class="th-header" width="16">Sisa Piutang (Rp)</th>
                <th class="th-header" width="14">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $index => $item)
                @php
                    $total = $item->total ?? 0;
                    $dp = $item->dp ?? 0;
                    $pelunasan = $item->pelunasan ?? 0;
                    $piutang = max(0, $total - ($dp + $pelunasan));
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pesan)->format('d/m/Y') }}</td>
                    <td>{{ $item->pelanggan->nama ?? '-' }}</td>
                    <td>{{ $item->produk->nama ?? ($item->produk->nama_produk ?? '-') }}</td>
                    <td class="text-right">{{ number_format($item->jumlah ?? 0, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($total, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($dp, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($pelunasan, 0, ',', '.') }}</td>
                    <td class="text-right {{ $piutang > 0 ? 'text-danger text-bold' : '' }}">
                        {{ number_format($piutang, 0, ',', '.') }}
                    </td>
                    <td class="text-center">{{ ucfirst($item->status ?? '-') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if(count($data) > 0)
        <tfoot>
            <tr class="tfoot-total">
                <td colspan="4" class="text-bold text-center">TOTAL KESELURUHAN</td>
                <td class="text-right">{{ number_format($sumMeter, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($sumOmzet, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($sumDp, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($sumPelunasan, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($sumPiutang, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>

</body>
</html>