<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan_Ekuitas_Bumdes_{{ $endDate ?? date('Ymd') }}.pdf</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333333;
            line-height: 1.4;
            margin: 0;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #343a40;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #212529;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #6c757d;
        }
        .periode {
            margin-top: 5px;
            font-weight: bold;
            color: #495057;
            font-size: 12px;
        }
        .table-report {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table-report th {
            background-color: #343a40;
            color: #ffffff;
            text-align: left;
            padding: 10px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        .table-report td {
            padding: 9px 10px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: top;
        }
        .text-end {
            text-align: right;
        }
        .fw-bold {
            font-weight: bold;
        }
        .text-success {
            color: #198754;
        }
        .text-danger {
            color: #dc3545;
        }
        .text-muted {
            color: #6c757d;
            font-size: 10px;
            display: block;
            margin-top: 2px;
        }
        .bg-group {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .bg-final {
            background-color: #212529 !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: bold;
        }
        .bg-final td {
            border: none !important;
            padding: 12px 10px;
        }
        .text-warning-pdf {
            color: #ffc107;
        }
        /* Tanda Tangan Pembukuan */
        .footer-sign {
            margin-top: 50px;
            width: 100%;
            page-break-inside: avoid;
        }
        .footer-sign table {
            width: 100%;
        }
        .footer-sign td {
            width: 50%;
            text-align: center;
            font-size: 12px;
        }
        .space-sign {
            height: 70px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN KONSOLIDASI PERUBAHAN MODAL</h2>
        <h2>{{ $globalProfile->instansi_name }}</h2>
        <p class="periode">
            @if($startDate && $endDate)
                Periode Pemantauan: {{ date('d F Y', strtotime($startDate)) }} s/d {{ date('d F Y', strtotime($endDate)) }}
            @else
                Periode Pemantauan: Semua Riwayat Data Finansial Aktual
            @endif
        </p>
        <p style="margin-top: 3px;">Sistem Integrasi Basis Data Multi-Modul (E-POS & Neraca Saldo)</p>
    </div>

    <table class="table-report">
        <thead>
            <tr>
                <th>Komponen Elemen Ekuitas / Aliran Kas</th>
                <th class="text-end" width="30%">Nilai Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="bg-group">
                <td>1. TOTAL INVESTASI MODAL UTAMA (Tabel Capital)</td>
                <td class="text-end">Rp {{ number_format($totalCapital, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td class="fw-bold text-success">
                    ➕ Pendapatan Penjualan Toko Riil (Uang Masuk POS)
                    <span class="text-muted">Realisasi Kasir Langsung: Rp {{ number_format($totalSales - $totalReceivedCredit, 0, ',', '.') }} | Pelunasan Piutang Dagang: Rp {{ number_format($totalReceivedCredit, 0, ',', '.') }}</span>
                </td>
                <td class="text-end text-success fw-bold">Rp {{ number_format($totalSales, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="fw-bold text-success">➕ Total Pemasukan Bersih Lain-lain (`OtherIncome`)</td>
                <td class="text-end text-success fw-bold">Rp {{ number_format($totalOtherIncomes, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="fw-bold text-success">➕ Posisi Saldo Kas & Rekening Bank Aktif (`CurrentAsset`)</td>
                <td class="text-end text-success fw-bold">Rp {{ number_format($totalCurrentAssets, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="fw-bold text-success">➕ Nilai Buku Inventaris & Aset Tetap (`FixedAsset`)</td>
                <td class="text-end text-success fw-bold">Rp {{ number_format($totalFixedAssets, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td class="fw-bold text-danger">
                    ➖ Pengeluaran Belanja Supply / Stok Toko (HPP)
                    <span class="text-muted">Realisasi DP/Nota Awal: Rp {{ number_format($totalPurchases - $totalPaidDebt, 0, ',', '.') }} | Cicilan Utang Supplier: Rp {{ number_format($totalPaidDebt, 0, ',', '.') }}</span>
                </td>
                <td class="text-end text-danger fw-bold">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="fw-bold text-danger">➖ Beban Biaya Operasional / Umum (`OtherExpense`)</td>
                <td class="text-end text-danger fw-bold">Rp {{ number_format($totalOtherExpenses, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="fw-bold text-danger">➖ Liabilitas Kewajiban Utang Pihak Ketiga Belum Lunas</td>
                <td class="text-end text-danger fw-bold">Rp {{ number_format($totalDebts, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="fw-bold text-danger">➖ Penarikan Dana Konsumsi Pribadi Pemilik (`Prive`)</td>
                <td class="text-end text-danger fw-bold">Rp {{ number_format($totalPrive, 0, ',', '.') }}</td>
            </tr>

            <tr class="bg-final">
                <td class="fw-bold">TOTAL ESTIMASI POSISI MODAL AKHIR BERSIH (EKUITAS AKTUAL)</td>
                <td class="text-end text-warning-pdf fw-bold">Rp {{ number_format($modalAkhirBumdes, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer-sign">
        <table>
            <tr>
                <td>
                    <p>Mengetahui,</p>
                    <p class="fw-bold" style="margin-top: 5px;">Ketua {{ $globalProfile->instansi_name }}</p>
                    <div class="space-sign"></div>
                    <p>............................................</p>
                </td>
                <td>
                    <p>{{ $globalProfile->address }}, {{ date('d F Y') }}</p>
                    <p class="fw-bold" style="margin-top: 5px;">Bendahara Pembukuan</p>
                    <div class="space-sign"></div>
                    <p>............................................</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>