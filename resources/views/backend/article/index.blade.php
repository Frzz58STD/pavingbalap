@extends('backend.layouts.master')

@section('title', 'Kelola Artikel')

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

    /* Thumbnail Preview Style */
    .article-thumb {
        width: 52px;
        height: 52px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .article-thumb-placeholder {
        width: 52px;
        height: 52px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px dashed rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 20px;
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
    .status-published { background: rgba(25, 135, 84, 0.15); color: #198754; border: 1px solid rgba(25, 135, 84, 0.3); }
    .status-draft { background: rgba(255, 193, 7, 0.15); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.3); }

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
        <h3 class="font-weight-bold mb-1 text-white">Kelola Artikel</h3>
        <p class="text-muted mb-0">Kelola postingan blog, edukasi produk, dan konten publikasi.</p>
    </div>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary px-4 py-2 shadow-sm d-inline-flex align-items-center justify-content-center" style="border-radius: 8px;">
        <i class="mdi mdi-plus-circle me-2 fs-6"></i> Tambah Artikel
    </a>
</div>

{{-- Top Statistics Row --}}
<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                <i class="mdi mdi-newspaper"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Total Artikel</span>
                <h4 class="mb-0 text-white font-weight-bold">{{ $articles->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                <i class="mdi mdi-check-decagram-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Terbit (Published)</span>
                <h4 class="mb-0 text-white font-weight-bold">
                    {{ $articles->where('status', 'published')->count() }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                <i class="mdi mdi-file-document-edit-outline"></i>
            </div>
            <div>
                <span class="text-muted small d-block mb-1">Draf (Draft)</span>
                <h4 class="mb-0 text-white font-weight-bold">
                    {{ $articles->where('status', 'draft')->count() }}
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
                <ul class="nav nav-pills nav-pills-custom gap-1" id="articleStatusTab">
                    <li class="nav-item">
                        <button class="nav-link active" onclick="filterStatus('all')">Semua</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="filterStatus('published')">Terbit</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="filterStatus('draft')">Draf</button>
                    </li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="position-relative search-box">
                    <i class="mdi mdi-magnify search-icon"></i>
                    <input type="text" id="articleSearch" class="form-control" placeholder="Cari judul artikel atau kueri...">
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle" id="articleTable">
            <thead>
                <tr>
                    <th width="80px" class="text-center">Gambar</th>
                    <th>Judul & Kutipan</th>
                    <th width="120px">Status</th>
                    <th width="130px">Tanggal</th>
                    <th width="100px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $item)
                    <tr data-status="{{ strtolower($item->status) }}">
                        {{-- GAMBAR THUMBNAIL --}}
                        <td class="text-center">
                            @if($item->thumbnail)
                                <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" class="article-thumb shadow-sm">
                            @else
                                <div class="article-thumb-placeholder mx-auto" data-bs-toggle="tooltip" title="Tidak ada gambar">
                                    <i class="mdi mdi-image-off-outline"></i>
                                </div>
                            @endif
                        </td>

                        {{-- JUDUL & EXCERPT --}}
                        <td>
                            <h6 class="mb-1 text-white font-weight-semibold fs-7">{{ $item->title }}</h6>
                            <p class="text-muted mb-0 small" style="font-size: 12px; line-height: 1.4;">
                                {{ Str::limit($item->excerpt, 75, '...') }}
                            </p>
                        </td>

                        {{-- STATUS --}}
                        <td>
                            <span class="badge-soft status-{{ strtolower($item->status) }}">
                                <i class="mdi mdi-circle-medium"></i> {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        {{-- TANGGAL --}}
                        <td>
                            <div class="text-light small">
                                <div>{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</div>
                                <small class="text-muted" style="font-size: 10px;">
                                    {{ $item->created_at ? $item->created_at->format('H:i') . ' WIB' : '' }}
                                </small>
                            </div>
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.articles.edit', $item->id) }}" 
                                   class="btn btn-action-icon btn-outline-warning" 
                                   data-bs-toggle="tooltip" 
                                   title="Edit Artikel">
                                    <i class="mdi mdi-pencil-outline"></i>
                                </a>

                                <form action="{{ route('admin.articles.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-action-icon btn-outline-danger" 
                                            onclick="return confirm('Yakin ingin menghapus artikel ini?')"
                                            data-bs-toggle="tooltip" 
                                            title="Hapus Artikel">
                                        <i class="mdi mdi-trash-can-outline"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="py-4">
                                <i class="mdi mdi-file-remove-outline display-4 text-muted d-block mb-3"></i>
                                <h6 class="text-white mb-1">Belum Ada Artikel</h6>
                                <p class="text-muted small mb-3">Artikel yang dibuat akan ditampilkan di sini.</p>
                                <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-plus"></i> Tambah Artikel Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(method_exists($articles, 'links'))
        <div class="p-3 p-md-4 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
            <span class="text-muted small">
                Menampilkan {{ $articles->firstItem() ?? 0 }} - {{ $articles->lastItem() ?? 0 }} dari {{ $articles->total() ?? $articles->count() }} artikel
            </span>
            <div>
                {{ $articles->links() }}
            </div>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // Live Search Filter Table
    document.getElementById('articleSearch')?.addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let tableRows = document.querySelectorAll('#articleTable tbody tr');

        tableRows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });

    // Quick Status Filter Tabs
    function filterStatus(status) {
        // Active Tab Toggle
        const tabs = document.querySelectorAll('#articleStatusTab .nav-link');
        tabs.forEach(tab => tab.classList.remove('active'));
        event.target.classList.add('active');

        // Table Row Filter
        const rows = document.querySelectorAll('#articleTable tbody tr');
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