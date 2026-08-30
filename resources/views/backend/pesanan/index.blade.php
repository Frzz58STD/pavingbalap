@extends('backend.layouts.master')

@section('title', 'Manajemen Pesanan')

@section('content')

@push('styles')
<style>
    /* Metric Cards */
    .stat-card {
        background: #2a2e39;
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.25s ease-in-out;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    /* Container Card */
    .custom-card {
        background: #2a2e39;
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
    }

    /* Modern Table Styling */
    .table-modern {
        color: #e4e6eb;
        margin-bottom: 0;
    }
    .table-modern thead th {
        background: rgba(0, 0, 0, 0.25);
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
    .table-modern tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-modern tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.025);
    }

    /* Avatar & Initials */
    .avatar-initial {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0d6efd, #0dcaf0);
        color: #fff;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    /* Status Badges */
    .badge-soft {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .status-menunggu { background: rgba(255, 193, 7, 0.15); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.3); }
    .status-diproses { background: rgba(13, 110, 253, 0.15); color: #0d6efd; border: 1px solid rgba(13, 110, 253, 0.3); }
    .status-selesai, .status-lunas { background: rgba(25, 135, 84, 0.15); color: #198754; border: 1px solid rgba(25, 135, 84, 0.3); }
    .status-dibatalkan { background: rgba(220, 53, 69, 0.15); color: #dc3545; border: 1px solid rgba(220, 53, 69, 0.3); }

    /* Action Icon Buttons */
    .btn-action-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    .btn-action-icon:hover {
        transform: translateY(-2px);
    }

    /* Input & Navigation Filters */
    .search-box .form-control {
        background: #191c24;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        border-radius: 8px;
        padding-left: 38px;
    }
    .search-box .form-control:focus {
        border-color: #0d6efd;
        box-shadow: none;
    }
    .search-box .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }

    .nav-pills-custom .nav-link {
        color: #8c98a4;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 13px;
        transition: all 0.2s;
    }
    .nav-pills-custom .nav-link.active {
        background-color: #0d6efd;
        color: #fff;
    }
</style>
@endpush

{{-- Header Page --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Manajemen Pesanan</h3>
        <p class="text-muted mb-0">Monitor transaksi, pengelolaan stok, dan pembuatan faktur pesanan.</p>
    </div>
    <a href="{{ route('admin.pesanan.create') }}" class="btn btn-primary px-4 py-2 shadow-sm d-inline-flex align-items-center justify-content-center" style="border-radius: 8px;">
        <i class="mdi mdi-plus-circle me-2 fs-6"></i> Buat Pesanan Baru
    </a>
</div>

{{-- Top Statistics Row --}}
<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                <i class="mdi mdi-cart-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Total Pesanan</span>
                <h4 class="mb-0 text-white font-weight-bold">{{ $pesanans->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                <i class="mdi mdi-cash-multiple"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Total Nilai Transaksi</span>
                <h4 class="mb-0 text-white font-weight-bold">
                    Rp {{ number_format($pesanans->sum('total'), 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                <i class="mdi mdi-clock-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Perlu Diproses</span>
                <h4 class="mb-0 text-white font-weight-bold">
                    {{ $pesanans->whereIn('status', ['menunggu', 'diproses'])->count() }}
                </h4>
            </div>
        </div>
    </div>
</div>

{{-- Alert Messages --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 text-white mb-4" role="alert" style="background: rgba(25, 135, 84, 0.2); border-left: 4px solid #198754 !important;">
        <i class="mdi mdi-check-circle-outline me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 text-white mb-4" role="alert" style="background: rgba(220, 53, 69, 0.2); border-left: 4px solid #dc3545 !important;">
        <div class="d-flex align-items-center mb-1">
            <i class="mdi mdi-alert-circle-outline me-2 fs-5"></i>
            <strong>Terjadi kesalahan:</strong>
        </div>
        <ul class="mb-0 ps-4">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Main Content Table Card --}}
<div class="custom-card">
    <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10">
        <div class="row align-items-center g-3">
            <div class="col-lg-6">
                <ul class="nav nav-pills nav-pills-custom gap-1" id="statusFilterTab">
                    <li class="nav-item">
                        <button class="nav-link active" onclick="filterStatus('all')">Semua</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="filterStatus('diproses')">Diproses</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="filterStatus('selesai')">Selesai</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="filterStatus('dibatalkan')">Dibatalkan</button>
                    </li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="position-relative search-box">
                    <i class="mdi mdi-magnify search-icon"></i>
                    <input type="text" id="orderSearch" class="form-control" placeholder="Cari pelanggan, produk, atau ID pesanan...">
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle" id="pesananTable">
            <thead>
                <tr>
                    <th width="4%">#</th>
                    <th width="20%">Pelanggan</th>
                    <th width="20%">Produk</th>
                    <th width="10%">Volume</th>
                    <th width="14%">Total Harga</th>
                    <th width="14%">Pembayaran</th>
                    <th width="10%">Tanggal</th>
                    <th width="8%">Status</th>
                    <th width="10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanans as $pesanan)
                    <tr data-status="{{ strtolower($pesanan->status) }}">
                        {{-- NOMOR --}}
                        <td class="text-muted fs-7">{{ $loop->iteration }}</td>

                        {{-- PELANGGAN --}}
                        <td>
                            @if($pesanan->pelanggan)
                                <div class="d-flex align-items-center">
                                    <div class="avatar-initial me-2.5">
                                        {{ strtoupper(substr($pesanan->pelanggan->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-white font-weight-semibold fs-7">{{ $pesanan->pelanggan->nama }}</h6>
                                        <small class="text-muted d-block" style="font-size: 11px;">
                                            <i class="mdi mdi-phone me-1"></i>{{ $pesanan->pelanggan->no_hp ?? '-' }}
                                        </small>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted italic small"><i class="mdi mdi-account-off-outline me-1"></i>Tidak Ditemukan</span>
                            @endif
                        </td>

                        {{-- PRODUK --}}
                        <td>
                            @if($pesanan->produk)
                                <div>
                                    <span class="text-white font-weight-semibold d-block">{{ $pesanan->produk->nama }}</span>
                                    <small class="text-muted" style="font-size: 11px;">
                                        Rp {{ number_format($pesanan->harga ?? $pesanan->produk->harga ?? 0, 0, ',', '.') }} / m²
                                    </small>
                                </div>
                            @else
                                <span class="text-muted italic small"><i class="mdi mdi-package-variant-closed me-1"></i>Produk Dihapus</span>
                            @endif
                        </td>

                        {{-- JUMLAH / VOLUME --}}
                        <td>
                            <span class="badge bg-dark text-light border border-secondary border-opacity-25 px-2.5 py-1.5 font-weight-semibold">
                                {{ number_format((float)($pesanan->jumlah ?? 0), 2, ',', '.') }} m²
                            </span>
                        </td>

                        {{-- TOTAL --}}
                        <td>
                            <span class="text-success font-weight-bold fs-6">
                                Rp {{ number_format((float)($pesanan->total ?? 0), 0, ',', '.') }}
                            </span>
                        </td>

                        {{-- PEMBAYARAN --}}
                        <td>
                            <div class="d-flex flex-column gap-1" style="font-size: 11px;">
                                <div class="text-muted">
                                    <span class="text-light font-weight-semibold">DP:</span> 
                                    Rp {{ number_format((float)($pesanan->dp ?? 0), 0, ',', '.') }}
                                </div>
                                <div class="text-muted">
                                    <span class="text-light font-weight-semibold">Sisa:</span> 
                                    <span class="{{ ($pesanan->pelunasan ?? 0) > 0 ? 'text-warning' : 'text-success' }}">
                                        Rp {{ number_format((float)($pesanan->pelunasan ?? 0), 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        {{-- TANGGAL --}}
                        <td>
                            <div class="text-light small">
                                @if($pesanan->tanggal_pesan)
                                    <div>{{ $pesanan->tanggal_pesan->format('d/m/Y') }}</div>
                                    <small class="text-muted" style="font-size: 10px;">{{ $pesanan->tanggal_pesan->format('H:i') }} WIB</small>
                                @elseif($pesanan->created_at)
                                    <div>{{ $pesanan->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted" style="font-size: 10px;">{{ $pesanan->created_at->format('H:i') }} WIB</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>

                        {{-- STATUS --}}
                        <td>
                            <span class="badge-soft status-{{ strtolower($pesanan->status) }}">
                                <i class="mdi mdi-circle-medium"></i> {{ ucfirst($pesanan->status) }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.pesanan.show', $pesanan->id) }}" 
                                   class="btn btn-action-icon btn-outline-info" 
                                   data-bs-toggle="tooltip" 
                                   title="Lihat Detail">
                                    <i class="mdi mdi-eye-outline"></i>
                                </a>

                                <a href="{{ route('admin.pesanan.edit', $pesanan->id) }}" 
                                   class="btn btn-action-icon btn-outline-warning" 
                                   data-bs-toggle="tooltip" 
                                   title="Edit Pesanan">
                                    <i class="mdi mdi-pencil-outline"></i>
                                </a>

                                <a href="{{ route('admin.pesanan.invoice', $pesanan->id) }}" 
                                   class="btn btn-action-icon btn-outline-success" 
                                   target="_blank" 
                                   data-bs-toggle="tooltip" 
                                   title="Cetak Invoice">
                                    <i class="mdi mdi-printer"></i>
                                </a>

                                <form action="{{ route('admin.pesanan.destroy', $pesanan->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-action-icon btn-outline-danger" 
                                            onclick="return confirm('Yakin ingin menghapus pesanan ini? Stok akan otomatis dikembalikan.')"
                                            data-bs-toggle="tooltip" 
                                            title="Hapus">
                                        <i class="mdi mdi-trash-can-outline"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="py-4">
                                <i class="mdi mdi-cart-off display-4 text-muted d-block mb-3"></i>
                                <h6 class="text-white mb-1">Belum Ada Pesanan Terdaftar</h6>
                                <p class="text-muted small mb-3">Pesanan baru yang dibuat akan muncul di tabel ini.</p>
                                <a href="{{ route('admin.pesanan.create') }}" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-plus"></i> Buat Pesanan Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(method_exists($pesanans, 'links'))
        <div class="p-3 p-md-4 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
            <span class="text-muted small">
                Menampilkan {{ $pesanans->firstItem() ?? 0 }} - {{ $pesanans->lastItem() ?? 0 }} dari {{ $pesanans->total() ?? $pesanans->count() }} pesanan
            </span>
            <div>
                {{ $pesanans->links() }}
            </div>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // Live Search Table
    document.getElementById('orderSearch')?.addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let tableRows = document.querySelectorAll('#pesananTable tbody tr');

        tableRows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });

    // Quick Status Filter Tabs
    function filterStatus(status) {
        // Active Tab Toggle
        const tabs = document.querySelectorAll('#statusFilterTab .nav-link');
        tabs.forEach(tab => tab.classList.remove('active'));
        event.target.classList.add('active');

        // Table Row Filter
        const rows = document.querySelectorAll('#pesananTable tbody tr');
        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            if (status === 'all' || rowStatus === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Initialize Tooltips
    document.addEventListener("DOMContentLoaded", function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush