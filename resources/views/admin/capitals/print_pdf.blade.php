<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Modal Awal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-size: 12px; color: #000; background: #fff; }
        .table-dark { background-color: #343a40 !important; color: #fff !important; }
    </style>
</head>
<body class="p-4">

    <div class="text-center mb-4 border-bottom pb-3">
        <h4 class="fw-bold mb-0">{{ $globalProfile->instansi_name }}</h4>
        <p class="mb-0 text-muted">Laporan Rekapitulasi Aliran Masuk Modal Awal (Ekuitas)</p>
        @if(request('start_date') && request('end_date'))
            <small class="fw-bold">Periode: {{ date('d/m/Y', strtotime(request('start_date'))) }} s/d {{ date('d/m/Y', strtotime(request('end_date'))) }}</small>
        @endif
    </div>

    <div class="p-3 border-start border-dark border-4 bg-light mb-3">
        <small class="text-muted text-uppercase fw-bold d-block">Total Akumulasi Modal Dasar</small>
        <h4 class="fw-bold mb-0">Rp {{ number_format($totalCapital, 0, ',', '.') }}</h4>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="15%">Kode Reg</th>
                <th>Asal Sumber Modal</th>
                <th width="15%">Tanggal</th>
                <th class="text-end" width="20%">Jumlah Modal</th>
                <th width="15%">Pencatat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($capitals as $index => $c)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><code>{{ $c->capital_code }}</code></td>
                <td class="fw-semibold">{{ $c->source }}</td>
                <td>{{ date('d-m-Y', strtotime($c->date)) }}</td>
                <td class="text-end fw-bold">Rp {{ number_format($c->amount, 0, ',', '.') }}</td>
                <td>{{ $c->user->name ?? 'Admin' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.addEventListener('DOMContentLoaded', function() {
            window.print();
        });
    </script>
</body>
</html>