@extends('backend.layouts.master')

@section('title', 'Tambah Produk')

@push('styles')
<style>
    /* Card Container Dark */
    .custom-table-card {
        background: #2a2e39;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    /* Form Styling Dark */
    .form-label-modern {
        font-size: 11px;
        font-weight: 700;
        color: #8c98a4;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }
    .form-control-modern {
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 500;
        color: #ffffff;
        background-color: rgba(0, 0, 0, 0.2);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .form-control-modern:focus {
        border-color: #38bdf8;
        background-color: rgba(0, 0, 0, 0.3);
        color: #ffffff;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
    }
    .form-control-modern::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }

    /* Input Group Modern Dark */
    .input-group-text-modern {
        background-color: rgba(0, 0, 0, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #8c98a4;
        font-weight: 600;
        font-size: 13px;
        padding: 0 16px;
    }

    /* File Input Styling */
    input[type="file"].form-control-modern::file-selector-button {
        background: rgba(56, 189, 248, 0.15);
        color: #38bdf8;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        margin-right: 12px;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    input[type="file"].form-control-modern::file-selector-button:hover {
        background: rgba(56, 189, 248, 0.25);
    }

    /* Custom Alerts Dark */
    .alert-danger-modern {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #f87171;
        border-radius: 10px;
        padding: 16px;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Tambah Produk</h3>
        <p class="text-muted mb-0">Tambahkan item produk paving baru ke dalam sistem.</p>
    </div>
    <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-light px-3" style="border-radius: 8px;">
        <i class="mdi mdi-arrow-left me-1"></i> Kembali
    </a>
</div>

{{-- Main Form Card --}}
<div class="row">
    <div class="col-lg-12">
        <div class="custom-table-card">
            <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10">
                <h5 class="mb-0 text-white font-weight-bold">Informasi Produk</h5>
                <span class="text-muted small">Isi formulir berikut dengan data spesifikasi produk secara lengkap</span>
            </div>

            <div class="p-3 p-md-4">

                @if($errors->any())
                    <div class="alert alert-danger-modern mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="mdi mdi-alert-circle-outline fs-5 me-2"></i>
                            <strong class="font-weight-bold">Terjadi Kesalahan:</strong>
                        </div>
                        <ul class="mb-0 ps-3 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        {{-- NAMA PRODUK --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Nama Produk <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                name="nama" 
                                class="form-control form-control-modern" 
                                placeholder="Contoh: Paving Bata 6cm"
                                value="{{ old('nama') }}" 
                                required
                            >
                        </div>

                        {{-- MOTIF --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Motif</label>
                            <input 
                                type="text" 
                                name="motif" 
                                class="form-control form-control-modern" 
                                placeholder="Contoh: Persegi / Hexagon"
                                value="{{ old('motif') }}"
                            >
                        </div>
                    </div>

                    <div class="row">
                        {{-- WARNA --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Warna</label>
                            <input 
                                type="text" 
                                name="warna" 
                                class="form-control form-control-modern" 
                                placeholder="Contoh: Abu-abu / Merah"
                                value="{{ old('warna') }}"
                            >
                        </div>

                        {{-- UKURAN --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Ukuran</label>
                            <input 
                                type="text" 
                                name="ukuran" 
                                class="form-control form-control-modern" 
                                placeholder="Contoh: 20 x 10 x 6 cm"
                                value="{{ old('ukuran') }}"
                            >
                        </div>
                    </div>

                    <div class="row">
                        {{-- HARGA --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Harga per m² <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text input-group-text-modern" style="border-radius: 10px 0 0 10px;">
                                    Rp
                                </span>
                                <input 
                                    type="number" 
                                    name="harga" 
                                    class="form-control form-control-modern" 
                                    style="border-radius: 0 10px 10px 0;"
                                    value="{{ old('harga', 0) }}" 
                                    min="0" 
                                    step="0.01" 
                                    required
                                >
                            </div>
                        </div>

                        {{-- STOK --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Stok Awal <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input 
                                    type="number" 
                                    name="stok" 
                                    class="form-control form-control-modern" 
                                    style="border-radius: 10px 0 0 10px;"
                                    value="{{ old('stok', 0) }}" 
                                    min="0" 
                                    step="0.01" 
                                    required
                                >
                                <span class="input-group-text input-group-text-modern" style="border-radius: 0 10px 10px 0;">
                                    m²
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- FOTO PRODUK --}}
                    <div class="mb-4">
                        <label class="form-label-modern">Foto Produk</label>
                        <input 
                            type="file" 
                            name="foto" 
                            class="form-control form-control-modern" 
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                        >
                        <span class="text-muted small d-block mt-1">
                            Format yang didukung: JPG, JPEG, PNG, WEBP. Ukuran maksimal 2 MB.
                        </span>
                    </div>

                    <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.08);">

                    {{-- BUTTONS --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary px-4 me-2" style="border-radius: 10px;">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold" style="border-radius: 10px;">
                            <i class="mdi mdi-content-save me-1"></i> Simpan Produk
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection