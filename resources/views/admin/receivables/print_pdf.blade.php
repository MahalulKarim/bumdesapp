<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat_Piutang_{{ $receivable->reference_invoice }}</title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .header-table td {
            vertical-align: top;
        }
        .store-title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 5px 0;
        }
        .doc-title {
            font-size: 16px;
            font-weight: bold;
            text-align: right;
            margin: 0;
            color: #2c3e50;
        }
        .meta-box {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 12px;
            margin-bottom: 20px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 4px 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th {
            background-color: #f1f3f5;
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        .data-table td {
            border: 1px solid #dee2e6;
            padding: 8px;
        }
        .text-end {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .bg-success { background-color: #d1e7dd; color: #0f5132; }
        .bg-warning { background-color: #fff3cd; color: #664d03; }
        .bg-danger { background-color: #f8d7da; color: #842029; }
        
        .footer-sign {
            margin-top: 50px;
            width: 100%;
            text-align: right;
        }
        .sign-space {
            margin-top: 60px;
            font-weight: bold;
            text-decoration: underline;
        }

        /* Hilangkan elemen kontrol saat print */
        @media print {
            .no-print {
                display: none;
            }
        }
        .top-bar {
            background: #212529;
            color: white;
            padding: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 4px;
        }
        .btn-print {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 12px;
            font-weight: bold;
            border-radius: 3px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="top-bar no-print">
        <div><strong>📄 Dokumen Cetak Riwayat Angsuran Piutang</strong></div>
        <button class="btn-print" onclick="window.print()">Download / Cetak PDF</button>
    </div>

    <table class="header-table">
        <tr>
            <td>
                <div class="store-title">MKDev Webapps & POS</div>
                <div style="color: #666;">Sistem Manajemen Toko & Inventaris Efisien</div>
            </td>
            <td>
                <div class="doc-title">KARTU PIUTANG & ANGSURAN</div>
                <div style="text-align: right; color: #888; margin-top: 5px;">Tanggal Cetak: {{ date('d-m-Y H:i') }}</div>
            </td>
        </tr>
    </table>

    <div class="meta-box">
        <table class="meta-table">
            <tr>
                <td width="18%"><strong>No. Invoice / Nota</strong></td>
                <td width="2%">:</td>
                <td width="30%"><code>{{ $receivable->reference_invoice }}</code></td>
                <td width="18%"><strong>Total Belanja</strong></td>
                <td width="2%">:</td>
                <td width="30%">Rp {{ number_format($receivable->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Nama Pelanggan</strong></td>
                <td>:</td>
                <td>{{ $receivable->transaction->member->name ?? 'Pelanggan Umum (Non-Member)' }}</td>
                <td style="color: #0f5132;"><strong>Total Terbayar</strong></td>
                <td style="color: #0f5132;">:</td>
                <td style="color: #0f5132;"><strong>Rp {{ number_format($receivable->paid_amount, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Jatuh Tempo</strong></td>
                <td>:</td>
                <td>{{ $receivable->due_date ? date('d-m-Y', strtotime($receivable->due_date)) : '-' }}</td>
                <td style="color: #842029;"><strong>Sisa Sisa Utang</strong></td>
                <td style="color: #842029;">:</td>
                <td style="color: #842029;"><strong>Rp {{ number_format($receivable->remaining_amount, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Status Kelunasan</strong></td>
                <td>:</td>
                <td>
                    @if($receivable->status === 'lunas')
                        <span class="badge bg-success">Lunas</span>
                    @elseif($receivable->status === 'dicicil')
                        <span class="badge bg-warning">Dicicil</span>
                    @else
                        <span class="badge bg-danger">Belum Bayar</span>
                    @endif
                </td>
                <td><strong>Catatan Nota</strong></td>
                <td>:</td>
                <td><small style="color:#666;">{{ $receivable->notes ?? '-' }}</small></td>
            </tr>
        </table>
    </div>

    <h3 style="font-size: 13px; border-bottom: 2px solid #2c3e50; padding-bottom: 5px; margin-top: 25px;">📌 DAFTAR RIWAYAT ANGSURAN MASUK</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="20%">Kode Pembayaran</th>
                <th width="15%">Tanggal Bayar</th>
                <th width="12%">Metode</th>
                <th>Catatan / Keterangan Masuk</th>
                <th width="18%" class="text-end">Nominal Angsuran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($receivable->payments as $index => $pay)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><code>{{ $pay->payment_code }}</code></td>
                <td>{{ date('d-m-Y', strtotime($pay->payment_date)) }}</td>
                <td class="text-center"><span style="font-size: 10px; font-weight: bold;">{{ strtoupper($pay->payment_method) }}</span></td>
                <td style="color: #555;">{{ $pay->notes ?? '-' }}</td>
                <td class="text-end fw-bold" style="color: #0f5132;">Rp {{ number_format($pay->amount_paid, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="color: #888; padding: 15px;">Belum ada catatan pembayaran cicilan yang masuk untuk nota ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer-sign">
        <tr>
            <td>
                <div>Semarang, {{ date('d F Y') }}</div>
                <div>Petugas Kasir / Admin,</div>
                <div class="sign-space">({{ auth()->user()->name ?? 'Administrator' }})</div>
            </td>
        </tr>
    </table>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 300);
        }
    </script>
</body>
</html>