@extends('backend.layouts.master')

@section('title', 'Edit Produk')

@section('content')

<div class="page-header">

    <h3 class="page-title">
        Edit Produk
    </h3>

</div>


<div class="card">

    <div class="card-body">

        <h4 class="card-title">
            Edit Informasi Produk
        </h4>


        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            action="{{ route('admin.produk.update', $produk->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            @method('PUT')


            {{-- NAMA --}}

            <div class="mb-3">

                <label class="form-label">
                    Nama Produk
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="{{ old('nama', $produk->nama) }}"
                    required
                >

            </div>


            {{-- MOTIF --}}

            <div class="mb-3">

                <label class="form-label">
                    Motif
                </label>

                <input
                    type="text"
                    name="motif"
                    class="form-control"
                    value="{{ old('motif', $produk->motif) }}"
                >

            </div>


            {{-- WARNA --}}

            <div class="mb-3">

                <label class="form-label">
                    Warna
                </label>

                <input
                    type="text"
                    name="warna"
                    class="form-control"
                    value="{{ old('warna', $produk->warna) }}"
                >

            </div>


            {{-- UKURAN --}}

            <div class="mb-3">

                <label class="form-label">
                    Ukuran
                </label>

                <input
                    type="text"
                    name="ukuran"
                    class="form-control"
                    value="{{ old('ukuran', $produk->ukuran) }}"
                >

            </div>


            {{-- HARGA --}}

            <div class="mb-3">

                <label class="form-label">
                    Harga per m²
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        Rp
                    </span>

                    <input
                        type="number"
                        name="harga"
                        class="form-control"
                        value="{{ old('harga', $produk->harga) }}"
                        min="0"
                        step="0.01"
                        required
                    >

                </div>

            </div>


            {{-- STOK --}}

            <div class="mb-3">

                <label class="form-label">
                    Stok
                </label>

                <div class="input-group">

                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        value="{{ old('stok', $produk->stok) }}"
                        min="0"
                        step="0.01"
                        required
                    >

                    <span class="input-group-text">
                        m²
                    </span>

                </div>

            </div>


            {{-- FOTO PRODUK --}}

            <div class="mb-4">

                <label class="form-label">
                    Foto Produk
                </label>


                {{-- FOTO LAMA --}}

                @if($produk->foto)

                    <div class="mb-3">

                        <p class="text-muted mb-2">
                            Foto saat ini:
                        </p>

                        <img
                            src="{{ asset('storage/' . $produk->foto) }}"
                            alt="{{ $produk->nama }}"
                            class="img-thumbnail"
                            style="
                                width: 200px;
                                height: 150px;
                                object-fit: cover;
                            "
                        >

                    </div>

                @else

                    <div class="alert alert-secondary">
                        Produk belum memiliki foto.
                    </div>

                @endif


                {{-- INPUT FOTO BARU --}}

                <input
                    type="file"
                    name="foto"
                    class="form-control"
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                >

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto.
                    Maksimal 2 MB. Format: JPG, JPEG, PNG, WEBP.
                </small>

            </div>


            {{-- BUTTON --}}

            <a
                href="{{ route('admin.produk.index') }}"
                class="btn btn-secondary"
            >
                Batal
            </a>


            <button
                type="submit"
                class="btn btn-primary"
            >
                Simpan Perubahan
            </button>

        </form>

    </div>

</div>

@endsection