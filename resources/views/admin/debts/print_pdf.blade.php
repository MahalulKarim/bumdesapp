<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Angsuran Utang - {{ $debt->creditor_name }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #333; line-height: 1.4; padding: 20px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .mb-4 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 15px; }
        table, th, td { border: 1px solid #ddd; }
        th { background-color: #f2f2f2; padding: 8px; font-weight: bold; }
        td { padding: 8px; }
        .info-table { border: none; margin-bottom: 25px; }
        .info-table td { border: none; padding: 4px 0; }
        .badge { padding: 3px 6px; font-size: 10px; font-weight: bold; border-radius: 3px; color: #fff; }
        .bg-danger { background-color: #dc3545; }
        .bg-success { background-color: #198754; }
    </style>
</head>
<body>

    <div class="text-center mb-4">
        <h2 style="margin: 0; text-uppercase">Laporan Riwayat Angsuran Utang Pihak Ketiga</h2>
        <small>Dicetak otomatis oleh Sistem Manajemen Keuangan MOKU - Tanggal: {{ date('d/m/Y H:i') }}</small>
    </div>

    <hr style="border: 0; border-top: 2px double #888; margin-bottom: 20px;">

    <table class="info-table">
        <tr>
            <td width="20%"><strong>Pemberi Pinjaman</strong></td>
            <td width="3%">:</td>
            <td>{{ $debt->creditor_name }}</td>
            <td width="20%"><strong>Tanggal Pinjam</strong></td>
            <td width="3%">:</td>
            <td>{{ date('d/m/Y', strtotime($debt->date)) }}</td>
        </tr>
        <tr>
            <td><strong>Total Pokok Utang</strong></td>
            <td>:</td>
            <td>Rp {{ number_format($debt->amount, 0, ',', '.') }}</td>
            <td><strong>Jatuh Tempo</strong></td>
            <td>:</td>
            <td>{{ $debt->due_date ? date('d/m/Y', strtotime($debt->due_date)) : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Total Sudah Dibayar</strong></td>
            <td>:</td>
            <td style="color: green;">Rp {{ number_format($debt->total_paid, 0, ',', '.') }}</td>
            <td><strong>Status Saat Ini</strong></td>
            <td>:</td>
            <td>
                <span class="badge {{ $debt->status == 'Belum Lunas' ? 'bg-danger' : 'bg-success' }}">{{ $debt->status }}</span>
            </td>
        </tr>
        <tr>
            <td><strong>Sisa Sisa Tagihan</strong></td>
            <td>:</td>
            <td style="color: red;" class="fw-bold">Rp {{ number_format($debt->remaining_debt, 0, ',', '.') }}</td>
            <td><strong>Keterangan</strong></td>
            <td>:</td>
            <td>{{ $debt->description ?? '-' }}</td>
        </tr>
    </table>

    <h3>📋 Log Tabel Angsuran Masuk</h3>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Tanggal Pembayaran</th>
                <th width="25%">No. Bukti / Referensi</th>
                <th>Keterangan / Catatan</th>
                <th width="20%" class="text-right">Nominal Angsuran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($debt->installments as $key => $ins)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td class="text-center">{{ date('d/m/Y', strtotime($ins->payment_date)) }}</td>
                    <td><code>{{ $ins->reference_proof ?? '-' }}</code></td>
                    <td>{{ $ins->note ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($ins->amount_paid, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: #777; padding: 20px;">Belum ada catatan angsuran pembayaran yang dimasukkan.</td>
                </tr>
            @endforelse
            <tr style="background-color: #f9f9f9; font-weight: bold;">
                <td colspan="4" class="text-right">TOTAL TERBAYAR:</td>
                <td class="text-right" style="color: green;">Rp {{ number_format($debt->total_paid, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>