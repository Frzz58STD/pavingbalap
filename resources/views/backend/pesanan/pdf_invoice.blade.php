<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $pesanan->id }} - {{ $pesanan->pelanggan->nama ?? 'Pelanggan' }}</title>
    
    <!-- Material Design Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@6.5.95/css/materialdesignicons.min.css">
    
    <!-- Bootstrap 4 / 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #2c3e50;
        }

        .invoice-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            max-width: 850px;
            margin: 30px auto;
            padding: 45px;
        }

        .company-name {
            font-size: 22px;
            font-weight: 800;
            color: #1a252f;
            letter-spacing: -0.5px;
        }

        .company-details {
            font-size: 12px;
            color: #6c757d;
            line-height: 1.5;
        }

        .invoice-badge-title {
            font-size: 28px;
            font-weight: 800;
            color: #34495e;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .meta-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #888;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .meta-value {
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
        }

        .pesanan-table {
            border: 1px solid #e9ecef;
        }

        .pesanan-table th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background-color: #f8f9fa;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            padding: 12px 15px;
        }

        .pesanan-table td {
            vertical-align: middle;
            padding: 14px 15px;
            font-size: 13px;
        }

        /* Status Styling */
        .pesanan-status {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            display: inline-block;
            text-transform: uppercase;
        }

        .status-menunggu { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .status-diproses { background: #cff4fc; color: #055160; border: 1px solid #b6effb; }
        .status-selesai, .status-lunas { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .status-dibatalkan { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }

        .summary-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 18px 22px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .summary-row.total {
            font-size: 16px;
            font-weight: 700;
            color: #1a252f;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
            margin-top: 10px;
        }

        .bank-info {
            background-color: #f1f5f9;
            border-left: 4px solid #0d6efd;
            border-radius: 4px;
            padding: 12px 15px;
            font-size: 12px;
        }

        .signature-title {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 60px;
        }

        /* Print Media Handling */
        @media print {
            body {
                background: #fff;
                color: #000;
            }
            .invoice-card {
                box-shadow: none;
                max-width: 100%;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Action Bar -->
    <div class="no-print d-flex justify-content-between align-items-center mt-4 mb-3" style="max-width: 850px; margin: 0 auto;">
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="mdi mdi-arrow-left"></i> Kembali ke Daftar Pesanan
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="mdi mdi-printer"></i> Cetak / Simpan PDF
        </button>
    </div>

    <!-- Invoice Card Container -->
    <div class="invoice-card">
        
        {{-- KOP SURAT / IDENTITAS TOKO --}}
        <div class="row align-items-center mb-4">
            <div class="col-6">
                <!-- Ubah nama toko & detail kontak berikut sesuai identitas usaha -->
                <div class="company-name">KARYO JOYO PAVING</div>
                <div class="company-details mt-1">
                    Mojolegi, Karangtengah, Imogiri, Bantul<br>
                    <i class="mdi mdi-phone"></i> 083147712313| <i class="mdi mdi-email"></i> karyojoyopaving@gmail.com
                </div>
            </div>
            <div class="col-6 text-right">
                <div class="invoice-badge-title">INVOICE</div>
                <div class="mt-1">
                    <span class="pesanan-status status-{{ strtolower($pesanan->status) }}">
                        {{ ucfirst($pesanan->status) }}
                    </span>
                </div>
            </div>
        </div>

        <hr class="my-4">

        {{-- METADATA PESANAN & PELANGGAN --}}
        <div class="row mb-4">
            <div class="col-6">
                <div class="meta-label">Ditujukan Kepada:</div>
                @if($pesanan->pelanggan)
                    <div class="meta-value">{{ $pesanan->pelanggan->nama }}</div>
                    <div class="text-muted" style="font-size: 13px;">
                        @if($pesanan->pelanggan->no_hp)
                            <div><i class="mdi mdi-phone-outline"></i> {{ $pesanan->pelanggan->no_hp }}</div>
                        @endif
                        @if($pesanan->pelanggan->alamat)
                            <div><i class="mdi mdi-map-marker-outline"></i> {{ $pesanan->pelanggan->alamat }}</div>
                        @endif
                    </div>
                @else
                    <div class="meta-value text-muted">Pelanggan Umum / Anonim</div>
                @endif
            </div>
            <div class="col-6 text-right">
                <div class="mb-2">
                    <div class="meta-label">No. Invoice:</div>
                    <div class="meta-value">#INV-{{ str_pad($pesanan->id, 5, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div>
                    <div class="meta-label">Tanggal Transaksi:</div>
                    <div class="meta-value">
                        @if($pesanan->tanggal_pesan)
                            {{ $pesanan->tanggal_pesan->format('d F Y, H:i') }} WIB
                        @elseif($pesanan->created_at)
                            {{ $pesanan->created_at->format('d F Y, H:i') }} WIB
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL DETAILED ITEMS --}}
        <div class="table-responsive mb-4">
            <table class="table table-bordered pesanan-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 40px;">No</th>
                        <th>Deskripsi Produk / Item</th>
                        <th class="text-center" style="width: 120px;">Volume / Qty</th>
                        <th class="text-right" style="width: 150px;">Harga Satuan</th>
                        <th class="text-right" style="width: 160px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>
                            @if($pesanan->produk)
                                <div class="font-weight-bold text-dark">{{ $pesanan->produk->nama }}</div>
                                @if($pesanan->produk->kode_produk ?? false)
                                    <small class="text-muted">SKU: {{ $pesanan->produk->kode_produk }}</small>
                                @endif
                            @else
                                <span class="text-muted">Detail produk tidak ditemukan</span>
                            @endif
                        </td>
                        <td class="text-center font-weight-bold">
                            {{ number_format((float) ($pesanan->jumlah ?? 0), 2, ',', '.') }} m²
                        </td>
                        <td class="text-right">
                            Rp {{ number_format($pesanan->harga ?? $pesanan->produk->harga ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-right font-weight-bold">
                            Rp {{ number_format((float) ($pesanan->total ?? 0), 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- RINCIAN PEMBAYARAN & PETUNJUK TRANSFER --}}
        <div class="row align-items-start mb-4">
            <!-- Sisi Kiri: Informasi Rekening & Catatan -->
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="meta-label mb-2">Instruksi Pembayaran / Rekening Bank:</div>
                <div class="bank-info mb-3">
                    <div class="font-weight-bold">Bank Mandiri</div>
                    <div>No. Rek: <strong>123-456-7890</strong></div>
                    <div>A.N: <strong>Fairuz Zaki</strong></div>
                </div>
                <div class="text-muted" style="font-size: 11px; line-height: 1.4;">
                    <strong>Catatan:</strong>
                    <ul class="pl-3 mb-0">
                        <li>Harap sertakan nomor invoice pada berita transfer.</li>
                        <li>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan tanpa perjanjian.</li>
                    </ul>
                </div>
            </div>

            <!-- Sisi Kanan: Ringkasan Finansial -->
            <div class="col-md-6">
                <div class="summary-box">
                    <div class="summary-row">
                        <span class="text-muted">Total Pembelian:</span>
                        <span>Rp {{ number_format((float) ($pesanan->total ?? 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Uang Muka (DP) / Terbayar:</span>
                        <span class="text-success">Rp {{ number_format((float) ($pesanan->dp ?? 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Sisa Pembayaran:</span>
                        <span class="text-danger">Rp {{ number_format((float) ($pesanan->pelunasan ?? 0), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- LEMBAR TANDA TANGAN & LEGALITAS --}}
        <div class="row mt-5 pt-3">
            <div class="col-6 text-center">
                <div class="signature-title">Tanda Terima Pelanggan,</div>
                <div style="border-bottom: 1px dashed #aaa; width: 60%; margin: 0 auto;"></div>
            </div>
            <div class="col-6 text-center">
                <div class="signature-title">Hormat Kami Karyo Joyo Paving,</div>
                <div style="border-bottom: 1px dashed #aaa; width: 60%; margin: 0 auto;"></div>
            </div>
        </div>

        {{-- FOOTER INVOICE --}}
        <div class="mt-5 pt-4 text-center text-muted border-top" style="font-size: 11px;">
            <p class="mb-1">Terima kasih atas kepercayaan dan kerjasamanya!</p>
            <small>Dokumen ini sah dan diterbitkan secara otomatis oleh sistem pencatatan toko.</small>
        </div>

    </div>
</div>

</body>
</html>