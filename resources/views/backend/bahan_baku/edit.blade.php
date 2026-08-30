```blade
@extends('backend.layouts.master')

@section('title', 'Edit Bahan Baku')

@section('content')

<div class="page-header">

    <h3 class="page-title">
        Edit Bahan Baku
    </h3>

</div>


<div class="card">

    <div class="card-body">

        <h4 class="card-title">
            Informasi Bahan Baku
        </h4>

        <p class="card-description">
            Perbarui data bahan baku.
        </p>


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
            action="{{ route(
                'admin.bahan_baku.update',
                $bahanBaku->id
            ) }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            {{-- KATEGORI --}}

            <div class="mb-3">

                <label class="form-label">
                    Kategori Bahan
                </label>

                <select
                    name="kategori"
                    class="form-select"
                    required
                >

                    <option value="">
                        -- Pilih Kategori --
                    </option>

                    <option
                        value="semen"
                        {{ old(
                            'kategori',
                            $bahanBaku->kategori
                        ) == 'semen' ? 'selected' : '' }}
                    >
                        Semen
                    </option>

                    <option
                        value="pasir"
                        {{ old(
                            'kategori',
                            $bahanBaku->kategori
                        ) == 'pasir' ? 'selected' : '' }}
                    >
                        Pasir
                    </option>

                    <option
                        value="abu batu"
                        {{ old(
                            'kategori',
                            $bahanBaku->kategori
                        ) == 'abu batu' ? 'selected' : '' }}
                    >
                        Abu Batu
                    </option>

                    <option
                        value="lainnya"
                        {{ old(
                            'kategori',
                            $bahanBaku->kategori
                        ) == 'lainnya' ? 'selected' : '' }}
                    >
                        Lainnya
                    </option>

                </select>

            </div>


            {{-- NAMA --}}

            <div class="mb-3">

                <label class="form-label">
                    Nama Bahan
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="{{ old(
                        'nama',
                        $bahanBaku->nama
                    ) }}"
                    required
                >

            </div>


            {{-- JUMLAH --}}

            <div class="mb-3">

                <label class="form-label">
                    Stok
                </label>

                <input
                    type="number"
                    name="jumlah"
                    class="form-control"
                    value="{{ old(
                        'jumlah',
                        $bahanBaku->jumlah
                    ) }}"
                    min="0"
                    step="0.01"
                    required
                >

            </div>


            {{-- SATUAN --}}

            <div class="mb-3">

                <label class="form-label">
                    Satuan
                </label>

                <select
                    name="satuan"
                    class="form-select"
                    required
                >

                    <option value="">
                        -- Pilih Satuan --
                    </option>

                    <option
                        value="kg"
                        {{ old(
                            'satuan',
                            $bahanBaku->satuan
                        ) == 'kg' ? 'selected' : '' }}
                    >
                        Kilogram (kg)
                    </option>

                    <option
                        value="sak"
                        {{ old(
                            'satuan',
                            $bahanBaku->satuan
                        ) == 'sak' ? 'selected' : '' }}
                    >
                        Sak
                    </option>

                    <option
                        value="m³"
                        {{ old(
                            'satuan',
                            $bahanBaku->satuan
                        ) == 'm³' ? 'selected' : '' }}
                    >
                        Kubik (m³)
                    </option>

                </select>

            </div>


            {{-- HARGA --}}

            <div class="mb-4">

                <label class="form-label">
                    Harga
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        Rp
                    </span>

                    <input
                        type="number"
                        name="harga"
                        class="form-control"
                        value="{{ old(
                            'harga',
                            $bahanBaku->harga
                        ) }}"
                        min="0"
                        step="1"
                        required
                    >

                </div>

            </div>


            <div class="d-flex gap-2">

                <a
                    href="{{ route(
                        'admin.bahan_baku.index'
                    ) }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >

                    <i class="mdi mdi-content-save"></i>

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection
```
