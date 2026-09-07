@extends('backend.layouts.master')

@section('title', 'Tambah Pesanan')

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

    /* Form Inputs & Selects Dark */
    .form-control-modern, .form-select-modern {
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 500;
        color: #ffffff;
        background-color: rgba(0, 0, 0, 0.2);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .form-select-modern option {
        background-color: #2a2e39;
        color: #ffffff;
    }
    .form-control-modern:focus, .form-select-modern:focus {
        border-color: #38bdf8;
        background-color: rgba(0, 0, 0, 0.3);
        color: #ffffff;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
    }
    .form-control-modern:read-only {
        background-color: rgba(0, 0, 0, 0.4);
        border-color: rgba(255, 255, 255, 0.05);
        color: #94a3b8;
    }
    .form-control-modern::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }

    /* Input Group Text Modern Dark */
    .input-group-text-modern {
        background-color: rgba(0, 0, 0, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #8c98a4;
        font-weight: 600;
        font-size: 13px;
        padding: 0 16px;
    }

    /* Custom Alerts Dark */
    .alert-danger-modern {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #f87171;
        border-radius: 10px;
        padding: 16px;
    }
    .alert-info-modern {
        background: rgba(56, 189, 248, 0.15);
        border: 1px solid rgba(56, 189, 248, 0.3);
        color: #38bdf8;
        border-radius: 10px;
        padding: 12px 16px;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Tambah Pesanan</h3>
        <p class="text-muted mb-0">Buat dan catat transaksi pesanan baru dari pelanggan.</p>
    </div>
    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-outline-light px-3" style="border-radius: 8px;">
        <i class="mdi mdi-arrow-left me-1"></i> Kembali
    </a>
</div>

{{-- Main Form Card --}}
<div class="row">
    <div class="col-lg-12">
        <div class="custom-table-card">
            <div class="p-3 p-md-4 border-bottom border-secondary border-opacity-10">
                <h5 class="mb-0 text-white font-weight-bold">Informasi Pesanan</h5>
                <span class="text-muted small">Lengkapi rincian pemesanan, produk, serta detail pembayaran</span>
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

                <form action="{{ route('admin.pesanan.store') }}" method="POST" id="pesananForm">
                    @csrf

                    <div class="row">
                        {{-- PELANGGAN --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Pelanggan <span class="text-danger">*</span></label>
                            <select name="pelanggan_id" id="pelanggan_id" class="form-select form-select-modern" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->id }}" {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>
                                        {{ $pelanggan->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PRODUK --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Produk <span class="text-danger">*</span></label>
                            <select name="produk_id" id="produk_id" class="form-select form-select-modern" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach($produks as $produk)
                                    <option 
                                        value="{{ $produk->id }}" 
                                        data-harga="{{ $produk->harga }}" 
                                        data-stok="{{ $produk->stok ?? 0 }}"
                                        {{ old('produk_id') == $produk->id ? 'selected' : '' }}
                                    >
                                        {{ $produk->nama }} - Rp {{ number_format($produk->harga, 0, ',', '.') }} / m²
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- ALAMAT --}}
                    <div class="mb-4">
                        <label class="form-label-modern">Alamat Pelanggan</label>
                        <textarea 
                            id="alamat" 
                            class="form-control form-control-modern" 
                            rows="3" 
                            readonly 
                            placeholder="Alamat pelanggan akan muncul otomatis setelah memilih pelanggan."
                        ></textarea>
                    </div>

                    {{-- STOK TERSEDIA & WARNING STOK --}}
                    <div id="stokInfo" class="alert alert-info-modern d-none mb-4">
                        <i class="mdi mdi-package-variant me-1"></i> Stok tersedia: <strong id="stokTersedia">0</strong> m²
                    </div>

                    <div id="stokWarning" class="alert alert-danger-modern d-none mb-4">
                        <div class="d-flex align-items-center mb-1">
                            <i class="mdi mdi-alert-circle me-2"></i>
                            <strong class="font-weight-bold">Stok tidak mencukupi!</strong>
                        </div>
                        <div id="stokWarningText" class="small"></div>
                    </div>

                    <div class="row">
                        {{-- JUMLAH --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Jumlah Pesanan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input 
                                    type="number" 
                                    name="jumlah" 
                                    id="jumlah" 
                                    class="form-control form-control-modern" 
                                    style="border-radius: 10px 0 0 10px;"
                                    value="{{ old('jumlah', 1) }}" 
                                    min="0.01" 
                                    step="0.01" 
                                    required
                                >
                                <span class="input-group-text input-group-text-modern" style="border-radius: 0 10px 10px 0;">
                                    m²
                                </span>
                            </div>
                            <small id="jumlahHelp" class="text-muted d-block mt-1">Masukkan jumlah pesanan.</small>
                        </div>

                        {{-- TOTAL PESANAN --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Total Pesanan</label>
                            <div class="input-group">
                                <span class="input-group-text input-group-text-modern" style="border-radius: 10px 0 0 10px;">
                                    Rp
                                </span>
                                <input 
                                    type="text" 
                                    id="total_display" 
                                    class="form-control form-control-modern" 
                                    style="border-radius: 0 10px 10px 0;"
                                    readonly
                                >
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        {{-- DP --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">DP (Uang Muka) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text input-group-text-modern" style="border-radius: 10px 0 0 10px;">
                                    Rp
                                </span>
                                <input 
                                    type="number" 
                                    name="dp" 
                                    id="dp" 
                                    class="form-control form-control-modern" 
                                    style="border-radius: 0 10px 10px 0;"
                                    value="{{ old('dp', 0) }}" 
                                    min="0" 
                                    step="1" 
                                    required
                                >
                            </div>
                        </div>

                        {{-- PELUNASAN --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Sisa Pelunasan</label>
                            <div class="input-group">
                                <span class="input-group-text input-group-text-modern" style="border-radius: 10px 0 0 10px;">
                                    Rp
                                </span>
                                <input 
                                    type="text" 
                                    id="pelunasan_display" 
                                    class="form-control form-control-modern" 
                                    style="border-radius: 0 10px 10px 0;"
                                    readonly
                                >
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        {{-- TANGGAL PESAN --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Tanggal Pesan</label>
                            <input 
                                type="datetime-local" 
                                name="tanggal_pesan" 
                                class="form-control form-control-modern" 
                                value="{{ old('tanggal_pesan', now()->format('Y-m-d\TH:i')) }}" 
                                readonly
                            >
                            <small class="text-muted d-block mt-1">Otomatis mengikuti waktu saat pesanan dibuat.</small>
                        </div>

                        {{-- STATUS --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label-modern">Status Pesanan <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select form-select-modern" required>
                                <option value="menunggu" {{ old('status', 'menunggu') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diproses" {{ old('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                    </div>

                    {{-- CATATAN --}}
                    <div class="mb-4">
                        <label class="form-label-modern">Catatan</label>
                        <textarea 
                            name="catatan" 
                            id="catatan" 
                            class="form-control form-control-modern" 
                            rows="3" 
                            maxlength="1000"
                            placeholder="Catatan tambahan untuk pesanan ini (opsional)."
                        >{{ old('catatan') }}</textarea>
                    </div>

                    <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.08);">

                    {{-- BUTTONS --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary px-4 me-2" style="border-radius: 10px;">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold" id="submitButton" style="border-radius: 10px;">
                            <i class="mdi mdi-content-save me-1"></i> Simpan Pesanan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    /*
    |--------------------------------------------------------------------------
    | DATA PELANGGAN
    |--------------------------------------------------------------------------
    */
    const pelangganData = @json($pelanggans->keyBy('id'));

    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */
    const pelangganSelect   = document.getElementById('pelanggan_id');
    const alamat            = document.getElementById('alamat');
    const produkSelect      = document.getElementById('produk_id');
    const jumlah            = document.getElementById('jumlah');
    const dp                = document.getElementById('dp');
    const totalDisplay      = document.getElementById('total_display');
    const pelunasanDisplay  = document.getElementById('pelunasan_display');
    const stokInfo          = document.getElementById('stokInfo');
    const stokTersedia     = document.getElementById('stokTersedia');
    const stokWarning       = document.getElementById('stokWarning');
    const stokWarningText   = document.getElementById('stokWarningText');
    const jumlahHelp        = document.getElementById('jumlahHelp');
    const submitButton      = document.getElementById('submitButton');
    const pesananForm       = document.getElementById('pesananForm');

    /*
    |--------------------------------------------------------------------------
    | FORMAT RUPIAH
    |--------------------------------------------------------------------------
    */
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT STOK
    |--------------------------------------------------------------------------
    */
    function formatStok(angka) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        }).format(angka);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE ALAMAT
    |--------------------------------------------------------------------------
    */
    function updateAlamat() {
        const id = pelangganSelect.value;
        if (id && pelangganData[id]) {
            alamat.value = pelangganData[id].alamat ?? '';
        } else {
            alamat.value = '';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STOK
    |--------------------------------------------------------------------------
    */
    function updateStok() {
        const selected = produkSelect.options[produkSelect.selectedIndex];

        if (!selected || !selected.value) {
            stokInfo.classList.add('d-none');
            stokWarning.classList.add('d-none');
            submitButton.disabled = false;
            return;
        }

        const stok = parseFloat(selected.dataset.stok || 0);
        stokTersedia.textContent = formatStok(stok);
        stokInfo.classList.remove('d-none');

        cekStok(stok);
    }

    /*
    |--------------------------------------------------------------------------
    | CEK STOK
    |--------------------------------------------------------------------------
    */
    function cekStok(stokParameter = null) {
        const selected = produkSelect.options[produkSelect.selectedIndex];

        if (!selected || !selected.value) {
            return true;
        }

        const stok = stokParameter !== null
            ? stokParameter
            : parseFloat(selected.dataset.stok || 0);

        const qty = parseFloat(jumlah.value || 0);

        if (qty > stok) {
            stokWarningText.innerHTML = 
                'Jumlah yang dipesan: <strong>' + formatStok(qty) + ' m²</strong>. ' +
                'Stok yang tersedia hanya <strong>' + formatStok(stok) + ' m²</strong>.';

            stokWarning.classList.remove('d-none');
            jumlahHelp.classList.remove('text-muted');
            jumlahHelp.classList.add('text-danger');
            jumlahHelp.textContent = 'Jumlah pesanan melebihi stok tersedia.';

            submitButton.disabled = true;
            return false;
        }

        stokWarning.classList.add('d-none');
        jumlahHelp.classList.remove('text-danger');
        jumlahHelp.classList.add('text-muted');
        jumlahHelp.textContent = 'Stok mencukupi untuk pesanan ini.';

        submitButton.disabled = false;
        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG TOTAL
    |--------------------------------------------------------------------------
    */
    function hitungTotal() {
        const selected = produkSelect.options[produkSelect.selectedIndex];
        const harga = parseFloat(selected?.dataset.harga || 0);
        const qty = parseFloat(jumlah.value || 0);
        const nilaiDp = parseFloat(dp.value || 0);

        const total = harga * qty;
        const pelunasan = Math.max(total - nilaiDp, 0);

        totalDisplay.value = formatRupiah(total);
        pelunasanDisplay.value = formatRupiah(pelunasan);

        updateStok();
    }

    /*
    |--------------------------------------------------------------------------
    | EVENT LISTENERS
    |--------------------------------------------------------------------------
    */
    pelangganSelect.addEventListener('change', updateAlamat);

    produkSelect.addEventListener('change', function() {
        updateStok();
        hitungTotal();
    });

    jumlah.addEventListener('input', hitungTotal);
    dp.addEventListener('input', hitungTotal);

    /*
    |--------------------------------------------------------------------------
    | DOUBLE CHECK SEBELUM SUBMIT
    |--------------------------------------------------------------------------
    */
    pesananForm.addEventListener('submit', function(event) {
        const selected = produkSelect.options[produkSelect.selectedIndex];

        if (!selected || !selected.value) {
            event.preventDefault();
            alert('Silakan pilih produk terlebih dahulu.');
            return;
        }

        const stok = parseFloat(selected.dataset.stok || 0);
        const qty = parseFloat(jumlah.value || 0);

        if (qty > stok) {
            event.preventDefault();
            stokWarningText.innerHTML = 'Pesanan tidak dapat disimpan karena jumlah pesanan melebihi stok tersedia.';
            stokWarning.classList.remove('d-none');
            submitButton.disabled = true;
            return;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | INITIAL LOAD
    |--------------------------------------------------------------------------
    */
    updateAlamat();
    hitungTotal();
</script>
@endpush

@endsection