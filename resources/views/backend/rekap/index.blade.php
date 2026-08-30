@extends('backend.layouts.master')

@section('title', 'Rekap Bulanan')

@push('styles')
<style>
    /* Stats Widget & Card Modern Dark */
    .stat-card {
        background: #2a2e39;
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 20px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    /* Cards & Containers */
    .custom-table-card {
        background: #2a2e39;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    /* Form Controls Dark */
    .filter-label {
        font-size: 11px;
        font-weight: 700;
        color: #8c98a4;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }
    .form-control-modern {
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 10px 14px;
        font-size: 14px;
        font-weight: 500;
        color: #ffffff;
        background-color: rgba(0, 0, 0, 0.2);
    }
    .form-control-modern:focus {
        border-color: #38bdf8;
        background-color: rgba(0, 0, 0, 0.3);
        color: #ffffff;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
    }

    /* Table Styling */
    .table-modern {
        color: #e4e6eb;
        margin-bottom: 0;
    }
    .table-modern thead th {
        background: rgba(0, 0, 0, 0.2);
        color: #8c98a4;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.8px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 14px 18px;
    }
    .table-modern tbody td {
        padding: 14px 18px;
        vertical-align: middle;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: #e4e6eb;
    }
    .table-modern tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.02);
    }

    /* Rank & Progress Styling */
    .produk-rank {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: rgba(0, 0, 0, 0.3);
        color: #8c98a4;
        font-weight: 700;
        font-size: 13px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }
    .produk-rank-1 { background: rgba(234, 179, 8, 0.2); color: #facc15; border-color: rgba(234, 179, 8, 0.4); }
    .produk-rank-2 { background: rgba(148, 163, 184, 0.2); color: #cbd5e1; border-color: rgba(148, 163, 184, 0.4); }
    .produk-rank-3 { background: rgba(249, 115, 22, 0.2); color: #fb923c; border-color: rgba(249, 115, 22, 0.4); }

    .progress-custom {
        height: 6px;
        border-radius: 10px;
        background-color: rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }

    /* Soft Badges */
    .badge-soft-primary { background: rgba(14, 165, 233, 0.15); color: #38bdf8; }
    .badge-soft-success { background: rgba(34, 197, 94, 0.15); color: #4ade80; }
    .badge-soft-warning { background: rgba(234, 179, 8, 0.15); color: #facc15; }
    .badge-soft-danger  { background: rgba(239, 68, 68, 0.15); color: #f87171; }
    .badge-soft-info    { background: rgba(168, 85, 247, 0.15); color: #c084fc; }
    .badge-soft-secondary { background: rgba(255, 255, 255, 0.08); color: #94a3b8; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Rekap Bulanan</h3>
        <p class="text-muted mb-0">Ringkasan performa & transaksi PavingBalap periode <strong>{{ $namaBulan }} {{ $tahun }}</strong>.</p>
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-sm btn-outline-light px-3" style="border-radius: 8px;">
            <i class="mdi mdi-printer me-1"></i> Cetak Laporan
        </button>
    </div>
</div>

{{-- Filter Section --}}
<div class="custom-table-card mb-4">
    <div class="p-3 p-md-4">
        <form action="{{ route('admin.rekap.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="filter-label">Pilih Bulan</label>
                    <select name="bulan" class="form-control form-control-modern">
                        @foreach(range(1, 12) as $i)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="filter-label">Pilih Tahun</label>
                    <select name="tahun" class="form-control form-control-modern">
                        @foreach($tahunList as $item)
                            <option value="{{ $item }}" {{ $tahun == $item ? 'selected' : '' }}>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 font-weight-bold" style="border-radius: 10px; padding: 10px;">
                        <i class="mdi mdi-filter-variant me-1"></i> Tampilkan Rekap
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Top Summary Widgets Grid --}}
<div class="row mb-4">
    {{-- TOTAL PESANAN --}}
    <div class="col-md-4 col-sm-6 mb-3">
        <div class="stat-card d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small d-block mb-1">TOTAL PESANAN</span>
                <h3 class="mb-0 text-white font-weight-bold">{{ number_format($totalPesanan, 0, ',', '.') }}</h3>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="mdi mdi-cart-outline"></i>
            </div>
        </div>
    </div>

    {{-- TOTAL VOLUME --}}
    <div class="col-md-4 col-sm-6 mb-3">
        <div class="stat-card d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small d-block mb-1">VOLUME TERJUAL</span>
                <h3 class="mb-0 text-white font-weight-bold">
                    {{ number_format($totalMeter, 2, ',', '.') }} <small class="text-muted fs-6 font-weight-normal">m²</small>
                </h3>
            </div>
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="mdi mdi-ruler-square"></i>
            </div>
        </div>
    </div>

    {{-- TOTAL OMZET --}}
    <div class="col-md-4 col-sm-6 mb-3">
        <div class="stat-card d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small d-block mb-1">TOTAL OMZET</span>
                <h3 class="mb-0 text-success font-weight-bold">
                    Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                </h3>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="mdi mdi-cash-multiple"></i>
            </div>
        </div>
    </div>

    {{-- TOTAL DP --}}
    <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
        <div class="stat-card d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small d-block mb-1">TOTAL DP MASUK</span>
                <h3 class="mb-0 text-white font-weight-bold">
                    Rp {{ number_format($totalDp, 0, ',', '.') }}
                </h3>
            </div>
            <div class="stat-icon bg-opacity-10 text-purple" style="background: rgba(168, 85, 247, 0.15); color: #c084fc;">
                <i class="mdi mdi-cash-check"></i>
            </div>
        </div>
    </div>

    {{-- TOTAL PELUNASAN --}}
    <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
        <div class="stat-card d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small d-block mb-1">TOTAL PELUNASAN</span>
                <h3 class="mb-0 text-white font-weight-bold">
                    Rp {{ number_format($totalPelunasan, 0, ',', '.') }}
                </h3>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="mdi mdi-cash-plus"></i>
            </div>
        </div>
    </div>

    {{-- PIUTANG / BELUM LUNAS --}}
    <div class="col-md-4 col-sm-6">
        <div class="stat-card d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small d-block mb-1">SISA PIUTANG</span>
                <h3 class="mb-0 text-danger font-weight-bold">
                    Rp {{ number_format($totalPiutang, 0, ',', '.') }}
                </h3>
            </div>
            <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                <i class="mdi mdi-alert-circle-outline"></i>
            </div>
        </div>
    </div>
</div>

{{-- Middle Section: Status + Best Selling --}}
<div class="row mb-4">

    {{-- Status Pesanan --}}
    <div class="col-lg-4 mb-4 mb-lg-0">
        <div class="custom-table-card h-100 d-flex flex-column justify-content-between">
            <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10">
                <h5 class="mb-0 text-white font-weight-bold">Status Pesanan</h5>
                <span class="text-muted small">Breakdown status transaksi bulan ini</span>
            </div>

            <div class="p-3 p-md-4">
                <div class="mb-4" style="height: 160px; position: relative;">
                    <canvas id="statusChart"></canvas>
                </div>

                @php
                    $grandTotalStatus = max(($pesananMenunggu + $pesananDiproses + $pesananSelesai + $pesananDibatalkan), 1);
                @endphp

                <div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted"><i class="mdi mdi-circle me-1" style="color: #facc15;"></i> Menunggu</span>
                            <strong class="text-white">{{ $pesananMenunggu }}</strong>
                        </div>
                        <div class="progress progress-custom">
                            <div class="progress-bar" style="width: {{ ($pesananMenunggu / $grandTotalStatus) * 100 }}%; background-color: #facc15;"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted"><i class="mdi mdi-circle me-1" style="color: #c084fc;"></i> Diproses</span>
                            <strong class="text-white">{{ $pesananDiproses }}</strong>
                        </div>
                        <div class="progress progress-custom">
                            <div class="progress-bar" style="width: {{ ($pesananDiproses / $grandTotalStatus) * 100 }}%; background-color: #c084fc;"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted"><i class="mdi mdi-circle me-1" style="color: #4ade80;"></i> Selesai</span>
                            <strong class="text-white">{{ $pesananSelesai }}</strong>
                        </div>
                        <div class="progress progress-custom">
                            <div class="progress-bar" style="width: {{ ($pesananSelesai / $grandTotalStatus) * 100 }}%; background-color: #4ade80;"></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted"><i class="mdi mdi-circle me-1" style="color: #f87171;"></i> Dibatalkan</span>
                            <strong class="text-white">{{ $pesananDibatalkan }}</strong>
                        </div>
                        <div class="progress progress-custom">
                            <div class="progress-bar" style="width: {{ ($pesananDibatalkan / $grandTotalStatus) * 100 }}%; background-color: #f87171;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Produk Terlaris --}}
    <div class="col-lg-8">
        <div class="custom-table-card h-100">
            <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10">
                <h5 class="mb-0 text-white font-weight-bold">Produk Terlaris</h5>
                <span class="text-muted small">Peringkat produk berdasarkan volume luas (m²) terjual</span>
            </div>

            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th width="8%">Rank</th>
                            <th>Produk</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-end">Volume Terjual</th>
                            <th class="text-end">Kontribusi Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produkTerlaris as $item)
                            <tr>
                                <td>
                                    <div class="produk-rank {{ $loop->iteration <= 3 ? 'produk-rank-' . $loop->iteration : '' }}">
                                        {{ $loop->iteration }}
                                    </div>
                                </td>
                                <td>
                                    <span class="text-white font-weight-bold d-block">{{ $item['produk']->nama ?? 'Produk Tidak Terdaftar' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-soft-primary px-2 py-1">{{ $item['transaksi'] }} Order</span>
                                </td>
                                <td class="text-end">
                                    <strong class="text-white">{{ number_format($item['jumlah'], 2, ',', '.') }}</strong> <span class="text-muted small">m²</span>
                                </td>
                                <td class="text-end font-weight-bold text-success">
                                    Rp {{ number_format($item['omzet'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="mdi mdi-package-variant display-4 text-muted d-block mb-2"></i>
                                    <span class="text-muted small">Belum ada data penjualan pada periode ini.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Detail Transaksi Table --}}
<div class="custom-table-card mb-4">
    <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 text-white font-weight-bold">Detail Transaksi</h5>
            <span class="text-muted small">Daftar rincian transaksi periode {{ $namaBulan }} {{ $tahun }}</span>
        </div>
        <span class="badge badge-soft-primary px-3 py-2" style="border-radius: 8px;">
            Total: {{ count($pesanans) }} Transaksi
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th class="text-end">Jumlah (m²)</th>
                    <th class="text-end">Total Harga</th>
                    <th class="text-end">DP Masuk</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanans as $pesanan)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td class="text-white">
                            <i class="mdi mdi-calendar-blank-outline text-muted me-1"></i>
                            {{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="text-white font-weight-bold d-block">{{ $pesanan->pelanggan->nama ?? '-' }}</span>
                        </td>
                        <td class="text-white">{{ $pesanan->produk->nama ?? '-' }}</td>
                        <td class="text-end font-weight-semibold text-white">
                            {{ number_format($pesanan->jumlah ?? 0, 2, ',', '.') }} m²
                        </td>
                        <td class="text-end font-weight-bold text-white">
                            Rp {{ number_format($pesanan->total ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-end text-muted">
                            Rp {{ number_format($pesanan->dp ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @php
                                $statusBadge = match(strtolower($pesanan->status ?? '')) {
                                    'menunggu', 'pending' => 'badge-soft-warning',
                                    'diproses', 'process'  => 'badge-soft-info',
                                    'selesai', 'completed' => 'badge-soft-success',
                                    'dibatalkan', 'cancel' => 'badge-soft-danger',
                                    default => 'badge-soft-primary',
                                };
                            @endphp
                            <span class="badge {{ $statusBadge }} px-2 py-1 font-weight-normal">
                                {{ ucfirst($pesanan->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="mdi mdi-file-document-outline display-4 text-muted d-block mb-2"></i>
                            <span class="text-muted small">Tidak ada transaksi yang tercatat pada periode ini.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Script Doughnut Chart --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'],
                datasets: [{
                    data: [
                        {{ $pesananMenunggu }},
                        {{ $pesananDiproses }},
                        {{ $pesananSelesai }},
                        {{ $pesananDibatalkan }}
                    ],
                    backgroundColor: ['#facc15', '#c084fc', '#4ade80', '#f87171'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '75%'
            }
        });
    });
</script>

@endsection