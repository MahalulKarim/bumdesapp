<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur Pembelian #{{ $purchase->purchase_code ?? $purchase->invoice_number ?? $purchase->id }}</title>
    <style>
        /* Pengaturan Kertas Ukuran Besar Kantor (A4 / Letter) */
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            line-height: 1.5;
            color: #000;
            background-color: #fff;
            margin: 0;
            padding: 0;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        
        .invoice-title {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 0 0 5px 0;
        }
        .line-double { 
            border-top: 3px double #000; 
            margin: 10px 0; 
        }
        .line-dashed { 
            border-top: 1px dashed #000; 
            margin: 10px 0; 
        }
        
        /* Layout Header Info Atas */
        .info-table { 
            width: 100%; 
            margin-bottom: 15px; 
        }
        .info-table td { 
            vertical-align: top; 
            width: 50%; 
        }

        /* Tabel Item Belanja Lebar */
        .items-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 15px 0; 
        }
        .items-table th { 
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 8px 5px; 
            text-align: left;
            font-weight: bold;
        }
        .items-table td { 
            padding: 8px 5px; 
            vertical-align: top;
            border-bottom: 1px dashed #eee;
        }
        
        /* Area Bawah Totalan & Tanda Tangan */
        .bottom-container {
            width: 100%;
            margin-top: 20px;
        }
        .totals-table {
            width: 40%;
            float: right;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 4px 5px;
        }
        .signature-area {
            width: 55%;
            float: left;
            margin-top: 20px;
        }
        .signature-box {
            width: 45%;
            display: inline-block;
            text-align: center;
        }
        .signature-space {
            margin-top: 60px;
            border-top: 1px solid #000;
            width: 85%;
            margin-left: auto;
            margin-right: auto;
        }
        .clear { clear: both; }
    </style>
</head>
<body>

    <table style="width: 100%;">
        <tr>
            <td>
                <div class="invoice-title">FAKTUR BUKTI BARANG MASUK</div>
                <span>Sistem Informasi Inventaris Gudang {{ $globalProfile->instansi_name }}</span>
            </td>
            <td class="text-right">
                <strong>{{ $globalProfile->instansi_name }}</strong><br>
                <span>{{ $globalProfile->address }}</span><br>
                <span>Telp: {{ $globalProfile->phone }}</span>
            </td>
        </tr>
    </table>

    <div class="line-double"></div>

    <table class="info-table">
        <tr>
            <td>
                <strong>DITERIMA DARI SUPPLIER:</strong><br>
                Nama   : {{ $purchase->supplier_name ?? 'Supplier Umum' }}<br>
                Kontak : {{ $purchase->supplier->phone ?? '-' }}<br>
                Alamat : ___________________________
            </td>
            <td class="text-right">
                <strong>DOKUMEN REKAP:</strong><br>
                No. Faktur : {{ $purchase->purchase_code ?? $purchase->invoice_number ?? $purchase->reference_invoice ?? '-' }}<br>
                Tgl Masuk  : {{ $purchase->created_at->format('d/m/Y H:i') }} WIB<br>
                Status     : <strong>{{ strtoupper($purchase->payment_status === 'tunai' ? 'TUNAI / LUNAS' : 'KREDIT / UTANG') }}</strong>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">NO</th>
                <th style="width: 45%;">NAMA ITEM BARANG</th>
                <th class="text-center" style="width: 10%;">QTY</th>
                <th class="text-right" style="width: 18%;">HARGA SATUAN</th>
                <th class="text-right" style="width: 22%;">SUBTOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchase->details as $index => $detail)
            @php
                // Logika fallback field harga modal transaksimu biar ga rawan crash
                $hargaModal = $detail->price_at_transaction ?? $detail->cost_price ?? $detail->purchase_price ?? 0;
                $qty = $detail->qty ?? 0;
                $subtotal = $detail->subtotal ?? ($qty * $hargaModal);
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $detail->product->name ?? 'Barang Terhapus dari Master' }}</td>
                <td class="text-center fw-bold">{{ $qty }}</td>
                <td class="text-right">Rp {{ number_format($hargaModal, 0, ',', '.') }}</td>
                <td class="text-right fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="bottom-container">
        <div class="signature-area">
            <div class="signature-box">
                <span>Penerima / Gudang,</span>
                <div class="signature-space"></div>
                <strong>{{ $purchase->user->name ?? 'Admin Gudang' }}</strong>
            </div>
            <div class="signature-box">
                <span>Pihak Supplier,</span>
                <div class="signature-space"></div>
                <strong>{{ $purchase->supplier->name ?? '................' }}</strong>
            </div>
        </div>

        <table class="totals-table">
            <tr>
                <td>Subtotal Belanja</td>
                <td class="text-right">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr class="fw-bold">
                <td>Total Nilai Pembelian</td>
                <td class="text-right">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="color: green;">Jumlah Kas Dibayar</td>
                <td class="text-right text-success fw-bold">Rp {{ number_format($purchase->pay_amount, 0, ',', '.') }}</td>
            </tr>
            
            @if($purchase->payment_status === 'kredit' || $purchase->debt_amount > 0)
            <tr>
                <td style="color: red;"><strong>Sisa Utang Dagang</strong></td>
                <td class="text-right text-danger fw-bold">Rp {{ number_format($purchase->debt_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
        </table>
        <div class="clear"></div>
    </div>

    <div class="line-dashed"></div>

    <div class="text-center" style="margin-top: 15px; font-size: 11px;">
        <span>* Dokumen ini merupakan bukti sah penambahan inventaris gudang {{ $globalProfile->instansi_name }} *</span>
    </div>

    <script>
        window.print();

        // Otomatis menendang/menutup tab browser sesaat setelah dialog print selesai direspon
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>