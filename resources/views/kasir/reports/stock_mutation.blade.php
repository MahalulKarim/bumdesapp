@extends('kasir.layouts.app')
@php
    $title='Kartu Stok'
@endphp
@section('content')
@include('kasir.layouts.component.alerts')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
       
        <a href="{{ route('kasir.reports.stock_mutations.excel', request()->all()) }}" class="btn btn-sm btn-success fw-bold rounded-3 shadow-sm">
            📄 Cetak Excel (Sesuai Filter)
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-3">
        <div class="card-body">
            <form action="{{ route('kasir.reports.stock_mutations') }}" method="GET" class="row g-2">
                    <div class="row">
                    <div class="col-md-2">
                        <label class="form-label text-muted small fw-bold mb-1">Cari Produk / Ref</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama, SKU, Kode..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-muted small fw-bold mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-muted small fw-bold mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-muted small fw-bold mb-1">Tanggal Nota</label>
                        <input type="date" name="nota_date" class="form-control form-control-sm" value="{{ request('nota_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-muted small fw-bold mb-1">Tipe Mutasi</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="">-- Semua --</option>
                            <option value="pembelian" {{ request('type') == 'pembelian' ? 'selected' : '' }}>Pembelian</option>
                            <option value="panen" {{ request('type') == 'panen' ? 'selected' : '' }}>Hasil Panen</option>
                            <option value="pemakaian" {{ request('type') == 'pemakaian' ? 'selected' : '' }}>Pemakaian Bahan</option>
                            <option value="penjualan" {{ request('type') == 'penjualan' ? 'selected' : '' }}>Penjualan (POS)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-muted small fw-bold mb-1">Kategori</label>
                        <select name="category_id" class="form-select form-select-sm">
                            <option value="">-- Semua --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex pt-2">
                        <div class="my-auto">
                            <label for=""></label>
                            <button type="submit" class="btn btn-sm btn-primary fw-bold">Filter</button>
                           <a href="{{ route('kasir.reports.stock_mutations') }}" class="btn btn-sm btn-outline-secondary">🔄</a>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex pt-2">
                        <div class="my-auto">
                           <label for=""></label>
                            
                        </div>
                    </div>
                </div>
                </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="table-light text-secondary small fw-bold">
                        <tr>
                            <th class="ps-3">[User] Tgl Input / Tgl Nota</th>
                            <th>Produk / SKU</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Masuk</th>
                            <th class="text-center">Keluar</th>
                            <th class="text-center">Stok Akhir</th>
                            <th class="text-end">HPP Mutasi</th>
                            <th class="pe-3">Ref / Catatan</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 0.85rem;">
                        @forelse($mutations as $mut)
                            <tr>
                                <td class="ps-3 text-secondary">
                                    <b>
                                        [{{ $mut->user->name }}]
                                    </b>
                                    <b>
                                        {{ $mut->created_at->format('d-m-Y') }}
                                    </b>
                                    <br>

                                    {{ \Carbon\Carbon::parse($mut->date)->format('d-m-Y') }}
                                </td>
                                <td>
                                    <span class="fw-bold text-dark d-block">{{ $mut->product->name ?? 'Produk Dihapus' }}</span>
                                    <small class="text-muted" style="font-size: 0.75rem;">{{ $mut->product->sku ?? '-' }} | {{ $mut->product->category->name ?? 'Tanpa Kategori' }}</small>
                                </td>
                                <td class="text-center">
                                    @if($mut->type == 'pembelian')
                                        <span class="badge bg-light-primary text-primary">📦 KULAKAN</span>
                                    @elseif($mut->type == 'panen')
                                        <span class="badge bg-light-success text-success">🌿 PANEN</span>
                                    @elseif($mut->type == 'pemakaian')
                                        <span class="badge bg-light-warning text-warning">🛠️ PAKAI BAHAN</span>
                                    @elseif($mut->type == 'penjualan')
                                        <span class="badge bg-light-info text-info">🛒 POS KASIR</span>
                                    @else
                                        <span class="badge bg-light text-secondary">{{ strtoupper($mut->type) }}</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold text-success">{{ $mut->qty_in > 0 ? '+'.$mut->qty_in : '-' }}</td>
                                <td class="text-center fw-bold text-danger">{{ $mut->qty_out > 0 ? '-'.$mut->qty_out : '-' }}</td>
                                <td class="text-center fw-bold bg-success rounded text-white">{{ $mut->stock_snapshot }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($mut->cost_price, 0, ',', '.') }}</td>
                                <td class="pe-3">
                                    <span class="fw-bold d-block text-dark" style="font-size: 0.75rem;">{{ $mut->reference_reference }}</span>
                                    <small class="text-muted d-block" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $mut->notes }}</small>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-5">Tidak ada data mutasi stok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($mutations->hasPages())
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-end">
                {{ $mutations->links() }}
            </div>
        @endif
    </div>
</div>

<style>
    .bg-light-primary { background-color: rgba(13, 110, 253, 0.1); }
    .bg-light-success { background-color: rgba(25, 135, 84, 0.1); }
    .bg-light-warning { background-color: rgba(255, 193, 7, 0.1); }
    .bg-light-info { background-color: rgba(13, 202, 240, 0.1); }
</style>

@endsection