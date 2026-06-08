<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"{{ $globalProfile->instansi_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { font-size: 12px; background: #fff; color: #000; }</style>
</head>
<body class="p-4" onload="window.print()">
    <div class="text-center mb-4 border-bottom pb-2">
        <h4 class="fw-bold mb-0">{{ $globalProfile->instansi_name }}</h4>
        <p class="mb-0 text-muted">Laporan Pencatatan Penarikan Modal (Prive)</p>
        @if(request('start_date') && request('end_date'))
            <small class="fw-bold">Periode: {{ date('d/m/Y', strtotime(request('start_date'))) }} s/d {{ date('d/m/Y', strtotime(request('end_date'))) }}</small>
        @endif
    </div>

    <div class="p-3 border-start border-danger border-4 bg-light mb-3">
        <small class="text-muted text-uppercase fw-bold d-block">Total Akumulasi Prive</small>
        <h4 class="fw-bold text-danger mb-0">Rp {{ number_format($totalPrive, 0, ',', '.') }}</h4>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th class="text-center" width="5%">No</th>
                <th>Kode Prive</th>
                <th>Keperluan / Penarik</th>
                <th>Tanggal</th>
                <th class="text-end">Jumlah Dana</th>
                <th>Pencatat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prives as $index => $p)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><code>{{ $p->prive_code }}</code></td>
                <td class="fw-semibold">{{ $p->destination }}</td>
                <td>{{ date('d-m-Y', strtotime($p->date)) }}</td>
                <td class="text-end fw-bold text-danger">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                <td>{{ $p->user->name ?? 'Admin' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>