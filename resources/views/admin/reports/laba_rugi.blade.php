@extends('admin.layouts.app')
@php
    $title = 'Laporan Laba Rugi';
@endphp
@section('content')
@include('admin.layouts.component.alerts')
<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-uppercase mb-0">📊 LAPORAN LABA RUGI</h5>
            {{-- <small class="text-muted">Integrasi multi-tabel: Transaksi Kasir, Inventaris Aset Tetap Terdepresiasi, & Nilai Riil Kuantitas Aset Biologis</small> --}}
        </div>
    </div>
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.labarugi.index') }}" method="GET" >
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mx-sm-3 mb-2">
                                <label for="start_date" class="mr-2 font-weight-bold">Dari Tanggal:</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $tanggalAwal }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mx-sm-3 mb-2">
                                <label for="end_date" class="mr-2 font-weight-bold">Sampai Tanggal:</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $tanggalAkhir }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <button type="submit" class="btn btn-primary  mx-sm-3 mb-2">Filter Laporan</button>
                            <a href="{{ route('admin.labarugi.pdf', ['tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir]) }}" class="btn btn-danger  mx-sm-3 mb-2" target="_blank">
                                📄 Download PDF
                            </a>
                            <a href="{{ route('admin.labarugi.excel', ['tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir]) }}" class="btn btn-success  mx-sm-3 mb-2">
                                📊 Download Excel
                            </a>
                        </div>
                        </div>
                </div>
            </form>
        </div>
    </div>

<h4 class="text-center text-muted mb-4">
    Periode: {{ date('d F Y', strtotime($tanggalAwal)) }} s/d {{ date('d F Y', strtotime($tanggalAkhir)) }}
</h4>
<div class="container mt-5">
    <h3 class="text-center font-weight-bold">LAPORAN LABA RUGI</h3>
    <hr>
@php 
    // Inisialisasi variabel akumulasi kas
    $totalPendapatanUsaha = 0;
    $totalIncomeOther = 0;
    $totalHppProduk = 0;
    $totalExpenseOther = 0;
    $totalHutangPihakKetiga = 0;
@endphp

<table class="table table-bordered table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th colspan="2" class="text-center">URAIAN</th>
            <th class="text-end" style="width: 25%;">JUMLAH (Rp)</th>
            <th class="text-end" style="width: 25%;">SUBTOTAL (Rp)</th>
        </tr>
    </thead>
    <tbody>
        
        <tr class="table-light fw-bold text-primary fs-6">
            <td>I</td>
            <td colspan="3">PENDAPATAN USAHA</td>
        </tr>
        
        @php $noProdIn = 1; @endphp
        @forelse($produkLabaRugi as $namaProduk => $data)
            @php $totalPendapatanUsaha += $data['masuk']; @endphp
            <tr>
                <td class="text-center text-muted" style="width: 5%;">{{ $noProdIn++ }}</td>
                <td class="ps-4">Penjualan {{ $namaProduk }}</td>
                <td class="text-end text-success">Rp {{ number_format($data['masuk'], 0, ',', '.') }}</td>
                <td></td>
            </tr>
        @empty
            <tr>
                <td class="text-center text-muted">-</td>
                <td class="ps-4 text-muted">Tidak ada penjualan produk</td>
                <td class="text-end text-muted">Rp 0</td>
                <td></td>
            </tr>
        @endforelse

        @foreach($detailIncomeOther as $namaInc => $amountInc)
            @php $totalIncomeOther += $amountInc; @endphp
            <tr>
                <td class="text-center text-muted">-</td>
                <td class="ps-4">{{ $namaInc }}</td>
                <td class="text-end text-success">Rp {{ number_format($amountInc, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        @endforeach

        @php $grandPendapatan = $totalPendapatanUsaha + $totalIncomeOther; @endphp
        <tr class="fw-bold bg-light">
            <td colspan="2" class="text-end">TOTAL PENDAPATAN USAHA</td>
            <td></td>
            <td class="text-end text-success">Rp {{ number_format($grandPendapatan, 0, ',', '.') }}</td>
        </tr>


        <tr class="table-light fw-bold text-warning fs-6">
            <td>II</td>
            <td colspan="3">HARGA POKOK PENJUALAN (HPP)</td>
        </tr>

        @php $noProdOut = 1; @endphp
        @forelse($produkLabaRugi as $namaProduk => $data)
            @if($data['keluar'] > 0)
                @php $totalHppProduk += $data['keluar']; @endphp
                <tr>
                    <td class="text-center text-muted">{{ $noProdOut++ }}</td>
                    <td class="ps-4">HPP Pembelian {{ $namaProduk }}</td>
                    <td class="text-end text-danger">Rp {{ number_format($data['keluar'], 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endif
        @empty
            <tr>
                <td class="text-center text-muted">-</td>
                <td class="ps-4 text-muted">Tidak ada pengeluaran modal HPP</td>
                <td class="text-end text-muted">Rp 0</td>
                <td></td>
            </tr>
        @endforelse

        <tr class="fw-bold bg-light">
            <td colspan="2" class="text-end">TOTAL HARGA POKOK PENJUALAN (HPP)</td>
            <td></td>
            <td class="text-end text-danger">Rp {{ number_format($totalHppProduk, 0, ',', '.') }}</td>
        </tr>


        <tr class="table-light fw-bold text-danger fs-6">
            <td>III</td>
            <td colspan="3">BIAYA OPERASIONAL / BIAYA LAIN</td>
        </tr>

        @php $noExp = 1; @endphp
        @forelse($detailExpenseOther as $namaExp => $amountExp)
            @php $totalExpenseOther += $amountExp; @endphp
            <tr>
                <td class="text-center text-muted">{{ $noExp++ }}</td>
                <td class="ps-4">{{ $namaExp }}</td>
                <td class="text-end text-danger">Rp {{ number_format($amountExp, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        @empty
            @endforelse

        @foreach($detailHutangPihakKetiga as $kreditur => $amountHutang)
            @php $totalHutangPihakKetiga += $amountHutang; @endphp
            <tr>
                <td class="text-center text-muted">-</td>
                <td class="ps-4">Angsuran Hutang: {{ $kreditur }}</td>
                <td class="text-end text-danger">Rp {{ number_format($amountHutang, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        @endforeach

        @php $grandBiayaOperasional = $totalExpenseOther + $totalHutangPihakKetiga; @endphp
        <tr class="fw-bold bg-light">
            <td colspan="2" class="text-end">TOTAL BIAYA OPERASIONAL / LAINNYA</td>
            <td></td>
            <td class="text-end text-danger">Rp {{ number_format($grandBiayaOperasional, 0, ',', '.') }}</td>
        </tr>


        @php 
            // Rumus: Total Pendapatan - Total HPP - Total Biaya Operasional
            $labaRugiBersih = $grandPendapatan - $totalHppProduk - $grandBiayaOperasional; 
        @endphp
        <tr class="table-dark fw-bold fs-5">
            <td colspan="2" class="text-center text-uppercase">TOTAL LABA / RUGI BERSIH (I - II - III)</td>
            <td></td>
            <td class="text-end {{ $labaRugiBersih >= 0 ? 'text-info' : 'text-warning' }}">
                Rp {{ number_format($labaRugiBersih, 0, ',', '.') }}
            </td>
        </tr>

    </tbody>
</table>


</div>
</div>
@endsection