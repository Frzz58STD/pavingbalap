@extends('backend.layouts.master')

@section('title', 'Kelola Admin & Permission')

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

    /* User Avatar */
    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        background: rgba(14, 165, 233, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #38bdf8;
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

    /* Search Input */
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
    .badge-soft-success { 
        background: rgba(34, 197, 94, 0.15); 
        color: #4ade80; 
    }
    .badge-soft-warning { 
        background: rgba(234, 179, 8, 0.15); 
        color: #facc15; 
    }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Kelola Admin</h3>
        <p class="text-muted mb-0">Atur hak akses (permission) dan kelola seluruh pengguna bertipe admin.</p>
    </div>
</div>

{{-- Top Statistics Row --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                <i class="mdi mdi-account-group-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Total Admin</span>
                <h4 class="mb-0 text-white font-weight-bold">{{ number_format($admins->count(), 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                <i class="mdi mdi-shield-check-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Admin Ber-Permission</span>
                <h4 class="mb-0 text-white font-weight-bold">
                    {{ $admins->filter(fn($a) => $a->permissions->count() > 0)->count() }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                <i class="mdi mdi-shield-alert-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Tanpa Permission</span>
                <h4 class="mb-0 text-white font-weight-bold">
                    {{ $admins->filter(fn($a) => $a->permissions->count() == 0)->count() }}
                </h4>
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
                <h5 class="mb-0 text-white font-weight-bold">Daftar Admin</h5>
                <span class="text-muted small">Menampilkan administrator terdaftar beserta hak akses masing-masing</span>
            </div>
            <div class="col-md-6">
                <div class="position-relative search-box">
                    <i class="mdi mdi-magnify search-icon"></i>
                    <input type="text" id="tableSearch" class="form-control" placeholder="Cari nama admin, email, atau permission...">
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle" id="adminTable">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="25%">Administrator</th>
                    <th width="25%">Email</th>
                    <th width="35%">Permission / Hak Akses</th>
                    <th width="10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $admin)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3">
                                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 text-white font-weight-semibold">{{ $admin->name }}</h6>
                                    <small class="text-muted">ID: #ADM-{{ str_pad($admin->id, 3, '0', STR_PAD_LEFT) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-light">{{ $admin->email }}</span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @forelse($admin->permissions as $permission)
                                    <span class="badge badge-soft-primary px-2 py-1 font-weight-normal mb-1">
                                        <i class="mdi mdi-shield-check-outline me-1"></i>{{ $permission->name }}
                                    </span>
                                @empty
                                    <span class="text-muted italic small">
                                        <i class="mdi mdi-minus-circle-outline me-1"></i>Tidak ada permission
                                    </span>
                                @endforelse
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.admins.edit', $admin) }}" 
                                   class="btn btn-action-icon btn-outline-warning" 
                                   data-bs-toggle="tooltip" 
                                   title="Edit Permission">
                                    <i class="mdi mdi-shield-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="py-4">
                                <i class="mdi mdi-account-off-outline display-4 text-muted d-block mb-3"></i>
                                <h6 class="text-white mb-1">Belum Ada Data Admin</h6>
                                <p class="text-muted small mb-0">Data akun administrator akan ditampilkan di sini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(method_exists($admins, 'links'))
        <div class="p-3 p-md-4 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
            <span class="text-muted small">
                Menampilkan data {{ $admins->firstItem() ?? 0 }} - {{ $admins->lastItem() ?? 0 }} dari {{ $admins->total() ?? $admins->count() }}
            </span>
            <div>
                {{ $admins->links() }}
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
        let tableRows = document.querySelectorAll('#adminTable tbody tr');

        tableRows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });
</script>
@endpush