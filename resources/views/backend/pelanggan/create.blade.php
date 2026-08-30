@extends('backend.layouts.master')

@section('title', 'Tambah Pelanggan')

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

    /* Form Inputs & Textarea Dark */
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

    /* Validation Feedback Dark */
    .invalid-feedback-modern {
        color: #f87171;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Tambah Pelanggan</h3>
        <p class="text-muted mb-0">Tambahkan pelanggan baru ke dalam sistem.</p>
    </div>
    <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-sm btn-outline-light px-3" style="border-radius: 8px;">
        <i class="mdi mdi-arrow-left me-1"></i> Kembali
    </a>
</div>

{{-- Main Form Card --}}
<div class="row">
    <div class="col-lg-12">
        <div class="custom-table-card">
            <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10">
                <h5 class="mb-0 text-white font-weight-bold">Informasi Pelanggan</h5>
                <span class="text-muted small">Isi data kontak dan alamat lengkap pelanggan baru</span>
            </div>

            <div class="p-3 p-md-4">
                <form action="{{ route('admin.pelanggan.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        {{-- NAMA --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">
                                Nama Pelanggan <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text"
                                name="nama"
                                class="form-control form-control-modern @error('nama') is-invalid @enderror"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama pelanggan"
                                required
                            >
                            @error('nama')
                                <div class="invalid-feedback-modern">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- NO HP --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">
                                Nomor HP <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text"
                                name="no_hp"
                                class="form-control form-control-modern @error('no_hp') is-invalid @enderror"
                                value="{{ old('no_hp') }}"
                                placeholder="Contoh: 08123456789"
                                required
                            >
                            @error('no_hp')
                                <div class="invalid-feedback-modern">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Email</label>
                            <input 
                                type="email"
                                name="email"
                                class="form-control form-control-modern @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="contoh@email.com"
                            >
                            @error('email')
                                <div class="invalid-feedback-modern">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- ALAMAT --}}
                        <div class="col-md-12 mb-4">
                            <label class="form-label-modern">
                                Alamat <span class="text-danger">*</span>
                            </label>
                            <textarea 
                                name="alamat"
                                rows="4"
                                class="form-control form-control-modern @error('alamat') is-invalid @enderror"
                                placeholder="Masukkan alamat lengkap pelanggan"
                                required
                            >{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback-modern">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                    </div>

                    <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.08);">

                    {{-- ACTIONS --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-secondary px-4 me-2" style="border-radius: 10px;">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold" style="border-radius: 10px;">
                            <i class="mdi mdi-content-save me-1"></i> Simpan Pelanggan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection