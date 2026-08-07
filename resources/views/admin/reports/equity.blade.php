@extends('admin.layouts.app')
@php
    $title = 'Laporan Posisi Modal';
@endphp
@section('content')
@include('admin.layouts.component.alerts')
<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-uppercase mb-0">📊 LAPORAN KONSOLIDASI EKUITAS (NERACA MODAL BERSIH)</h5>
            <small class="text-muted">Integrasi multi-tabel: Transaksi Kasir, Inventaris Aset Tetap Terdepresiasi, & Nilai Riil Kuantitas Aset Biologis</small>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body bg-light p-3">
            <form action="{{ route('admin.reports.equity.index') }}" method="GET" class="row g-2 align-items-end small">
                <div class="col-md-4">
                    <label class="fw-bold text-secondary mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-secondary mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                </div>
                <div class="col-md-4 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-dark flex-fill fw-bold">🔍 Hitung Neraca</button>
                    @if($startDate || $endDate)
                        <a href="{{ route('admin.reports.equity.index') }}" class="btn btn-sm btn-outline-secondary">🔄 Reset</a>
                    @endif
                </div>
            </form>
            <div class="d-flex gap-1 pt-3">
                <a href="{{ route('admin.reports.equity.exportExcel', request()->all()) }}" class="btn btn-sm btn-success fw-bold d-inline-flex align-items-center gap-1">
                    📄 Export Excel
                </a>
                <a href="{{ route('admin.reports.equity.exportPdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger fw-bold d-inline-flex align-items-center gap-1">
                    📕 Cetak PDF
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3">
<div class="col-lg-8">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white fw-bold py-2 small">
            Laporan Estimasi Posisi Keuangan & Ekuitas Bersih BUMDES
        </div>
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0 small">
                <tbody>
                    <tr class="table-secondary fw-bold">
                        <td colspan="2">A. KOMPONEN ASET (KEKAYAAN BUMDES)</td>
                    </tr>
                    <tr>
                        <td class="ps-3 fw-bold text-success">
                            ➕ Kas & Sisa Saldo Bank Berjalan (`CurrentAsset`)
                        </td>
                        <td class="text-end text-success fw-bold" width="30%">Rp {{ number_format($totalCurrentAssets, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="ps-3 fw-bold text-success">
                            ➕ Riwayat Aliran Kas Masuk Bersih dari Operasional
                            <br><small class="text-muted fw-normal ps-0">Total Modal (Capital): Rp {{ number_format($totalCapital, 0, ',', '.') }} | Penjualan POS & Piutang: Rp {{ number_format($totalSales, 0, ',', '.') }} | Pemasukan Lain: Rp {{ number_format($totalOtherIncomes, 0, ',', '.') }}</small>
                        </td>
                        <td class="text-end text-success fw-bold">Rp {{ number_format(($totalCapital + $totalSales + $totalOtherIncomes), 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="ps-3 fw-bold text-success">
                            ➕ Nilai Riil Sisa Stok Aset Biologis Aktif (`BiologicalAsset`)
                            <br><small class="text-muted fw-normal ps-0">Dihitung otomatis dari kuantitas hidup (*current_quantity*) setelah dikurangi mutasi mortalitas</small>
                        </td>
                        <td class="text-end text-success fw-bold">Rp {{ number_format($totalBiologisAsset, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="ps-3 fw-bold text-success">
                            ➕ Nilai Buku Bersih Aset Tetap Berjalan (`FixedAsset`)
                            <br><small class="text-muted fw-normal ps-0">Sudah terpotong otomatis oleh nilai akumulasi penyusutan bulanan</small>
                        </td>
                        <td class="text-end text-success fw-bold">Rp {{ number_format($totalFixedAssets, 0, ',', '.') }}</td>
                    </tr>

                    <tr class="table-secondary fw-bold">
                        <td colspan="2">B. KEWAJIBAN & ALIRAN KAS KELUAR (PENGURANG)</td>
                    </tr>
                    <tr>
                        <td class="ps-3 fw-bold text-danger">
                            ➖ Penarikan Modal Pemilik (Tabel Prive)
                        </td>
                        <td class="text-end text-danger fw-bold">Rp {{ number_format($totalPrive, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="ps-3 fw-bold text-danger">
                            ➖ Realisasi Kas Keluar (Belanja Stok & Biaya Operasional)
                            <br><small class="text-muted fw-normal ps-0">Restock Supplier & Utang Dagang: Rp {{ number_format($totalPurchases, 0, ',', '.') }} | Beban Lain (`OtherExpense`): Rp {{ number_format($totalOtherExpenses, 0, ',', '.') }}</small>
                        </td>
                        <td class="text-end text-danger fw-bold">Rp {{ number_format(($totalPurchases + $totalOtherExpenses), 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="ps-3 fw-bold text-danger">
                            ➖ Sisa Kewajiban Utang Pihak Ketiga Non-Supplier (`ThirdPartyDebt`)
                        </td>
                        <td class="text-end text-danger fw-bold">Rp {{ number_format($totalDebts, 0, ',', '.') }}</td>
                    </tr>

                    <tr class="bg-dark text-white fw-bold" style="font-size: 14px;">
                        <td class="bg-dark text-white fw-bold">ESTIMASI EKUITAS / MODAL BERSIH AKTUAL BUMDES</td>
                        <td class="text-end bg-dark text-white text-warning fw-bold">Rp {{ number_format($modalAkhirBumdes, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="col-lg-4">
    <div class="card border-0 shadow-sm bg-dark text-white p-4 h-100 d-flex flex-column justify-content-center text-center">
        <h6 class="text-uppercase text-muted fw-bold small mb-2">Nilai Ekuitas Bersih</h6>
        <h2 class="fw-bold text-warning mb-3">Rp {{ number_format($modalAkhirBumdes, 0, ',', '.') }}</h2>
        <hr class="border-secondary my-3">
        <p class="small text-muted mb-0" style="text-align: justify; text-justify: inter-word;">
            Kalkulasi di atas menggunakan pendekatan <strong>Persamaan Dasar Akuntansi</strong> (Total Kekayaan Aset dikurangi Sisa Kewajiban Utang BUMDES). Komponen nilai mencakup posisi saldo kas riil (Cash Basis) digabungkan dengan nilai sisa objek hidup pertanian/peternakan (Aset Biologis) serta nilai buku ekonomis inventaris alat (Aset Tetap).
        </p>
    </div>
</div>
    </div>
</div>
@endsection