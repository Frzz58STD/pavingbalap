@extends('backend.layouts.master')

@section('title', 'Detail Produk')

@section('content')

<div class="page-header">

    <h3 class="page-title">
        Detail Produk
    </h3>

</div>


<div class="card">

    <div class="card-body">

        <h4 class="card-title mb-4">
            Informasi Produk
        </h4>


        {{-- FOTO PRODUK --}}

        <div class="text-center mb-4">

            @if($produk->foto)

                <img
                    src="{{ asset('storage/' . $produk->foto) }}"
                    alt="{{ $produk->nama }}"
                    class="img-fluid rounded"
                    style="
                        max-width: 400px;
                        max-height: 300px;
                        object-fit: cover;
                    "
                >

            @else

                <div
                    class="d-flex align-items-center justify-content-center bg-light rounded"
                    style="
                        width: 400px;
                        height: 250px;
                        margin: auto;
                    "
                >

                    <div class="text-muted">

                        <i
                            class="mdi mdi-image-off"
                            style="font-size: 60px;"
                        ></i>

                        <p class="mb-0">
                            Belum ada foto produk
                        </p>

                    </div>

                </div>

            @endif

        </div>


        {{-- INFORMASI PRODUK --}}

        <table class="table">

            <tr>

                <th width="200">
                    Nama
                </th>

                <td>
                    {{ $produk->nama }}
                </td>

            </tr>


            <tr>

                <th>
                    Motif
                </th>

                <td>
                    {{ $produk->motif ?? '-' }}
                </td>

            </tr>


            <tr>

                <th>
                    Warna
                </th>

                <td>
                    {{ $produk->warna ?? '-' }}
                </td>

            </tr>


            <tr>

                <th>
                    Ukuran
                </th>

                <td>
                    {{ $produk->ukuran ?? '-' }}
                </td>

            </tr>


            <tr>

                <th>
                    Harga
                </th>

                <td>

                    Rp
                    {{ number_format(
                        $produk->harga,
                        0,
                        ',',
                        '.'
                    ) }}

                    / m²

                </td>

            </tr>


            <tr>

                <th>
                    Stok
                </th>

                <td>

                    <strong>

                        {{ number_format(
                            $produk->stok,
                            2,
                            ',',
                            '.'
                        ) }}

                        m²

                    </strong>

                </td>

            </tr>

        </table>


        {{-- BUTTON --}}

        <div class="mt-4">

            <a
                href="{{ route('admin.produk.index') }}"
                class="btn btn-secondary"
            >

                <i class="mdi mdi-arrow-left"></i>

                Kembali

            </a>


            <a
                href="{{ route(
                    'admin.produk.edit',
                    $produk->id
                ) }}"
                class="btn btn-warning"
            >

                <i class="mdi mdi-pencil"></i>

                Edit

            </a>

        </div>

    </div>

</div>

@endsection

