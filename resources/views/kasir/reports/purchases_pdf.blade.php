<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembelian - {{ date('d-m-Y') }}</title>
    <style>
        body { font-family: 'Poppins', sans-serif; font-size: 12px; color: #333; }
        
        /* Header Laporan */
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #2E7D32; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #2E7D32; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 10px; color: #666; }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #2E7D32; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: center; }
        td { border: 1px solid #ddd; padding: 6px; }
        
        /* Baris Zebra */
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        /* Summary */
        .summary-table { width: 300px; margin-left: auto; margin-top: 15px; }
        .summary-table td { padding: 5px; border: none; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; border-top: 2px solid #2E7D32; }

        @media print {
            .no-print { display: none; }
            @page { size: landscape; margin: 1cm; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Rekapitulasi Pembelian</h2>
        <p>Periode: {{ $startDate->format('d-m-Y') }} s/d {{ $endDate->format('d-m-Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>No. Faktur</th>
                <th>Supplier</th>
                <th>Petugas</th>
                <th>Status</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Utang</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchases as $index => $p)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">{{ $p->created_at->format('d-m-Y H:i') }}</td>
                <td style="text-align: center;">{{ $p->purchase_code ?? $p->invoice_number ?? '-' }}</td>
                <td>{{ $p->supplier_name ?? 'Supplier Umum' }}</td>
                <td>{{ $p->user->name ?? '-' }}</td>
                <td style="text-align: center;">{{ strtoupper($p->payment_status) }}</td>
                <td style="text-align: right;">{{ number_format($p->total_amount, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($p->pay_amount, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($p->debt_amount, 0, ',', '.') }}</td>
                
            </tr>
          
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data ditemukan.</td>
            </tr>
            @endforelse
            
        </tbody>
        <tfoot>
            <tr style="background-color: #e8f5e9; font-weight: bold;">
                <td colspan="6" style="text-align: right;">TOTAL KESELURUHAN:</td>
                <td style="text-align: right;">{{ number_format($purchases->sum('total_amount'), 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($purchases->sum('pay_amount'), 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($purchases->sum('debt_amount'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- <table class="summary-table">
        <tr>
            <td>Total Nilai Pembelian (Bruto)</td>
            <td class="text-right">Rp {{ number_format($purchases->sum('total_amount'), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Sudah Dibayar (Cash Out)</td>
            <td class="text-right">Rp {{ number_format($purchases->sum('pay_amount'), 0, ',', '.') }}</td>
        </tr>
        <tr class="total-row" style="border-top: 2px solid #d32f2f; color: #d32f2f;">
            <td>Sisa Hutang (Kewajiban)</td>
            <td class="text-right">Rp {{ number_format($purchases->sum('debt_amount'), 0, ',', '.') }}</td>
        </tr>
    </table> --}}

    <div style="margin-top: 30px; text-align: right;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #2E7D32; color: white; border: none; border-radius: 5px;">
            🖨️ Cetak PDF / Print
        </button>
    </div>

    <script>
        // Opsional: Otomatis munculkan dialog print saat halaman dimuat
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>