@extends('backend.layouts.master')

@section('title', 'Edit Pesanan')

@section('content')

<div class="page-header">

```
<h3 class="page-title">
    Edit Pesanan
</h3>
```

</div>

<div class="card">

```
<div class="card-body">

    <h4 class="card-title">
        Edit Informasi Pesanan
    </h4>

    <p class="card-description">
        Perbarui informasi pesanan pelanggan.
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
        action="{{ route('admin.pesanan.update', $pesanan->id) }}"
        method="POST"
        id="pesananForm"
    >

        @csrf
        @method('PUT')


        {{-- PELANGGAN --}}

        <div class="mb-3">

            <label class="form-label">
                Pelanggan
            </label>

            <input
                type="text"
                class="form-control"
                value="{{ $pesanan->pelanggan->nama ?? 'Pelanggan tidak ditemukan' }}"
                readonly
            >

            {{-- ID tetap dikirim tanpa bisa diedit --}}
            <input
                type="hidden"
                name="pelanggan_id"
                value="{{ $pesanan->pelanggan_id }}"
            >

        </div>


        {{-- ALAMAT --}}

        <div class="mb-3">

            <label class="form-label">
                Alamat Pelanggan
            </label>

            <textarea
                class="form-control"
                rows="3"
                readonly
            >{{ $pesanan->alamat ?? ($pesanan->pelanggan->alamat ?? '') }}</textarea>

        </div>


        {{-- PRODUK --}}

        <div class="mb-3">

            <label class="form-label">
                Produk
            </label>

            <select
                name="produk_id"
                id="produk_id"
                class="form-select"
                required
            >

                @foreach($produks as $produk)

                    @php

                        /*
                        |--------------------------------------------------------------------------
                        | STOK YANG BOLEH DIGUNAKAN
                        |--------------------------------------------------------------------------
                        | Stok sekarang + jumlah pesanan lama
                        */

                        $stokTersedia =
                            (float) ($produk->stok ?? 0);

                        if ($produk->id == $pesanan->produk_id) {

                            $stokTersedia +=
                                (float) $pesanan->jumlah;

                        }

                    @endphp

                    <option
                        value="{{ $produk->id }}"
                        data-harga="{{ $produk->harga }}"
                        data-stok="{{ $stokTersedia }}"
                        {{ $pesanan->produk_id == $produk->id ? 'selected' : '' }}
                    >

                        {{ $produk->nama }}

                        -
                        Rp
                        {{ number_format(
                            $produk->harga,
                            0,
                            ',',
                            '.'
                        ) }}

                        / m²

                    </option>

                @endforeach

            </select>

        </div>


        {{-- STOK --}}

        <div
            id="stokInfo"
            class="alert alert-info mb-3"
        >

            <i class="mdi mdi-package-variant"></i>

            Stok tersedia untuk pesanan ini:

            <strong id="stokTersedia">
                0
            </strong>

            m²

        </div>


        {{-- WARNING --}}

        <div
            id="stokWarning"
            class="alert alert-danger d-none mb-3"
        >

            <i class="mdi mdi-alert-circle"></i>

            <strong>
                Stok tidak mencukupi!
            </strong>

            <div id="stokWarningText"></div>

        </div>


        {{-- JUMLAH --}}

        <div class="mb-3">

            <label class="form-label">
                Jumlah
            </label>

            <div class="input-group">

                <input
                    type="number"
                    name="jumlah"
                    id="jumlah"
                    class="form-control"
                    value="{{ old(
                        'jumlah',
                        $pesanan->jumlah
                    ) }}"
                    min="0.01"
                    step="0.01"
                    required
                >

                <span class="input-group-text">
                    m²
                </span>

            </div>

        </div>


        {{-- TOTAL --}}

        <div class="mb-3">

            <label class="form-label">
                Total Pesanan
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    Rp
                </span>

                <input
                    type="text"
                    id="total_display"
                    class="form-control"
                    readonly
                >

            </div>

        </div>


        {{-- DP --}}

        <div class="mb-3">

            <label class="form-label">
                DP
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    Rp
                </span>

                <input
                    type="number"
                    name="dp"
                    id="dp"
                    class="form-control"
                    value="{{ old(
                        'dp',
                        $pesanan->dp
                    ) }}"
                    min="0"
                    step="1"
                    required
                >

            </div>

        </div>


        {{-- PELUNASAN --}}

        <div class="mb-3">

            <label class="form-label">
                Pelunasan
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    Rp
                </span>

                <input
                    type="text"
                    id="pelunasan_display"
                    class="form-control"
                    readonly
                >

            </div>

        </div>


        {{-- STATUS --}}

       <div class="mb-4">

    <label class="form-label">
        Status
    </label>

    <select
        name="status"
        class="form-select"
        required
    >

        <option
            value="menunggu"
            {{ $pesanan->status == 'menunggu' ? 'selected' : '' }}
        >
            Menunggu
        </option>

        <option
            value="diproses"
            {{ $pesanan->status == 'diproses' ? 'selected' : '' }}
        >
            Diproses
        </option>

        <option
            value="selesai"
            {{ $pesanan->status == 'selesai' ? 'selected' : '' }}
        >
            Selesai
        </option>

        <option
            value="lunas"
            {{ $pesanan->status == 'lunas' ? 'selected' : '' }}
        >
            Lunas
        </option>

        <option
            value="dibatalkan"
            {{ $pesanan->status == 'dibatalkan' ? 'selected' : '' }}
        >
            Dibatalkan
        </option>

    </select>

</div>


        {{-- BUTTON --}}

        <div class="d-flex gap-2">

            <a
                href="{{ route('admin.pesanan.index') }}"
                class="btn btn-secondary"
            >
                Batal
            </a>

            <button
                type="submit"
                class="btn btn-primary"
                id="submitButton"
            >

                <i class="mdi mdi-content-save"></i>

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>
```

</div>

<script>

    const produkSelect =
        document.getElementById('produk_id');

    const jumlah =
        document.getElementById('jumlah');

    const dp =
        document.getElementById('dp');

    const totalDisplay =
        document.getElementById('total_display');

    const pelunasanDisplay =
        document.getElementById('pelunasan_display');

    const stokTersedia =
        document.getElementById('stokTersedia');

    const stokWarning =
        document.getElementById('stokWarning');

    const stokWarningText =
        document.getElementById('stokWarningText');

    const submitButton =
        document.getElementById('submitButton');

    const pesananForm =
        document.getElementById('pesananForm');


    function formatRupiah(angka)
    {
        return new Intl.NumberFormat('id-ID')
            .format(angka);
    }


    function formatStok(angka)
    {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        }).format(angka);
    }


    function cekStok()
    {
        const selected =
            produkSelect.options[
                produkSelect.selectedIndex
            ];

        const stok =
            parseFloat(
                selected?.dataset.stok || 0
            );

        const qty =
            parseFloat(
                jumlah.value || 0
            );

        stokTersedia.textContent =
            formatStok(stok);


        if (qty > stok) {

            stokWarningText.innerHTML =
                'Jumlah pesanan <strong>' +
                formatStok(qty) +
                ' m²</strong>, sedangkan stok yang dapat digunakan hanya <strong>' +
                formatStok(stok) +
                ' m²</strong>.';

            stokWarning.classList.remove(
                'd-none'
            );

            submitButton.disabled = true;

            return false;

        }


        stokWarning.classList.add(
            'd-none'
        );

        submitButton.disabled = false;

        return true;
    }


    function hitungTotal()
    {
        const selected =
            produkSelect.options[
                produkSelect.selectedIndex
            ];

        const harga =
            parseFloat(
                selected?.dataset.harga || 0
            );

        const qty =
            parseFloat(
                jumlah.value || 0
            );

        const nilaiDp =
            parseFloat(
                dp.value || 0
            );

        const total =
            harga * qty;

        const pelunasan =
            Math.max(
                total - nilaiDp,
                0
            );

        totalDisplay.value =
            formatRupiah(total);

        pelunasanDisplay.value =
            formatRupiah(pelunasan);

        cekStok();
    }


    produkSelect.addEventListener(
        'change',
        hitungTotal
    );

    jumlah.addEventListener(
        'input',
        hitungTotal
    );

    dp.addEventListener(
        'input',
        hitungTotal
    );


    pesananForm.addEventListener(
        'submit',
        function(event)
        {
            if (!cekStok()) {

                event.preventDefault();

                alert(
                    'Jumlah pesanan melebihi stok yang tersedia.'
                );

            }
        }
    );


    hitungTotal();

</script>

@endsection
