@extends('backend.layouts.master')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* Stats Widget */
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

    /* Main Table Container & Cards */
    .custom-table-card {
        background: #2a2e39;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.05);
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
    }
    .table-modern tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.02);
    }

    /* Customer & Product Formatting */
    .customer-name {
        color: #ffffff;
        font-weight: 600;
        display: block;
    }
    .customer-address {
        color: #8c98a4;
        font-size: 11px;
        display: block;
        max-width: 180px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Inventory Items */
    .bahan-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        margin-bottom: 10px;
        background: rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .bahan-item:hover {
        transform: translateX(3px);
        border-color: rgba(56, 189, 248, 0.3);
    }
    .bahan-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: rgba(56, 189, 248, 0.15);
        color: #38bdf8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    /* Info System Grid */
    .info-item {
        display: flex;
        align-items: center;
        padding: 14px;
        background: rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        transition: transform 0.2s ease;
    }
    .info-item:hover {
        transform: translateY(-2px);
    }
    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: rgba(14, 165, 233, 0.15);
        color: #38bdf8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-right: 12px;
    }

    /* Soft Badges */
    .badge-soft-primary { background: rgba(14, 165, 233, 0.15); color: #38bdf8; }
    .badge-soft-success { background: rgba(34, 197, 94, 0.15); color: #4ade80; }
    .badge-soft-warning { background: rgba(234, 179, 8, 0.15); color: #facc15; }
    .badge-soft-danger  { background: rgba(239, 68, 68, 0.15); color: #f87171; }
    .badge-soft-info    { background: rgba(168, 85, 247, 0.15); color: #c084fc; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Dashboard</h3>
        <p class="text-muted mb-0">Selamat datang di sistem manajemen PavingBalap.</p>
    </div>
</div>

{{-- Top Summary Widgets --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small d-block mb-1">TOTAL PRODUK</span>
                <h3 class="mb-0 text-white font-weight-bold">{{ number_format($countProduk, 0, ',', '.') }}</h3>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="mdi mdi-package-variant"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small d-block mb-1">TOTAL PELANGGAN</span>
                <h3 class="mb-0 text-white font-weight-bold">{{ number_format($countPelanggan, 0, ',', '.') }}</h3>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="mdi mdi-account-group"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small d-block mb-1">TOTAL PESANAN</span>
                <h3 class="mb-0 text-white font-weight-bold">{{ number_format($countPesanan, 0, ',', '.') }}</h3>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="mdi mdi-cart-outline"></i>
            </div>
        </div>
    </div>
</div>

{{-- Main Grid --}}
<div class="row mb-4">
    {{-- Recent Orders Section --}}
    <div class="col-lg-8 mb-4 mb-lg-0">
        <div class="custom-table-card h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 text-white font-weight-bold">Pesanan Terbaru</h5>
                        <span class="text-muted small">Transaksi pesanan yang baru masuk</span>
                    </div>
                    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="mdi mdi-eye me-1"></i> Lihat Semua
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-modern align-middle">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="25%">Pelanggan</th>
                                <th width="25%">Produk</th>
                                <th width="15%">Jumlah</th>
                                <th width="15%">Total</th>
                                <th width="15%" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pesananTerbaru as $pesanan)
                                @php
                                    $statusBadge = match(strtolower($pesanan->status ?? '')) {
                                        'menunggu', 'pending' => 'badge-soft-warning',
                                        'diproses', 'process'  => 'badge-soft-info',
                                        'selesai', 'completed' => 'badge-soft-success',
                                        'dibatalkan', 'cancel' => 'badge-soft-danger',
                                        default => 'badge-soft-primary',
                                    };
                                @endphp
                                <tr>
                                    <td class="text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="customer-name">{{ $pesanan->pelanggan->nama ?? '-' }}</span>
                                        <span class="customer-address" title="{{ $pesanan->pelanggan->alamat ?? '' }}">
                                            <i class="mdi mdi-map-marker-outline me-1"></i>{{ $pesanan->pelanggan->alamat ?? 'Alamat belum tersedia' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-white d-block font-weight-semibold">{{ $pesanan->produk->nama ?? '-' }}</span>
                                        <span class="text-muted small">Rp {{ number_format($pesanan->produk->harga ?? 0, 0, ',', '.') }} / m²</span>
                                    </td>
                                    <td>
                                        <span class="text-white font-weight-semibold">{{ number_format($pesanan->jumlah ?? 0, 2, ',', '.') }}</span>
                                        <span class="text-muted small">m²</span>
                                    </td>
                                    <td>
                                        <strong class="text-white">Rp {{ number_format($pesanan->total ?? 0, 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $statusBadge }} px-2 py-1 font-weight-normal">
                                            {{ ucfirst($pesanan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="mdi mdi-cart-off display-4 text-muted d-block mb-2"></i>
                                        <span class="text-muted small">Belum ada pesanan terbaru.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Raw Materials Stock Section --}}
    <div class="col-lg-4">
        <div class="custom-table-card h-100">
            <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10">
                <h5 class="mb-0 text-white font-weight-bold">Stok Bahan Baku</h5>
                <span class="text-muted small">Persediaan terkini berdasarkan kategori</span>
            </div>

            <div class="p-3 p-md-4">
                @forelse($bahanBakus as $kategori => $bahans)
                    <div class="mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-white font-weight-bold small text-uppercase" style="letter-spacing: 0.5px;">
                                <i class="mdi mdi-folder-outline me-1 text-primary"></i>{{ ucfirst($kategori) }}
                            </span>
                            <span class="badge badge-soft-primary font-weight-normal">{{ $bahans->count() }} item</span>
                        </div>

                        @foreach($bahans as $bahan)
                            @php
                                $nama = strtolower($bahan->nama ?? '');
                                $icon = str_contains($nama, 'semen') ? 'mdi-wall' : (str_contains($nama, 'pasir') ? 'mdi-grain' : (str_contains($nama, 'abu') ? 'mdi-dots-grid' : 'mdi-cube-outline'));
                                $stok = $bahan->jumlah ?? 0;
                                
                                $stockBadge = $stok <= 0 ? 'badge-soft-danger' : ($stok <= 10 ? 'badge-soft-warning' : 'badge-soft-success');
                                $stockText  = $stok <= 0 ? 'Habis' : ($stok <= 10 ? 'Menipis' : 'Aman');
                            @endphp

                            <div class="bahan-item">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bahan-icon me-2">
                                        <i class="mdi {{ $icon }}"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-white font-weight-semibold fs-6">{{ $bahan->nama }}</h6>
                                        <small class="text-muted">Persediaan tersedia</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="text-white font-weight-bold d-block">{{ number_format($stok, 2, ',', '.') }} <small class="text-muted font-weight-normal">{{ $bahan->satuan }}</small></span>
                                    <span class="badge {{ $stockBadge }} px-2 py-0-5 font-weight-normal" style="font-size: 10px;">
                                        {{ $stockText }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="mdi mdi-package-variant-closed display-4 text-muted d-block mb-2"></i>
                        <span class="text-muted small">Belum ada data bahan baku.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Quick Navigation / Info System Section --}}
<div class="row">
    <div class="col-12">
        <div class="custom-table-card p-3 p-md-4">
            <h5 class="mb-1 text-white font-weight-bold">Informasi Sistem</h5>
            <p class="text-muted small mb-3">Akses cepat pengelolaan modul PavingBalap.</p>

            <div class="row g-3">
                @foreach([
                    ['mdi-package-variant', 'Kelola produk paving.', 'Kelola Produk'],
                    ['mdi-account-group', 'Kelola data pelanggan.', 'Kelola Pelanggan'],
                    ['mdi-cart-outline', 'Kelola daftar pesanan.', 'Kelola Pesanan'],
                    ['mdi-cube-outline', 'Kelola stok bahan baku.', 'Kelola Bahan Baku']
                ] as $info)
                    <div class="col-md-3 col-sm-6">
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="mdi {{ $info[0] }}"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-white font-weight-semibold fs-6">{{ $info[2] }}</h6>
                                <span class="text-muted small">{{ $info[1] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection