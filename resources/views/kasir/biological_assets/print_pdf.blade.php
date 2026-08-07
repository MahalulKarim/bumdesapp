<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aset Bioligis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { font-size: 12px; color: #000; }</style>
</head>
<body class="p-4" onload="window.print()">
    <div class="text-center mb-4 border-bottom pb-2">
        <h4 class="fw-bold mb-1">{{ $globalProfile->instansi_name }}</h4>
        <h6 class="text-uppercase mb-0">Laporan Posisi Saldo & Aset Bioligis</h6>
        @if($startDate && $endDate) <small>Periode Opname: {{ date('d/m/Y', strtotime($startDate)) }} s/d {{ date('d/m/Y', strtotime($endDate)) }}</small> @endif
    </div>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th width="5%">No</th>
                <th>Kode</th>
                <th>Tanggal Catat</th>
                <th>Nama Komponen Aset Bioligis</th>
                <th>Jumlah (Awal)</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Keterangan Rekaman</th>
                <th>Oleh</th>
                <th class="text-end">Nilai Nominal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($assets as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ date('d-m-Y', strtotime($item->tanggal_masuk)) }}</td>
                <td class="fw-bold text-success">{{ $item->nama_asset}}</td>
                <td class="fw-bold text-success">{{ $item->jumlah_awal}}</td>
                <td class="fw-bold text-success">{{ $item->satuan}}</td>
                <td class="text-end fw-bold">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td>{{ $item->user->name ?? 'Admin' }}</td>
                <td class="text-end fw-bold">Rp {{ number_format($item->jumlah_awal*$item->harga_satuan, 0, ',', '.') }}</td>
            </tr>
            @php $total += ($item->jumlah_awal*$item->harga_satuan); @endphp
            @endforeach
            <tr class="fw-bold table-secondary">
                <td colspan="9" class="text-end">TOTAL ASET BIOLOGIS:</td>
                <td class="text-end text-success">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>