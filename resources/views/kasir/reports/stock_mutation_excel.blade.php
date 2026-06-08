<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <h3>LAPORAN KARTU STOK AUDIT MUTASI BARANG</h3>
    <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i:s') }}</p>

    <table border="1">
        <thead>
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <th>No</th>
                <th>Tanggal & Waktu</th>
                <th>Nama Produk</th>
                <th>SKU</th>
                <th>Kategori</th>
                <th>Tipe Mutasi</th>
                <th>Masuk (+)</th>
                <th>Keluar (-)</th>
                <th>Sisa Stok Akhir</th>
                <th>HPP Mutasi (Rp)</th>
                <th>Kode Referensi</th>
                <th>Keterangan / Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mutations as $index => $mut)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $mut->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $mut->product->name ?? 'Produk Dihapus' }}</td>
                    <td>'{{ $mut->product->sku ?? '-' }}</td> <td>{{ $mut->product->category->name ?? 'Tanpa Kategori' }}</td>
                    <td>{{ strtoupper($mut->type) }}</td>
                    <td>{{ $mut->qty_in }}</td>
                    <td>{{ $mut->qty_out }}</td>
                    <td>{{ $mut->stock_snapshot }}</td>
                    <td>{{ $mut->cost_price }}</td>
                    <td>{{ $mut->reference_reference }}</td>
                    <td>{{ $mut->notes }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>