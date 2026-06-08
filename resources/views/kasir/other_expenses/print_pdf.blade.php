<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengeluaran Operasional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { font-size: 12px; color: #000; }</style>
</head>
<body class="p-4" onload="window.print()">
    <div class="text-center mb-4 border-bottom pb-2">
        <h4 class="fw-bold mb-1">{{ $globalProfile->instansi_name }}</h4>
        <h6 class="text-uppercase mb-0">Laporan Rincian Biaya Operasional & Pengeluaran Lain</h6>
        @if($startDate && $endDate)
            <small>Periode: {{ date('d/m/Y', strtotime($startDate)) }} s/d {{ date('d/m/Y', strtotime($endDate)) }}</small>
        @endif
    </div>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th>Nama Biaya / Pengeluaran</th>
                <th>Keterangan</th>
                <th width="15%">Oleh</th>
                <th width="18%" class="text-end">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($expenses as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                <td class="fw-bold">{{ $item->title }}</td>
                <td>{{ $item->description ?? '-' }}</td>
                <td>{{ $item->user->name ?? 'Sistem' }}</td>
                <td class="text-end text-danger">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
            </tr>
            @php $total += $item->amount; @endphp
            @endforeach
            <tr class="fw-bold table-secondary">
                <td colspan="5" class="text-end">TOTAL OPERASIONAL KELUAR:</td>
                <td class="text-end text-danger">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>