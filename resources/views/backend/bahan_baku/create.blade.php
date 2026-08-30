@extends('backend.layouts.master')

@section('title', 'Tambah Bahan Baku')

@push('styles')
<style>
    /* Card Container Dark */
    .custom-table-card {
        background: #2a2e39;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    /* Form Label Modern */
    .form-label-modern {
        font-size: 11px;
        font-weight: 700;
        color: #8c98a4;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    /* Form Inputs, Selects & Textarea Dark */
    .form-control-modern,
    .form-select-modern {
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 500;
        color: #ffffff;
        background-color: rgba(0, 0, 0, 0.2);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .form-control-modern:focus,
    .form-select-modern:focus {
        border-color: #38bdf8;
        background-color: rgba(0, 0, 0, 0.3);
        color: #ffffff;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
    }
    .form-control-modern::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }
    .form-select-modern option {
        background-color: #2a2e39;
        color: #ffffff;
    }

    /* Input Group Prefix Dark */
    .input-group-text-modern {
        background-color: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-right: none;
        color: #8c98a4;
        font-weight: 600;
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
        padding: 0 16px;
    }
    .input-group .form-control-modern {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    /* Validation Feedback Dark */
    .invalid-feedback-modern {
        color: #f87171;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }

    /* Custom Alert Dark */
    .alert-danger-custom {
        background-color: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        color: #f87171;
        border-radius: 10px;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Tambah Bahan Baku</h3>
        <p class="text-muted mb-0">Tambahkan bahan baku untuk kebutuhan produksi.</p>
    </div>
    <a href="{{ route('admin.bahan_baku.index') }}" class="btn btn-sm btn-outline-light px-3" style="border-radius: 8px;">
        <i class="mdi mdi-arrow-left me-1"></i> Kembali
    </a>
</div>

{{-- Main Form Card --}}
<div class="row">
    <div class="col-lg-12">
        <div class="custom-table-card">
            <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10">
                <h5 class="mb-0 text-white font-weight-bold">Informasi Bahan Baku</h5>
                <span class="text-muted small">Lengkapi rincian kategori, stok awal, serta harga bahan baku</span>
            </div>

            <div class="p-3 p-md-4">

                @if($errors->any())
                    <div class="alert alert-danger-custom p-3 mb-4">
                        <div class="d-flex align-items-center mb-2 font-weight-bold">
                            <i class="mdi mdi-alert-circle me-2"></i> Terjadi kesalahan input data:
                        </div>
                        <ul class="mb-0 ps-3 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.bahan_baku.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        {{-- KATEGORI --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">
                                Kategori Bahan <span class="text-danger">*</span>
                            </label>
                            <select 
                                name="kategori" 
                                class="form-select form-select-modern @error('kategori') is-invalid @enderror" 
                                required
                            >
                                <option value="">-- Pilih Kategori --</option>
                                <option value="semen" {{ old('kategori') == 'semen' ? 'selected' : '' }}>Semen</option>
                                <option value="pasir" {{ old('kategori') == 'pasir' ? 'selected' : '' }}>Pasir</option>
                                <option value="abu batu" {{ old('kategori') == 'abu batu' ? 'selected' : '' }}>Abu Batu</option>
                                <option value="lainnya" {{ old('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback-modern">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- NAMA --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">
                                Nama Bahan <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text"
                                name="nama"
                                class="form-control form-control-modern @error('nama') is-invalid @enderror"
                                value="{{ old('nama') }}"
                                placeholder="Contoh: Semen Tiga Roda"
                                required
                            >
                            @error('nama')
                                <div class="invalid-feedback-modern">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- JUMLAH STOK AWAL --}}
                        <div class="col-md-4 mb-4">
                            <label class="form-label-modern">
                                Stok Awal <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="number"
                                name="jumlah"
                                class="form-control form-control-modern @error('jumlah') is-invalid @enderror"
                                value="{{ old('jumlah', 0) }}"
                                min="0"
                                step="0.01"
                                required
                            >
                            @error('jumlah')
                                <div class="invalid-feedback-modern">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- SATUAN --}}
                        <div class="col-md-4 mb-4">
                            <label class="form-label-modern">
                                Satuan <span class="text-danger">*</span>
                            </label>
                            <select 
                                name="satuan" 
                                class="form-select form-select-modern @error('satuan') is-invalid @enderror" 
                                required
                            >
                                <option value="">-- Pilih Satuan --</option>
                                <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                <option value="sak" {{ old('satuan') == 'sak' ? 'selected' : '' }}>Sak</option>
                                <option value="m³" {{ old('satuan') == 'm³' ? 'selected' : '' }}>Kubik (m³)</option>
                            </select>
                            <small class="text-muted d-block mt-1" style="font-size: 11px;">
                                Catat satuan sesuai standar pencatatan stok.
                            </small>
                            @error('satuan')
                                <div class="invalid-feedback-modern">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- HARGA --}}
                        <div class="col-md-4 mb-4">
                            <label class="form-label-modern">
                                Harga Satuan <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text input-group-text-modern">Rp</span>
                                <input 
                                    type="number"
                                    name="harga"
                                    class="form-control form-control-modern @error('harga') is-invalid @enderror"
                                    value="{{ old('harga', 0) }}"
                                    min="0"
                                    step="1"
                                    required
                                >
                            </div>
                            @error('harga')
                                <div class="invalid-feedback-modern">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                    </div>

                    <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.08);">

                    {{-- ACTIONS --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.bahan_baku.index') }}" class="btn btn-outline-secondary px-4 me-2" style="border-radius: 10px;">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold" style="border-radius: 10px;">
                            <i class="mdi mdi-content-save me-1"></i> Simpan Bahan Baku
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection