<!DOCTYPE html>
<html>
<head>
    <title>Rekap_Penjualan_PDF</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; line-height: 1.4; }
        .header-title { font-size: 16px; font-weight: bold; margin-bottom: 2px; text-transform: uppercase; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-data th { background-color: #1f4e78; color: white; padding: 6px; font-weight: bold; border: 1px solid #ddd; }
        .table-data td { padding: 6px; border: 1px solid #ddd; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bg-summary { background-color: #d9e1f2; font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header-title">{{ $globalProfile->instansi_name }} - Laporan Omset Penjualan</div>
    <div>Rentang Filter Tanggal: <strong>{{ $startDate->format('d-m-Y') }}</strong> s/d <strong>{{ $endDate->format('d-m-Y') }}</strong></div>
    <hr style="border: 1px solid #222; margin-top: 8px;">

    <table class="table-data">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="15%">Tanggal</th>
                <th>No. Faktur</th>
                <th>Pelanggan / Member</th>
                <th>Kasir</th>
                <th width="10%">Status</th>
                <th class="text-right">Total (Rp)</th>
                <th class="text-right">Terbayar (Rp)</th>
                <th class="text-right">Piutang (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $gTotal=0; $gPaid=0; $gDebt=0; @endphp
            @foreach($sales as $i => $sale)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ $sale->created_at->format('d-m-Y H:i') }}</td>
                <td class="text-center"><code>{{ $sale->purchase_code ?? $sale->invoice_code ?? $sale->sale_code }}</code></td>
                <td>{{ $sale->member->name ?? 'Pelanggan Umum' }}</td>
                <td>{{ $sale->user->name ?? '-' ?? '-' }}</td>
                <td class="text-center">{{ strtoupper($sale->payment_status) }}</td>
                <td class="text-right">{{ number_format($sale->total_price, 0, ',', '.') }}</td>
                <td class="text-right" style="color: green;">{{ number_format($sale->pay_amount, 0, ',', '.') }}</td>
                <td class="text-right" style="color: red;">{{ number_format($sale->debt_amount, 0, ',', '.') }}</td>
            </tr>
            @php $gTotal+=$sale->total_price; $gPaid+=$sale->pay_amount; $gDebt+=$sale->debt_amount; @endphp
            @endforeach
            <tr class="bg-summary">
                <td colspan="6" class="text-center">TOTAL RESUME OMSET</td>
                <td class="text-right">Rp {{ number_format($gTotal, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($gPaid, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($gDebt, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>