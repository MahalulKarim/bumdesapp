<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat_Utang_{{ $payable->reference_number }}</title>
    <style>
        @page { size: A4; margin: 15mm; }
        body { font-family: 'Arial', sans-serif; color: #333; font-size: 12px; line-height: 1.4; margin: 0; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .store-title { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .doc-title { font-size: 16px; font-weight: bold; text-align: right; color: #c0392b; }
        .meta-box { background-color: #fff5f5; border: 1px solid #f5c2c2; border-radius: 5px; padding: 12px; margin-bottom: 20px; }
        .meta-table { width: 100%; border-collapse: collapse; }
        .meta-table td { padding: 4px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background-color: #f8d7da; border: 1px solid #dee2e6; padding: 8px; text-align: left; font-weight: bold; color: #842029; }
        .data-table td { border: 1px solid #dee2e6; padding: 8px; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .badge { padding: 3px 6px; border-radius: 3px; font-size: 10px; font-weight: bold; }
        .bg-success { background-color: #d1e7dd; color: #0f5132; }
        .bg-warning { background-color: #fff3cd; color: #664d03; }
        .bg-danger { background-color: #f8d7da; color: #842029; }
        .footer-sign { margin-top: 50px; width: 100%; text-align: right; }
        .sign-space { margin-top: 60px; font-weight: bold; text-decoration: underline; }
        @media print { .no-print { display: none; } }
        .top-bar { background: #c0392b; color: white; padding: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; border-radius: 4px; }
        .btn-print { background: #212529; color: white; border: none; padding: 5px 12px; font-weight: bold; border-radius: 3px; cursor: pointer; }
    </style>
</head>
<body>

    <div class="top-bar no-print">
        <div><strong>📄 Dokumen Cetak Pengeluaran Kas (Utang Dagang)</strong></div>
        <button class="btn-print" onclick="window.print()">Download / Cetak PDF</button>
    </div>

    <table class="header-table">
        <tr>
            <td>
                <div class="store-title">{{ $globalProfile->instansi_name }}</div>
                <div style="color: #666;">Laporan Pengeluaran Operasional Pembelian Toko</div>
            </td>
            <td>
                <div class="doc-title">KARTU UTANG & VENDOR</div>
                <div style="text-align: right; color: #888; margin-top: 5px;">Tanggal Cetak: {{ date('d-m-Y H:i') }}</div>
            </td>
        </tr>
    </table>

    <div class="meta-box">
        <table class="meta-table">
            <tr>
                <td width="18%"><strong>No. PO / Nota Beli</strong></td>
                <td width="2%">:</td>
                <td width="30%"><code>{{ $payable->reference_number }}</code></td>
                <td width="18%"><strong>Total Tagihan</strong></td>
                <td width="2%">:</td>
                <td width="30%">Rp {{ number_format($payable->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Nama Supplier</strong></td>
                <td>:</td>
                <td><strong>{{ $payable->supplier_name }}</strong></td>
                <td style="color: #0f5132;"><strong>Toko Telah Bayar</strong></td>
                <td style="color: #0f5132;">:</td>
                <td style="color: #0f5132;"><strong>Rp {{ number_format($payable->paid_amount, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Jatuh Tempo</strong></td>
                <td>:</td>
                <td>{{ $payable->due_date ? date('d-m-Y', strtotime($payable->due_date)) : '-' }}</td>
                <td style="color: #c0392b;"><strong>Sisa Sisa Utang</strong></td>
                <td style="color: #c0392b;">:</td>
                <td style="color: #c0392b;"><strong>Rp {{ number_format($payable->remaining_amount, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Status Pembayaran</strong></td>
                <td>:</td>
                <td>
                    <span class="badge {{ $payable->status === 'lunas' ? 'bg-success' : ($payable->status === 'dicicil' ? 'bg-warning' : 'bg-danger') }}">
                        {{ strtoupper($payable->status) }}
                    </span>
                </td>
                <td><strong>Keterangan Internal</strong></td>
                <td>:</td>
                <td><small style="color:#666;">{{ $payable->notes ?? '-' }}</small></td>
            </tr>
        </table>
    </div>

    <h3 style="font-size: 13px; border-bottom: 2px solid #c0392b; padding-bottom: 5px; margin-top: 25px; color: #c0392b;">📌 BUKTI MUTASI UANG KELUAR (ANGSURAN)</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="20%">Kode Pengeluaran</th>
                <th width="15%">Tanggal Bayar</th>
                <th width="12%">Metode</th>
                <th>Catatan Alokasi Kas</th>
                <th width="18%" class="text-end">Nominal Keluar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payable->payments as $index => $pay)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><code>{{ $pay->payment_code }}</code></td>
                <td>{{ date('d-m-Y', strtotime($pay->payment_date)) }}</td>
                <td class="text-center"><strong>{{ strtoupper($pay->payment_method) }}</strong></td>
                <td style="color: #555;">{{ $pay->notes ?? '-' }}</td>
                <td class="text-end fw-bold" style="color: #c0392b;">Rp {{ number_format($pay->amount_paid, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="color: #888; padding: 15px;">Toko belum pernah mencicil nota pembelian utang tempo ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer-sign">
        <tr>
            <td>
                <div>Semarang, {{ date('d F Y') }}</div>
                <div>Manajer Finansial / Kasir,</div>
                <div class="sign-space">({{ auth()->user()->name ?? 'Administrator' }})</div>
            </td>
        </tr>
    </table>

    <script>
        window.onload = function() {
            setTimeout(function() { window.print(); }, 300);
        }
    </script>
</body>
</html>