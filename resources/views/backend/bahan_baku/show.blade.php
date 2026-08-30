@extends('backend.layouts.master')

@section('title', 'Detail Bahan Baku')

@section('content')

<div class="page-header">

```
<h3 class="page-title">
    Detail Bahan Baku
</h3>
```

</div>

<div class="card">

```
<div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="card-title mb-1">
                {{ $bahanBaku->nama }}
            </h4>

            <p class="text-muted mb-0">
                Detail informasi bahan baku.
            </p>

        </div>

        <div>

            <a
                href="{{ route(
                    'admin.bahan_baku.edit',
                    $bahanBaku->id
                ) }}"
                class="btn btn-warning"
            >

                <i class="mdi mdi-pencil"></i>

                Edit

            </a>

        </div>

    </div>


    <div class="row">

        {{-- KATEGORI --}}

        <div class="col-md-6 mb-4">

            <label class="text-muted">
                Kategori
            </label>

            <h5>
                {{ ucfirst($bahanBaku->kategori) }}
            </h5>

        </div>


        {{-- NAMA --}}

        <div class="col-md-6 mb-4">

            <label class="text-muted">
                Nama Bahan
            </label>

            <h5>
                {{ $bahanBaku->nama }}
            </h5>

        </div>


        {{-- STOK --}}

        <div class="col-md-6 mb-4">

            <label class="text-muted">
                Stok Tersedia
            </label>

            <h5>

                {{ number_format(
                    (float) $bahanBaku->jumlah,
                    2,
                    ',',
                    '.'
                ) }}

                {{ $bahanBaku->satuan }}

            </h5>

        </div>


        {{-- HARGA --}}

        <div class="col-md-6 mb-4">

            <label class="text-muted">
                Harga
            </label>

            <h5>

                Rp
                {{ number_format(
                    (float) $bahanBaku->harga,
                    0,
                    ',',
                    '.'
                ) }}

            </h5>

        </div>


        {{-- CREATED --}}

        <div class="col-md-6 mb-4">

            <label class="text-muted">
                Dibuat
            </label>

            <h5>

                {{ $bahanBaku->created_at
                    ? $bahanBaku->created_at->format('d/m/Y H:i')
                    : '-'
                }}

            </h5>

        </div>


        {{-- UPDATED --}}

        <div class="col-md-6 mb-4">

            <label class="text-muted">
                Terakhir Diperbarui
            </label>

            <h5>

                {{ $bahanBaku->updated_at
                    ? $bahanBaku->updated_at->format('d/m/Y H:i')
                    : '-'
                }}

            </h5>

        </div>

    </div>


    <div class="mt-3">

        <a
            href="{{ route('admin.bahan_baku.index') }}"
            class="btn btn-secondary"
        >

            <i class="mdi mdi-arrow-left"></i>

            Kembali

        </a>

    </div>

</div>
```

</div>

@endsection
