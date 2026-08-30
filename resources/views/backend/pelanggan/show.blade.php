@extends('backend.layouts.master')

@section('title', 'Detail Pelanggan')

@section('content')

<div class="page-header">

    <h3 class="page-title">
        Detail Pelanggan
    </h3>

</div>


<div class="row">

    <div class="col-lg-6 mb-4">

        <div class="card">

            <div class="card-body">

                <h4 class="card-title">

                    <i class="mdi mdi-account"></i>

                    Informasi Pelanggan

                </h4>

                <p class="card-description">
                    Detail data pelanggan.
                </p>


                <div class="mb-4">

                    <label class="text-muted">
                        Nama
                    </label>

                    <h4>
                        {{ $pelanggan->nama }}
                    </h4>

                </div>


                <div class="mb-3">

                    <label class="text-muted">
                        NIK / ID Pelanggan
                    </label>

                    <p class="mb-0">

                        {{ $pelanggan->id ?? '-' }}

                    </p>

                </div>


                <div class="mb-3">

                    <label class="text-muted">
                        No. HP
                    </label>

                    <p class="mb-0">

                        {{ $pelanggan->no_hp ?? '-' }}

                    </p>

                </div>


                <div class="mb-3">

                    <label class="text-muted">
                        Email
                    </label>

                    <p class="mb-0">

                        {{ $pelanggan->email ?? '-' }}

                    </p>

                </div>


                <div class="mb-3">

                    <label class="text-muted">
                        Alamat
                    </label>

                    <p class="mb-0">

                        {{ $pelanggan->alamat ?? '-' }}

                    </p>

                </div>


                @if(isset($pelanggan->created_at))

                    <div class="mb-3">

                        <label class="text-muted">
                            Terdaftar
                        </label>

                        <p class="mb-0">

                            {{ $pelanggan->created_at->format('d/m/Y H:i') }}

                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- PESANAN PELANGGAN --}}
    <div class="col-lg-6 mb-4">

        <div class="card">

            <div class="card-body">

                <h4 class="card-title">

                    <i class="mdi mdi-cart-outline"></i>

                    Riwayat Pesanan

                </h4>

                <p class="card-description">
                    Pesanan yang pernah dibuat pelanggan.
                </p>


                @if(isset($pelanggan->pesanans) && $pelanggan->pesanans->count())

                    <div class="table-responsive">

                        <table class="table table-hover">

                            <thead>

                                <tr>

                                    <th>
                                        Produk
                                    </th>

                                    <th>
                                        Jumlah
                                    </th>

                                    <th>
                                        Total
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach($pelanggan->pesanans as $pesanan)

                                    <tr>

                                        <td>
                                            {{ $pesanan->produk->nama ?? '-' }}
                                        </td>

                                        <td>

                                            {{ number_format(
                                                $pesanan->jumlah ?? 0,
                                                2,
                                                ',',
                                                '.'
                                            ) }}

                                            m²

                                        </td>

                                        <td>

                                            Rp
                                            {{ number_format(
                                                $pesanan->total ?? 0,
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </td>

                                        <td>

                                            {{ ucfirst(
                                                $pesanan->status ?? '-'
                                            ) }}

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="text-center text-muted py-4">

                        <i
                            class="mdi mdi-cart-off"
                            style="font-size:40px;"
                        ></i>

                        <p class="mt-2 mb-0">
                            Belum ada pesanan.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>


    <div class="col-12">

        <a
            href="{{ route('admin.pelanggan.index') }}"
            class="btn btn-secondary"
        >

            <i class="mdi mdi-arrow-left"></i>

            Kembali

        </a>


        <a
            href="{{ route('admin.pelanggan.edit', $pelanggan->id) }}"
            class="btn btn-warning"
        >

            <i class="mdi mdi-pencil"></i>

            Edit

        </a>

    </div>

</div>

@endsection