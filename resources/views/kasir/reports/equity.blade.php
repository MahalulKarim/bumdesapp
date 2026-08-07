@extends('kasir.layouts.app')
@php
    $title='Laporan Posisi Modal'
@endphp
@section('content')
@include('kasir.layouts.component.alerts')
<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-uppercase mb-0">📊 LAPORAN KONSOLIDASI EKUITAS (NERACA MODAL BERSIH)</h5>
            <small class="text-muted">Integrasi multi-tabel: Transaksi Kasir, Inventaris Aset, dan Pembayaran Piutang/Utang Dagang</small>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body bg-light p-3">
            <form action="{{ route('kasir.reports.equity.index') }}" method="GET" class="row g-2 align-items-end small">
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
                        <a href="{{ route('kasir.reports.equity.index') }}" class="btn btn-sm btn-outline-secondary">🔄 Reset</a>
                    @endif
                </div>
            </form>
            <div class="d-flex gap-1 pt-3">
            <a href="{{ route('kasir.reports.equity.exportExcel', request()->all()) }}" class="btn btn-sm btn-success fw-bold d-inline-flex align-items-center gap-1">
                📄 Export Excel
            </a>
            <a href="{{ route('kasir.reports.equity.exportPdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger fw-bold d-inline-flex align-items-center gap-1">
                📕 Cetak PDF
            </a>
        </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white fw-bold py-2 small">
                    Rincian Aliran Dana Riil Antar Tabel Database
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped align-middle mb-0 small">
                        <tbody>
                            <tr class="table-secondary fw-bold">
                                <td>1. SUNTIKAN MODAL INVESTASI (Tabel Capital)</td>
                                <td class="text-end" width="30%">Rp {{ number_format($totalCapital, 0, ',', '.') }}</td>
                            </tr>
                            
                            <tr>
                                <td class="text-success fw-bold">
                                    ➕ Arus Masuk Penjualan Toko Aktual (`Transactions` + `Receivables`) <br>
                                    <small class="text-muted fw-normal">Uang Tunai/DP Kasir: Rp {{ number_format($totalInitialPay, 0, ',', '.') }} | Cicilan Piutang Masuk: Rp {{ number_format($totalReceivedCredit, 0, ',', '.') }}</small>
                                </td>
                                <td class="text-end text-success fw-bold">Rp {{ number_format($totalSales, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-success fw-bold">➕ Pemasukan Lain-Lain Bersih (`OtherIncome`)</td>
                                <td class="text-end text-success fw-bold">Rp {{ number_format($totalOtherIncomes, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-success fw-bold">➕ Nilai Saldo Kas & Rekening Bank Berjalan (`CurrentAsset`)</td>
                                <td class="text-end text-success fw-bold">Rp {{ number_format($totalCurrentAssets, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-success fw-bold">➕ Nilai Buku Kapitalisasi Aset Tetap (`FixedAsset`)</td>
                                <td class="text-end text-success fw-bold">Rp {{ number_format($totalFixedAssets, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                 <tr class="table-danger fw-bold">
                                <td>2. PENARIKAN MODAL (Tabel Prive)</td>
                                <td class="text-end" width="30%">Rp {{ number_format($totalPrive, 0, ',', '.') }}</td>
                            </tr>
                            </tr>
                            <tr>
                                <td class="text-danger fw-bold">
                                    ➖ Arus Keluar Belanja/Restock Barang (`Purchases` + `Payables`) <br>
                                    <small class="text-muted fw-normal">Bayar Nota Awal: Rp {{ number_format($totalInitialCost, 0, ',', '.') }} | Cicilan Utang Dagang: Rp {{ number_format($totalPaidDebt, 0, ',', '.') }}</small>
                                </td>
                                <td class="text-end text-danger fw-bold">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-danger fw-bold">➖ Pengeluaran Operasional / Biaya Lain (`OtherExpense`)</td>
                                <td class="text-end text-danger fw-bold">Rp {{ number_format($totalOtherExpenses, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-danger fw-bold">➖ Beban Pinjaman / Utang Pihak Ketiga Non-Supplier (`ThirdPartyDebt`)</td>
                                <td class="text-end text-danger fw-bold">Rp {{ number_format($totalDebts, 0, ',', '.') }}</td>
                            </tr>

                            <tr class="bg-dark text-white fw-bold" style="font-size: 14px;">
                                <td class="bg-dark text-white">ESTIMASI EKUITAS / MODAL BERSIH AKTUAL</td>
                                <td class="text-end bg-dark text-white text-warning">Rp {{ number_format($modalAkhirBumdes, 0, ',', '.') }}</td>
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
                <p class="small text-muted mb-0">
                    Kalkulasi di atas dihitung berdasarkan realisasi uang riil yang berpindah tangan (*Cash Basis* untuk retail dagang) dikombinasikan dengan kepemilikan nilai aset lancar dan aset tetap.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection