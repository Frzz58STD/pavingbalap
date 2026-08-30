@extends('backend.layouts.master')

@section('title', 'Manajemen Bahan Baku')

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
    .badge-info-soft { background: rgba(13, 202, 240, 0.15); color: #0dcaf0; border: 1px solid rgba(13, 202, 240, 0.3); }
    .badge-success-soft { background: rgba(25, 135, 84, 0.15); color: #198754; border: 1px solid rgba(25, 135, 84, 0.3); }
    .badge-warning-soft { background: rgba(255, 193, 7, 0.15); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.3); }
    .badge-danger-soft { background: rgba(220, 53, 69, 0.15); color: #dc3545; border: 1px solid rgba(220, 53, 69, 0.3); }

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
        transform: translateY(-2px);
    }

    /* Search Box */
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
</style>
@endpush

{{-- Header Page --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Bahan Baku</h3>
        <p class="text-muted mb-0">Kelola ketersediaan bahan baku, pemantauan stok, dan estimasi biaya produksi.</p>
    </div>
    <a href="{{ route('admin.bahan_baku.create') }}" class="btn btn-primary px-4 py-2 shadow-sm d-inline-flex align-items-center justify-content-center" style="border-radius: 8px;">
        <i class="mdi mdi-plus-circle me-2 fs-6"></i> Tambah Bahan Baku
    </a>
</div>

{{-- Top Statistics Row --}}
<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                <i class="mdi mdi-cube-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Total Jenis Bahan</span>
                <h4 class="mb-0 text-white font-weight-bold">{{ $bahanBakus->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                <i class="mdi mdi-cash-multiple"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Total Nilai Estimasi Stok</span>
                <h4 class="mb-0 text-white font-weight-bold">
                    Rp {{ number_format($bahanBakus->sum(function($item) { return (float)$item->jumlah * (float)$item->harga; }), 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                <i class="mdi mdi-alert-circle-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Stok Menipis / Habis</span>
                <h4 class="mb-0 text-white font-weight-bold">
                    {{ $bahanBakus->where('jumlah', '<=', 10)->count() }}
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
        <div class="row align-items-center justify-content-between g-3">
            <div class="col-md-6 col-lg-5">
                <div class="position-relative search-box">
                    <i class="mdi mdi-magnify search-icon"></i>
                    <input type="text" id="bahanBakuSearch" class="form-control" placeholder="Cari nama bahan baku atau kategori...">
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle" id="bahanBakuTable">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="18%">Kategori</th>
                    <th width="25%">Nama Bahan</th>
                    <th width="15%">Jumlah Stok</th>
                    <th width="12%">Satuan</th>
                    <th width="15%">Harga / Satuan</th>
                    <th width="10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bahanBakus as $bahanBaku)
                    <tr>
                        {{-- NOMOR --}}
                        <td class="text-muted fs-7">{{ $loop->iteration }}</td>

                        {{-- KATEGORI --}}
                        <td>
                            <span class="badge-soft badge-info-soft">
                                <i class="mdi mdi-tag-outline"></i> {{ ucfirst($bahanBaku->kategori) }}
                            </span>
                        </td>

                        {{-- NAMA BAHAN --}}
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-dark text-light rounded-circle p-2 me-2.5 border border-secondary border-opacity-25">
                                    <i class="mdi mdi-package-variant-closed text-info fs-6"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-white font-weight-semibold fs-7">{{ $bahanBaku->nama }}</h6>
                                </div>
                            </div>
                        </td>

                        {{-- STOK + STATUS INDICATOR --}}
                        <td>
                            @php
                                $stok = (float) $bahanBaku->jumlah;
                            @endphp
                            <div class="d-flex align-items-center gap-2">
                                <span class="font-weight-bold text-white fs-6">
                                    {{ number_format($stok, 2, ',', '.') }}
                                </span>
                                @if($stok <= 0)
                                    <span class="badge-soft badge-danger-soft" style="font-size: 9px; padding: 2px 8px;">Habis</span>
                                @elseif($stok <= 10)
                                    <span class="badge-soft badge-warning-soft" style="font-size: 9px; padding: 2px 8px;">Restock</span>
                                @else
                                    <span class="badge-soft badge-success-soft" style="font-size: 9px; padding: 2px 8px;">Aman</span>
                                @endif
                            </div>
                        </td>

                        {{-- SATUAN --}}
                        <td>
                            <span class="badge bg-dark text-light border border-secondary border-opacity-25 px-2.5 py-1.5 font-weight-medium">
                                {{ $bahanBaku->satuan }}
                            </span>
                        </td>

                        {{-- HARGA --}}
                        <td>
                            <span class="text-success font-weight-semibold">
                                Rp {{ number_format((float) $bahanBaku->harga, 0, ',', '.') }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.bahan_baku.show', $bahanBaku->id) }}" 
                                   class="btn btn-action-icon btn-outline-info" 
                                   data-bs-toggle="tooltip" 
                                   title="Lihat Detail">
                                    <i class="mdi mdi-eye-outline"></i>
                                </a>

                                <a href="{{ route('admin.bahan_baku.edit', $bahanBaku->id) }}" 
                                   class="btn btn-action-icon btn-outline-warning" 
                                   data-bs-toggle="tooltip" 
                                   title="Edit Bahan">
                                    <i class="mdi mdi-pencil-outline"></i>
                                </a>

                                <form action="{{ route('admin.bahan_baku.destroy', $bahanBaku->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-action-icon btn-outline-danger" 
                                            onclick="return confirm('Yakin ingin menghapus bahan baku ini?')"
                                            data-bs-toggle="tooltip" 
                                            title="Hapus Bahan">
                                        <i class="mdi mdi-trash-can-outline"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="py-4">
                                <i class="mdi mdi-package-variant-closed-remove display-4 text-muted d-block mb-3"></i>
                                <h6 class="text-white mb-1">Belum Ada Bahan Baku Terdaftar</h6>
                                <p class="text-muted small mb-3">Tambahkan bahan baku baru untuk memulai pencatatan stok produksi.</p>
                                <a href="{{ route('admin.bahan_baku.create') }}" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-plus"></i> Tambah Bahan Baku Baru
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(method_exists($bahanBakus, 'links'))
        <div class="p-3 p-md-4 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
            <span class="text-muted small">
                Menampilkan {{ $bahanBakus->firstItem() ?? 0 }} - {{ $bahanBakus->lastItem() ?? 0 }} dari {{ $bahanBakus->total() ?? $bahanBakus->count() }} bahan baku
            </span>
            <div>
                {{ $bahanBakus->links() }}
            </div>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // Live Search Filter Table
    document.getElementById('bahanBakuSearch')?.addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let tableRows = document.querySelectorAll('#bahanBakuTable tbody tr');

        tableRows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });

    // Initialize Tooltips
    document.addEventListener("DOMContentLoaded", function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush