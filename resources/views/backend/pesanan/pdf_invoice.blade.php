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

        /* Style khusus saat mode edit aktif */
        .editable-active [contenteditable="true"] {
            outline: 2px dashed #0d6efd !important;
            background-color: #f0f7ff !important;
            padding: 2px 4px;
            border-radius: 4px;
            cursor: text;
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
            [contenteditable="true"] {
                outline: none !important;
                background-color: transparent !important;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Action Bar -->
    <div class="no-print d-flex justify-content-between align-items-center mt-4 mb-3" style="max-width: 850px; margin: 0 auto;">
        <div>
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary btn-sm mr-2">
                <i class="mdi mdi-arrow-left"></i> Kembali
            </a>
            <button id="toggleEditBtn" onclick="toggleEditMode()" class="btn btn-warning btn-sm">
                <i class="mdi mdi-pencil"></i> Aktifkan Mode Edit
            </button>
        </div>
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="mdi mdi-printer"></i> Cetak / Simpan PDF
        </button>
    </div>

    <!-- Invoice Card Container -->
    <div class="invoice-card" id="invoiceCard">
        
        {{-- KOP SURAT / IDENTITAS TOKO --}}
        <div class="row align-items-center mb-4">
            <div class="col-6">
                <div class="company-name" contenteditable="true">KARYO JOYO PAVING</div>
                <div class="company-details mt-1" contenteditable="true">
                    Mojolegi, Karangtengah, Imogiri, Bantul<br>
                    <i class="mdi mdi-phone"></i> 083147712313 | <i class="mdi mdi-email"></i> info@tokousaha.com
                </div>
            </div>
            <div class="col-6 text-right">
                <div class="invoice-badge-title" contenteditable="true">INVOICE</div>
                <div class="mt-1">
                    <span class="pesanan-status status-{{ strtolower($pesanan->status) }}" contenteditable="true">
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
                <div class="meta-value" contenteditable="true">{{ $pesanan->pelanggan->nama ?? 'Pelanggan Umum / Anonim' }}</div>
                <div class="text-muted" style="font-size: 13px;" contenteditable="true">
                    @if($pesanan->pelanggan && $pesanan->pelanggan->no_hp)
                        <div><i class="mdi mdi-phone-outline"></i> {{ $pesanan->pelanggan->no_hp }}</div>
                    @endif
                    @if($pesanan->pelanggan && $pesanan->pelanggan->alamat)
                        <div><i class="mdi mdi-map-marker-outline"></i> {{ $pesanan->pelanggan->alamat }}</div>
                    @endif
                </div>
            </div>
            <div class="col-6 text-right">
                <div class="mb-2">
                    <div class="meta-label">No. Invoice:</div>
                    <div class="meta-value" contenteditable="true">#INV-{{ str_pad($pesanan->id, 5, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div>
                    <div class="meta-label">Tanggal Transaksi:</div>
                    <div class="meta-value" contenteditable="true">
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
        <div class="table-responsive mb-2">
            <table class="table table-bordered pesanan-table" id="itemsTable">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 40px;">No</th>
                        <th>Deskripsi Produk / Item</th>
                        <th class="text-center" style="width: 120px;">Volume / Qty</th>
                        <th class="text-right" style="width: 150px;">Harga Satuan</th>
                        <th class="text-right" style="width: 160px;">Subtotal</th>
                        <th class="text-center no-print edit-col" style="width: 50px; display: none;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center item-no" contenteditable="true">1</td>
                        <td contenteditable="true">
                            @if($pesanan->produk)
                                <div class="font-weight-bold text-dark">{{ $pesanan->produk->nama }}</div>
                                @if($pesanan->produk->kode_produk ?? false)
                                    <small class="text-muted">SKU: {{ $pesanan->produk->kode_produk }}</small>
                                @endif
                            @else
                                <span class="text-muted">Detail produk tidak ditemukan</span>
                            @endif
                        </td>
                        <td class="text-center font-weight-bold item-qty" contenteditable="true" oninput="calculateInvoice()">
                            {{ number_format((float) ($pesanan->jumlah ?? 0), 2, ',', '.') }} m²
                        </td>
                        <td class="text-right item-price" contenteditable="true" oninput="calculateInvoice()">
                            Rp {{ number_format($pesanan->harga ?? $pesanan->produk->harga ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-right font-weight-bold item-subtotal" contenteditable="true">
                            Rp {{ number_format((float) ($pesanan->total ?? 0), 0, ',', '.') }}
                        </td>
                        <td class="text-center no-print edit-col" style="display: none;">
                            <button onclick="deleteRow(this)" class="btn btn-sm btn-outline-danger p-1"><i class="mdi mdi-delete"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tombol Tambah Baris Produk (Hanya Muncul saat Mode Edit) -->
        <div class="no-print mb-4 edit-col" style="display: none;">
            <button onclick="addNewRow()" class="btn btn-sm btn-outline-success">
                <i class="mdi mdi-plus"></i> Tambah Baris Produk
            </button>
        </div>

        {{-- RINCIAN PEMBAYARAN & PETUNJUK TRANSFER --}}
        <div class="row align-items-start mb-4">
            <!-- Sisi Kiri: Informasi Rekening & Catatan -->
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="meta-label mb-2">Instruksi Pembayaran / Rekening Bank:</div>
                <div class="bank-info mb-3" contenteditable="true">
                    <div class="font-weight-bold">Bank Mandiri</div>
                    <div>No. Rek: <strong>1370026994604</strong></div>
                    <div>A.N: <strong>Fairuz Zaki</strong></div>
                </div>
                <div class="text-muted" style="font-size: 11px; line-height: 1.4;" contenteditable="true">
                    <strong>Catatan Tambahan / Syarat:</strong>
                    <ul class="pl-3 mb-0">
                        <li>DP 40% Pelunasan 60%</li>
                    </ul>
                </div>
            </div>

            <!-- Sisi Kanan: Ringkasan Finansial -->
            <div class="col-md-6">
                <div class="summary-box">
                    <div class="summary-row">
                        <span class="text-muted">Total Pembelian:</span>
                        <span class="font-weight-bold" id="summaryTotal" contenteditable="true">Rp {{ number_format((float) ($pesanan->total ?? 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Uang Muka (DP) / Terbayar:</span>
                        <span class="text-success font-weight-bold" id="summaryDp" contenteditable="true" oninput="calculateInvoice()">Rp {{ number_format((float) ($pesanan->dp ?? 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Sisa Pembayaran:</span>
                        <span class="text-danger" id="summarySisa" contenteditable="true">Rp {{ number_format((float) ($pesanan->pelunasan ?? 0), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- LEMBAR TANDA TANGAN & LEGALITAS --}}
        <div class="row mt-5 pt-3">
            <div class="col-6 text-center">
                <div class="signature-title" contenteditable="true">Tanda Terima Pelanggan,</div>
                <div style="border-bottom: 1px dashed #aaa; width: 60%; margin: 0 auto;"></div>
            </div>
            <div class="col-6 text-center">
                <div class="signature-title" contenteditable="true">Hormat Kami Karyo Joyo Paving,</div>
                <div style="border-bottom: 1px dashed #aaa; width: 60%; margin: 0 auto;"></div>
            </div>
        </div>

        {{-- FOOTER INVOICE --}}
        <div class="mt-5 pt-4 text-center text-muted border-top" style="font-size: 11px;" contenteditable="true">
            <p class="mb-1">Terima kasih atas kepercayaan dan kerjasamanya!</p>
            <small>Dokumen ini sah dan diterbitkan secara otomatis oleh sistem pencatatan toko.</small>
        </div>

    </div>
</div>

<script>
    let isEditMode = false;

    function toggleEditMode() {
        isEditMode = !isEditMode;
        const card = document.getElementById('invoiceCard');
        const btn = document.getElementById('toggleEditBtn');
        const editCols = document.querySelectorAll('.edit-col');

        if (isEditMode) {
            card.classList.add('editable-active');
            btn.className = 'btn btn-success btn-sm';
            btn.innerHTML = '<i class="mdi mdi-check"></i> Selesai Edit';
            editCols.forEach(col => col.style.display = 'table-cell');
            document.querySelectorAll('.no-print.edit-col').forEach(el => el.style.display = 'block');
        } else {
            card.classList.remove('editable-active');
            btn.className = 'btn btn-warning btn-sm';
            btn.innerHTML = '<i class="mdi mdi-pencil"></i> Aktifkan Mode Edit';
            editCols.forEach(col => col.style.display = 'none');
            // Format ulang angka saat keluar mode edit
            calculateInvoice();
        }
    }

    function addNewRow() {
        const table = document.getElementById('itemsTable').getElementsByTagName('tbody')[0];
        const rowCount = table.rows.length + 1;
        const newRow = table.insertRow();

        newRow.innerHTML = `
            <td class="text-center item-no" contenteditable="true">${rowCount}</td>
            <td contenteditable="true">Nama Produk / Service Baru</td>
            <td class="text-center font-weight-bold item-qty" contenteditable="true" oninput="calculateInvoice()">1 m²</td>
            <td class="text-right item-price" contenteditable="true" oninput="calculateInvoice()">Rp 0</td>
            <td class="text-right font-weight-bold item-subtotal" contenteditable="true">Rp 0</td>
            <td class="text-center no-print edit-col" style="display: table-cell;">
                <button onclick="deleteRow(this)" class="btn btn-sm btn-outline-danger p-1"><i class="mdi mdi-delete"></i></button>
            </td>
        `;
        reindexRows();
        calculateInvoice();
    }

    function deleteRow(btn) {
        const row = btn.parentNode.parentNode;
        row.parentNode.removeChild(row);
        reindexRows();
        calculateInvoice();
    }

    function reindexRows() {
        const rows = document.getElementById('itemsTable').getElementsByTagName('tbody')[0].rows;
        for (let i = 0; i < rows.length; i++) {
            rows[i].cells[0].innerText = i + 1;
        }
    }

    // Helper Fungsi Parser Angka dari String Teks
    function parseNumber(text) {
        if (!text) return 0;
        // Ambil string angka dasar, ubah koma desimal ke titik
        let cleaned = text.replace(/[^0-9,-]/g, '').replace(',', '.');
        return parseFloat(cleaned) || 0;
    }

    // Format Rupiah
    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(number));
    }

    // Perhitungan otomatis untuk Subtotal, Total Pembelian, dan Sisa Pembayaran
    function calculateInvoice() {
        const rows = document.getElementById('itemsTable').getElementsByTagName('tbody')[0].rows;
        let grandTotal = 0;

        for (let i = 0; i < rows.length; i++) {
            const qtyText = rows[i].querySelector('.item-qty').innerText;
            const priceText = rows[i].querySelector('.item-price').innerText;

            const qty = parseNumber(qtyText);
            const price = parseNumber(priceText);
            const subtotal = qty * price;

            grandTotal += subtotal;

            // Update cell Subtotal pada baris berjalan jika tidak sedang dalam pengetikan aktif
            if (document.activeElement !== rows[i].querySelector('.item-subtotal')) {
                rows[i].querySelector('.item-subtotal').innerText = formatRupiah(subtotal);
            }
        }

        // Hitung Ringkasan Finansial
        const dpText = document.getElementById('summaryDp').innerText;
        const dpValue = parseNumber(dpText);
        const sisaValue = Math.max(0, grandTotal - dpValue);

        // Update ringkasan total
        if (document.activeElement !== document.getElementById('summaryTotal')) {
            document.getElementById('summaryTotal').innerText = formatRupiah(grandTotal);
        }
        if (document.activeElement !== document.getElementById('summarySisa')) {
            document.getElementById('summarySisa').innerText = formatRupiah(sisaValue);
        }
    }
</script>

</body>
</html>