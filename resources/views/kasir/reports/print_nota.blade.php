<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota #{{ $transaction->invoice_code }}</title>
    <style>
        /* Pengaturan Kertas Kasir Thermal */
        @page {
            size: auto;
            margin: 0mm;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            padding: 10px;
            width: 280px; /* Cocok untuk printer thermal 58mm & 80mm */
            margin: 0 auto;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .clear { clear: both; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        table td { padding: 2px 0; vertical-align: top; }
    </style>
</head>
<body>

    <!-- Header Toko -->
    <div class="text-center">
        <strong style="font-size: 14px;">{{ $globalProfile->instansi_name }}</strong><br>
        <span>{{ $globalProfile->instansi_address }}</span><br>
        <span>Telp: {{ $globalProfile->instansi_phone }}</span>
    </div>

    <div class="line"></div>

    <!-- Info Transaksi -->
    <table>
        <tr>
            <td>Nota: {{ $transaction->invoice_code }}</td>
            <td class="text-right">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir: {{ auth()->user()->name ?? 'Admin' }}</td>
            <td class="text-right">
                {{ $transaction->member ? 'Plg: ' . $transaction->member->name : 'Plg: Umum' }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <!-- Detail Item Belanja -->
    <table>
        @foreach($transaction->details as $detail)
        <tr>
            <td colspan="3">{{ $detail->product->name }}</td>
        </tr>
        <tr>
            <td style="width: 40%;">{{ $detail->qty }} x {{ number_format($detail->price_at_transaction, 0, ',', '.') }}</td>
            <td style="width: 10%;" class="text-center">
                {{ $detail->price_type === 'grosir' ? '(G)' : '' }}
            </td>
            <td style="width: 50%;" class="text-right">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <!-- Totalan Pembayaran -->
    <table>
        <tr>
            <td>Subtotal</td>
            <td class="text-right">{{ number_format($transaction->total_price, 0, ',', '.') }}</td>
        </tr>
        @if($transaction->discount_amount > 0)
        <tr>
            <td>Diskon</td>
            <td class="text-right">-{{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr>
            <td><strong>Grand Total</strong></td>
            <td class="text-right"><strong>{{ number_format($transaction->grand_total, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="text-right">{{ number_format($transaction->pay_amount, 0, ',', '.') }}</td>
        </tr>
        
        @if($transaction->payment_status === 'kredit')
            <tr>
                <td><strong style="color: red;">Sisa Utang</strong></td>
                <td class="text-right"><strong>{{ number_format($transaction->debt_amount, 0, ',', '.') }}</strong></td>
            </tr>
        @else
            <tr>
                <td>Kembali</td>
                <td class="text-right">{{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
            </tr>
        @endif

        @if($transaction->points_earned > 0)
        <tr>
            <td colspan="2" style="font-size: 11px; font-style: italic; padding-top: 5px;">
                *Anda mendapatkan +{{ $transaction->points_earned }} poin member.
            </td>
        </tr>
        @endif
    </table>

    <div class="line"></div>

    <!-- Footer Nota -->
    <div class="text-center" style="margin-top: 10px;">
        <span>Terima Kasih Atas Kunjungan Anda</span><br>
        <span>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</span>
    </div>

    <!-- SCRIPT AUTO PRINT & AUTO CLOSE -->
    <script>
        window.print();

        // Ketika dialog print selesai (di-klik Print atau Cancel), tab otomatis menutup diri
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>