@extends('admin.layouts.app')
@php
    $title = 'Laporan Neraca';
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
    <div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.neraca.index') }}" method="GET" class="form-inline justify-content-center">
            <div class="form-group mx-sm-3 mb-2">
                <label for="start_date" class="mr-2 font-weight-bold">Dari Tanggal:</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $tanggalAwal }}">
            </div>
            <div class="form-group mx-sm-3 mb-2">
                <label for="end_date" class="mr-2 font-weight-bold">Sampai Tanggal:</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $tanggalAkhir }}">
            </div>
            <button type="submit" class="btn btn-primary mb-2 px-4">Filter Laporan</button>
        </form>
    </div>
</div>

<h4 class="text-center text-muted mb-4">
    Periode: {{ date('d F Y', strtotime($tanggalAwal)) }} s/d {{ date('d F Y', strtotime($tanggalAkhir)) }}
</h4>
<div class="container mt-5">
    <h3 class="text-center font-weight-bold">NERACA BUMDES</h3>
    <hr>
    
    <table class="table table-bordered bg-white">
        <thead class="thead-light">
            <tr>
                <th>UNSUR</th>
                <th class="text-right">RP</th>
                <th class="text-right">RP</th>
            </tr>
        </thead>
        <tbody>
            <tr class="font-weight-bold">
                <td>1. Aset</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td class="pl-4">a. Kas</td>
                <td class="text-right">Rp {{ number_format($estimasiKas, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            <tr>
                <td class="pl-4">b. Piutang Usaha</td>
                <td class="text-right">Rp {{ number_format($piutangUsaha, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            
            <tr>
                <td class="pl-4 font-weight-bold">d. Aset Tetap</td>
                <td></td>
                <td></td>
            </tr>
            @foreach($listAsetTetap as $index => $aset)
            <tr>
                <td class="pl-5">{{ $index + 1 }}. {{ $aset->name }}</td>
                <td class="text-right">Rp {{ number_format($aset->total_cost, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            @endforeach
            <tr class="font-weight-bold bg-light">
                <td class="text-center">Jumlah Aset Tetap</td>
                <td></td>
                <td class="text-right">Rp {{ number_format($jumlahAsetTetap, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td class="pl-4 font-weight-bold">e. Aset Lancar</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td class="pl-5 font-weight-bold">1. Dibayar dimuka</td>
                <td></td>
                <td></td>
            </tr>
            @foreach($listDibayarDimuka as $dbd)
            <tr>
                <td class="pl-5 text-muted">&nbsp;&nbsp;&nbsp;&nbsp;- {{ $dbd->name }}</td>
                <td class="text-right">Rp {{ number_format($dbd->total_amount, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            @endforeach

            <tr>
                <td class="pl-5 font-weight-bold">2. Aset Biologis</td>
                <td></td>
                <td></td>
            </tr>
            @foreach($listAsetBiologis as $biologis)
            <tr>
                <td class="pl-5 text-muted">&nbsp;&nbsp;&nbsp;&nbsp;- {{ $biologis->name }}</td>
                <td class="text-right">Rp {{ number_format($biologis->total_value, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            @endforeach
            <tr class="font-weight-bold bg-light">
                <td class="text-center">Jumlah Aset Lancar</td>
                <td></td>
                <td class="text-right">Rp {{ number_format($jumlahAsetLancar, 0, ',', '.') }}</td>
            </tr>

            <tr class="font-weight-bold text-white bg-success">
                <td>TOTAL ASET (AKTIVA)</td>
                <td></td>
                <td class="text-right">Rp {{ number_format($totalAset, 0, ',', '.') }}</td>
            </tr>

            <tr class="font-weight-bold">
                <td>2. Liabilitas (Utang)</td>
                <td></td>
                <td class="text-right">Rp {{ number_format($totalLiabilitas, 0, ',', '.') }}</td>
            </tr>

            <tr class="font-weight-bold">
                <td>3. Ekuitas (Modal)</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td class="pl-4">1. Modal Bumdes</td>
                <td class="text-right">Rp {{ number_format($totalModal, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            <tr>
                <td class="pl-4">2. Laba Berjalan / Ditahan</td>
                <td class="text-right">Rp {{ number_format($labaBerjalan, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            <tr class="font-weight-bold bg-light">
                <td class="text-center">Jumlah Total Ekuitas</td>
                <td></td>
                <td class="text-right">Rp {{ number_format($totalEkuitas, 0, ',', '.') }}</td>
            </tr>

            <tr class="font-weight-bold text-white bg-info">
                <td>TOTAL LIABILITAS & EKUITAS (PASIVA)</td>
                <td></td>
                <td class="text-right">Rp {{ number_format($totalPasiva, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</div>
</div>
@endsection