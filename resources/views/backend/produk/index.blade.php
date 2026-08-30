@extends('backend.layouts.master')

@section('title', 'Daftar Produk Paving')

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

    /* Main Table Container */
    .custom-table-card {
        background: #2a2e39;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    /* Product Avatar Initial / Image */
    .product-avatar {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        object-fit: cover;
        background: rgba(255, 255, 255, 0.05);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #a0aec0;
        border: 1px solid rgba(255, 255, 255, 0.1);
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

    /* Action Buttons */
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
        transform: scale(1.1);
    }

    /* Search & Filter Inputs */
    .search-box .form-control {
        background: #191c24;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        border-radius: 8px;
        padding-left: 40px;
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

    /* Badges Soft */
    .badge-soft-primary { 
        background: rgba(14, 165, 233, 0.15); 
        color: #38bdf8; 
    }
    .badge-soft-info { 
        background: rgba(168, 85, 247, 0.15); 
        color: #c084fc; 
    }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Kelola Produk</h3>
        <p class="text-muted mb-0">Pantau dan kelola seluruh daftar produk paving serta stok real-time.</p>
    </div>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-primary btn-icon-text px-4 py-2 shadow-sm" style="border-radius: 8px;">
        <i class="mdi mdi-plus-circle me-2 fs-6"></i> Tambah Produk Baru
    </a>
</div>

{{-- Top Statistics Row --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                <i class="mdi mdi-cube-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Total Variasi Produk</span>
                <h4 class="mb-0 text-white font-weight-bold">{{ number_format($produks->count(), 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                <i class="mdi mdi-texture"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Total Estimasi Stok</span>
                <h4 class="mb-0 text-white font-weight-bold">{{ number_format($produks->sum('stok'), 2, ',', '.') }} <small class="fs-6 text-muted">m²</small></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                <i class="mdi mdi-alert-circle-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Stok Perlu Perhatian (&lt; 10 m²)</span>
                <h4 class="mb-0 text-white font-weight-bold">{{ $produks->where('stok', '<', 10)->count() }}</h4>
            </div>
        </div>
    </div>
</div>

{{-- Success & Error Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 text-white mb-4" role="alert" style="background: rgba(25, 135, 84, 0.2); border-left: 4px solid #198754 !important;">
        <i class="mdi mdi-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 text-white mb-4" role="alert" style="background: rgba(220, 53, 69, 0.2); border-left: 4px solid #dc3545 !important;">
        <div class="d-flex align-items-center mb-1">
            <i class="mdi mdi-alert-circle me-2 fs-5"></i>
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

{{-- Main Table Card --}}
<div class="custom-table-card">
    <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10">
        <div class="row align-items-center g-3">
            <div class="col-md-6">
                <h5 class="mb-0 text-white font-weight-bold">Daftar Produk Paving</h5>
                <span class="text-muted small">Menampilkan seluruh data produk paving terdaftar</span>
            </div>
            <div class="col-md-6">
                <div class="position-relative search-box">
                    <i class="mdi mdi-magnify search-icon"></i>
                    <input type="text" id="tableSearch" class="form-control" placeholder="Cari produk, motif, warna, atau ukuran...">
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle" id="produkTable">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="25%">Info Produk</th>
                    <th width="12%">Motif</th>
                    <th width="12%">Warna</th>
                    <th width="14%">Ukuran</th>
                    <th width="14%">Harga / m²</th>
                    <th width="10%">Stok</th>
                    <th width="8%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $produk)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="product-avatar me-3">
                                    @if(isset($produk->foto) && $produk->foto)
                                        <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama }}" class="product-avatar">
                                    @else
                                        <i class="mdi mdi-cube-outline fs-5 text-muted"></i>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-0 text-white font-weight-semibold">{{ $produk->nama }}</h6>
                                    <small class="text-muted">ID: #PRD-{{ str_pad($produk->id, 4, '0', STR_PAD_LEFT) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($produk->motif)
                                <span class="badge badge-soft-primary px-2 py-1 font-weight-normal">{{ $produk->motif }}</span>
                            @else
                                <span class="text-muted italic">-</span>
                            @endif
                        </td>
                        <td>
                            @if($produk->warna)
                                <span class="badge badge-soft-info px-2 py-1 font-weight-normal">{{ $produk->warna }}</span>
                            @else
                                <span class="text-muted italic">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="text-light">{{ $produk->ukuran ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="font-weight-bold text-success">
                                Rp {{ number_format($produk->harga ?? 0, 0, ',', '.') }}
                            </span>
                        </td>
                        <td>
                            @if(($produk->stok ?? 0) <= 0)
                                <span class="badge bg-danger text-white">Habis</span>
                            @elseif(($produk->stok ?? 0) < 10)
                                <span class="badge bg-warning text-dark">
                                    <i class="mdi mdi-alert-outline me-1"></i>{{ number_format($produk->stok, 2, ',', '.') }} m²
                                </span>
                            @else
                                <span class="badge bg-success text-white">
                                    {{ number_format($produk->stok, 2, ',', '.') }} m²
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.produk.show', $produk->id) }}" 
                                   class="btn btn-action-icon btn-outline-info" 
                                   data-bs-toggle="tooltip" 
                                   title="Detail">
                                    <i class="mdi mdi-eye-outline"></i>
                                </a>

                                <a href="{{ route('admin.produk.edit', $produk->id) }}" 
                                   class="btn btn-action-icon btn-outline-warning" 
                                   data-bs-toggle="tooltip" 
                                   title="Edit">
                                    <i class="mdi mdi-pencil-outline"></i>
                                </a>

                                <form action="{{ route('admin.produk.destroy', $produk->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-action-icon btn-outline-danger" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')"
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
                        <td colspan="8" class="text-center py-5">
                            <div class="py-4">
                                <i class="mdi mdi-cube-off-outline display-4 text-muted d-block mb-3"></i>
                                <h6 class="text-white mb-1">Belum Ada Data Produk</h6>
                                <p class="text-muted small mb-3">Klik tombol di bawah untuk menambahkan produk baru.</p>
                                <a href="{{ route('admin.produk.create') }}" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-plus"></i> Tambah Produk
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(method_exists($produks, 'links'))
        <div class="p-3 p-md-4 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
            <span class="text-muted small">
                Menampilkan data {{ $produks->firstItem() ?? 0 }} - {{ $produks->lastItem() ?? 0 }} dari {{ $produks->total() ?? $produks->count() }}
            </span>
            <div>
                {{ $produks->links() }}
            </div>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // Live Client-side Search Filter
    document.getElementById('tableSearch')?.addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let tableRows = document.querySelectorAll('#produkTable tbody tr');

        tableRows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });
</script>
@endpush