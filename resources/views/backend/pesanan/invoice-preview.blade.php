<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $pesanan->id }} - {{ $pesanan->pelanggan->nama ?? 'Pelanggan' }}</title>
    
    <!-- Material Design Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@6.5.95/css/materialdesignicons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #475569;
            --dark-color: #0f172a;
            --border-color: #e2e8f0;
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }

        /* Layout Container Screen */
        .invoice-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 900px;
            margin: 30px auto;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        /* Top Color Accent Line */
        .invoice-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%);
        }

        .company-name {
            font-size: 22px;
            font-weight: 800;
            color: var(--dark-color);
            letter-spacing: -0.5px;
        }

        .company-details {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
        }

        .invoice-badge-title {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark-color);
            letter-spacing: 1px;
        }

        .meta-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .meta-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark-color);
        }

        /* Table Styling */
        .pesanan-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .pesanan-table th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            background-color: #f8fafc;
            color: #475569;
            font-weight: 700;
            border-bottom: 1px solid var(--border-color);
            padding: 12px 16px;
        }

        .pesanan-table td {
            vertical-align: middle;
            padding: 14px 16px;
            font-size: 13px;
            border-bottom: 1px solid var(--border-color);
        }

        .pesanan-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Status Badges */
        .pesanan-status {
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            display: inline-block;
            text-transform: uppercase;
        }

        .status-menunggu { background: #fef3c7; color: #b45309; }
        .status-diproses { background: #e0f2fe; color: #0369a1; }
        .status-selesai, .status-lunas { background: #dcfce7; color: #15803d; }
        .status-dibatalkan { background: #fee2e2; color: #b91c1c; }

        /* Summary & Info Boxes */
        .summary-box {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .summary-row.total {
            font-size: 16px;
            font-weight: 800;
            color: var(--dark-color);
            border-top: 2px dashed #cbd5e1;
            padding-top: 12px;
            margin-top: 12px;
            margin-bottom: 0;
        }

        .bank-info {
            background-color: #f0fdf4;
            border-left: 4px solid #16a34a;
            border-radius: 6px;
            padding: 14px;
            font-size: 12px;
            color: #166534;
        }

        .signature-title {
            font-size: 12px;
            color: #64748b;
        }

        /* Style mode edit */
        .editable-active [contenteditable="true"] {
            outline: 2px dashed #2563eb !important;
            background-color: #eff6ff !important;
            padding: 2px 4px;
            border-radius: 4px;
            cursor: text;
        }

        /* -------------------------------------------------- */
        /* SETUP PRINT A4: FULL HEIGHT & NO EXTRA SPACE       */
        /* -------------------------------------------------- */
        @page {
            size: A4 portrait;
            margin: 10mm 15mm;
        }

        @media print {
            html, body {
                width: 100% !important;
                height: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .container, .container-fluid {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .invoice-card {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                border-radius: 0 !important;
                
                /* Layout Flexbox agar pas tinggi A4 */
                display: flex !important;
                flex-direction: column !important;
                min-height: 270mm !important;
            }

            .invoice-card::before {
                display: none !important;
            }

            .no-print {
                display: none !important;
            }

            .table-responsive {
                flex-grow: 1 !important; /* Menyerap sisa ruang di tengah */
                overflow: visible !important;
            }

            .pesanan-table th, .pesanan-table td {
                padding: 10px 12px !important;
            }

            .summary-box {
                background-color: #f8fafc !important;
            }

            .invoice-footer {
                margin-top: auto !important; /* Mendorong footer ke paling bawah */
                padding-top: 20px !important;
            }

            [contenteditable="true"] {
                outline: none !important;
                background-color: transparent !important;
            }
        }
    </style>
</head>
<body>

<div class="container my-2">
    <!-- Action Bar (Tidak ikut dicetak) -->
    <div class="no-print d-flex justify-content-between align-items-center my-3 w-100">
        <div>
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary btn-sm mr-2 font-weight-bold">
                <i class="mdi mdi-arrow-left"></i> Kembali
            </a>
            <button id="toggleEditBtn" onclick="toggleEditMode()" class="btn btn-warning btn-sm font-weight-bold text-dark">
                <i class="mdi mdi-pencil"></i> Aktifkan Mode Edit
            </button>
        </div>
        <button onclick="window.print()" class="btn btn-primary btn-sm font-weight-bold px-3">
            <i class="mdi mdi-printer mr-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <!-- Invoice Card Container -->
    <div class="invoice-card" id="invoiceCard">
        
        <!-- HEADER / IDENTITAS TOKO -->
        <div class="row align-items-start mb-4">
            <div class="col-7">
                <div class="company-name" contenteditable="true">CV KARYO JOYO SASMITO</div>
                <div class="company-details mt-2" contenteditable="true">
                    Mojolegi, Karangtengah, Imogiri, Bantul<br>
                    <i class="mdi mdi-phone text-primary"></i> 083147712313 &nbsp;|&nbsp; 
                    <i class="mdi mdi-email text-primary"></i> fairuzzaki100@gmail.com
                </div>
            </div>
            <div class="col-5 text-right">
                <div class="invoice-badge-title" contenteditable="true">INVOICE</div>
                <div class="mt-2">
                </div>
            </div>
        </div>

        <hr class="mb-4" style="border-top: 1px solid var(--border-color);">

        <!-- METADATA PESANAN & PELANGGAN -->
        <div class="row mb-4">
            <div class="col-6">
                <div class="meta-label">Ditujukan Kepada:</div>
                <div class="meta-value" contenteditable="true" style="font-size: 15px;">{{ $pesanan->pelanggan->nama ?? 'Pelanggan Umum / Anonim' }}</div>
                <div class="text-muted mt-1" style="font-size: 13px;" contenteditable="true">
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
                    <div class="meta-value text-primary" contenteditable="true">#INV-{{ str_pad($pesanan->id, 5, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div>
                    <div class="meta-label">Tanggal Transaksi:</div>
                    <div class="meta-value" contenteditable="true">
                        @if($pesanan->tanggal_pesan)
                            {{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB
                        @elseif($pesanan->created_at)
                            {{ \Carbon\Carbon::parse($pesanan->created_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL RINCIAN PRODUK -->
        <div class="table-responsive mb-3">
            <table class="table pesanan-table" id="itemsTable">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Deskripsi Produk / Layanan</th>
                        <th class="text-center" style="width: 130px;">Qty / Vol</th>
                        <th class="text-right" style="width: 160px;">Harga Satuan</th>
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

        <!-- Tombol Tambah Baris (Mode Edit Only) -->
        <div class="no-print mb-4 edit-col" style="display: none;">
            <button onclick="addNewRow()" class="btn btn-sm btn-outline-success font-weight-bold">
                <i class="mdi mdi-plus"></i> Tambah Baris Produk
            </button>
        </div>

        <!-- RINCIAN PEMBAYARAN & REKENING -->
        <div class="row align-items-start mb-4">
            <div class="col-6">
                <div class="meta-label mb-2">Instruksi Pembayaran:</div>
                <div class="bank-info mb-3" contenteditable="true">
                    <div class="font-weight-bold" style="font-size: 13px;">BANK MANDIRI</div>
                    <div style="font-size: 13px;">No. Rek: <strong>1370026994604</strong></div>
                    <div style="font-size: 12px;">A.N: <strong>Fairuz Zaki</strong></div>
                </div>
                <div class="text-muted" style="font-size: 11px; line-height: 1.5;" contenteditable="true">
                    <strong>Catatan Penting:</strong>
                    <ul class="pl-3 mb-0">
                        <li>Ketentuan Pembayaran: DP 40%, Pelunasan 60%</li>
                        <li>Pekerjaan: Penataan Lahan dan Pemasangan Paving Seluas 300 m²</li>
                    </ul>
                </div>
            </div>

            <div class="col-6">
                <div class="summary-box">
                    <div class="summary-row">
                        <span class="text-muted">Total Pembelian:</span>
                        <span class="font-weight-bold" id="summaryTotal" contenteditable="true">Rp {{ number_format((float) ($pesanan->total ?? 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Uang Muka (DP):</span>
                        <span class="text-success font-weight-bold" id="summaryDp" contenteditable="true" oninput="calculateInvoice()">Rp {{ number_format((float) ($pesanan->dp ?? 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Sisa Pembayaran:</span>
                        <span class="text-danger" id="summarySisa" contenteditable="true">Rp {{ number_format((float) ($pesanan->pelunasan ?? 0), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TANDA TANGAN & FOOTER -->
        <div class="invoice-footer">
            <div class="row my-4">
                <div class="col-6 text-center">
                    <div class="signature-title mb-2" contenteditable="true">Tanda Terima Pelanggan,</div>
                    <div style="height: 60px;"></div>
                    <div style="border-bottom: 1px dashed #cbd5e1; width: 65%; margin: 0 auto;"></div>
                    <div class="mt-2 font-weight-bold text-dark" style="font-size: 13px;" contenteditable="true">{{ $pesanan->pelanggan->nama ?? 'Pelanggan Umum' }}</div>
                </div>
                
                <div class="col-6 text-center">
                    <div class="signature-title mb-2" contenteditable="true">Hormat Kami,</div>
                    <div class="font-weight-bold" style="font-size: 12px; color: var(--dark-color);" contenteditable="true">CV Karyo Joyo Sasmito</div>
                    <div style="height: 45px;"></div>
                    <div style="border-bottom: 1px dashed #cbd5e1; width: 65%; margin: 0 auto;"></div>
                    <div class="mt-2 font-weight-bold text-dark" style="font-size: 13px;" contenteditable="true">Sugito</div>
                </div>
            </div>

            <div class="pt-3 text-center text-muted border-top" style="font-size: 11px; border-color: var(--border-color) !important;" contenteditable="true">
                <p class="mb-0 font-weight-bold">Terima kasih atas kepercayaan dan kerja samanya!</p>
                <small>Dokumen ini sah dan diterbitkan secara resmi oleh sistem pencatatan toko.</small>
            </div>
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
            btn.className = 'btn btn-success btn-sm font-weight-bold';
            btn.innerHTML = '<i class="mdi mdi-check"></i> Selesai Edit';
            editCols.forEach(col => col.style.display = 'table-cell');
            document.querySelectorAll('.no-print.edit-col').forEach(el => el.style.display = 'block');
        } else {
            card.classList.remove('editable-active');
            btn.className = 'btn btn-warning btn-sm font-weight-bold text-dark';
            btn.innerHTML = '<i class="mdi mdi-pencil"></i> Aktifkan Mode Edit';
            editCols.forEach(col => col.style.display = 'none');
            calculateInvoice();
        }
    }

    function addNewRow() {
        const table = document.getElementById('itemsTable').getElementsByTagName('tbody')[0];
        const rowCount = table.rows.length + 1;
        const newRow = table.insertRow();

        newRow.innerHTML = `
            <td class="text-center item-no" contenteditable="true">${rowCount}</td>
            <td contenteditable="true">Nama Produk / Layanan Baru</td>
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

    function parseNumber(text) {
        if (!text) return 0;
        let cleaned = text.replace(/[^0-9,-]/g, '').replace(',', '.');
        return parseFloat(cleaned) || 0;
    }

    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(number));
    }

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

            if (document.activeElement !== rows[i].querySelector('.item-subtotal')) {
                rows[i].querySelector('.item-subtotal').innerText = formatRupiah(subtotal);
            }
        }

        const dpText = document.getElementById('summaryDp').innerText;
        const dpValue = parseNumber(dpText);
        const sisaValue = Math.max(0, grandTotal - dpValue);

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