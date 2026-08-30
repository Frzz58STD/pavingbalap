@extends('backend.layouts.master')

@section('title', 'Edit Pelanggan')

@section('content')

<style>

    .pelanggan-form-header {
        margin-bottom: 25px;
    }

    .pelanggan-form-title {
        margin: 0;

        font-size: 24px;
        font-weight: 600;
    }

    .pelanggan-form-subtitle {
        margin: 5px 0 0;

        color: #999;
        font-size: 13px;
    }

    .pelanggan-form-card {
        border: 0;
        border-radius: 12px;
    }

    .pelanggan-form-label {
        margin-bottom: 7px;

        font-size: 13px;
        font-weight: 600;
    }

    .pelanggan-form-input {
        min-height: 42px;

        border-radius: 7px;
    }

    .pelanggan-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;

        margin-top: 25px;
    }

</style>


<div class="pelanggan-form-page">


    {{-- HEADER --}}

    <div class="pelanggan-form-header">

        <h3 class="pelanggan-form-title">
            Edit Pelanggan
        </h3>

        <p class="pelanggan-form-subtitle">
            Perbarui informasi pelanggan.
        </p>

    </div>


    {{-- CARD --}}

    <div class="card pelanggan-form-card">

        <div class="card-body">

            <form action="{{ route('admin.pelanggan.update', $pelanggan->id) }}"
                  method="POST">

                @csrf

                @method('PUT')


                <div class="row">


                    {{-- NAMA --}}

                    <div class="col-md-6 mb-3">

                        <label class="pelanggan-form-label">
                            Nama Pelanggan
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control pelanggan-form-input @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $pelanggan->nama) }}"
                               required>

                        @error('nama')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- NO HP --}}

                    <div class="col-md-6 mb-3">

                        <label class="pelanggan-form-label">
                            Nomor HP
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="no_hp"
                               class="form-control pelanggan-form-input @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp', $pelanggan->no_hp) }}"
                               required>

                        @error('no_hp')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- EMAIL --}}

                    <div class="col-md-6 mb-3">

                        <label class="pelanggan-form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control pelanggan-form-input @error('email') is-invalid @enderror"
                               value="{{ old('email', $pelanggan->email) }}">

                        @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ALAMAT --}}

                    <div class="col-md-12 mb-3">

                        <label class="pelanggan-form-label">
                            Alamat
                            <span class="text-danger">*</span>
                        </label>

                        <textarea name="alamat"
                                  rows="4"
                                  class="form-control @error('alamat') is-invalid @enderror"
                                  required>{{ old('alamat', $pelanggan->alamat) }}</textarea>

                        @error('alamat')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>


                {{-- ACTION --}}

                <div class="pelanggan-form-actions">

                    <a href="{{ route('admin.pelanggan.index') }}"
                       class="btn btn-light">

                        Batal

                    </a>


                    <button type="submit"
                            class="btn btn-primary">

                        <i class="mdi mdi-content-save"></i>

                        Simpan Perubahan

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>

@endsection