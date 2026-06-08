<table border="1">
    <tr>
        <td colspan="8" style="font-size: 14px; font-weight: bold;">LAPORAN REKAPITULASI PENJUALAN BARANG</td>
    </tr>
    <tr>
        <td colspan="8">Periode: {{ $startDate->format('d/m/Y') }} s/d {{ $endDate->format('d/m/Y') }}</td>
    </tr>
    <tr><td></td></tr>
    <thead style="background-color: #2c3e50; color: #ffffff; font-weight: bold;">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>No. Invoice</th>
            <th>Nama Pelanggan</th>
            <th>Status Pembayaran</th>
            <th>Grand Total Belanja (Rp)</th>
            <th>Uang Tunai Masuk (Rp)</th>
            <th>Sisa Piutang (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @php $tTotal = 0; $tPaid = 0; $tDebt = 0; @endphp
        @foreach($sales as $index => $sale)
        <tr>
            <td align="center">{{ $index + 1 }}</td>
            <td align="center">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $sale->purchase_code ?? $sale->invoice_number ?? $sale->sale_code }}</td>
            <td>{{ $sale->member->name ?? 'Pelanggan Umum' }}</td>
            <td align="center">{{ strtoupper($sale->payment_status) }}</td>
            <td align="right">{{ $sale->total_amount }}</td>
            <td align="right">{{ $sale->pay_amount }}</td>
            <td align="right">{{ $sale->debt_amount }}</td>
        </tr>
        @php 
            $tTotal += $sale->total_amount; 
            $tPaid += $sale->pay_amount; 
            $tDebt += $sale->debt_amount; 
        @endphp
        @endforeach
        <tr style="background-color: #f1f3f5; font-weight: bold;">
            <td colspan="5" align="center">TOTAL SUMMARY AKHIR</td>
            <td align="right">{{ $tTotal }}</td>
            <td align="right">{{ $tPaid }}</td>
            <td align="right">{{ $tDebt }}</td>
        </tr>
    </tbody>
</table>