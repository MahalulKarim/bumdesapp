@extends('admin.layouts.app')
@php
    $title='Laporan Pemakaian Bahan Baku'
@endphp
@section('content')
@include('admin.layouts.component.alerts')
<div class="container-fluid px-4">
    <div class="d-flex mb-3">
       
        <a href="{{ route('admin.reports.harvestPemakaian.excel', request()->all()) }}" class="btn btn-sm btn-success fw-bold rounded-3 shadow-sm me-3">
            📄 Cetak Excel (Sesuai Filter)
        </a>
       
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-3">
        <div class="card-body">
            <form action="{{ route('admin.reports.harvestPemakaian.index') }}" method="GET" class="row g-2">
                    <div class="row align-items-end">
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
                        <label class="form-label text-muted small fw-bold mb-1">Tanggal Pakai</label>
                        <input type="date" name="use_date" class="form-control form-control-sm" value="{{ request('panen_date') }}">
                    </div>
                    
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-sm btn-primary fw-bold">Filter</button>
                        <a href="{{ route('admin.reports.harvestPemakaian.index') }}" class="btn btn-sm btn-outline-secondary">🔄</a>
                    </div>
                </div>
                </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="table-dark ">
                        <tr>
                            <th class="ps-3">No</th>
                            <th class="">User</th>
                            <th>SKU</th>
                            <th>Produk</th>
                            <th class="">Tgl Pakai</th>
                            <th class="">Jumlah Pakai</th>
                            <th class="text-center">Stok Akhir</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="">
                        @forelse($mutations as $index => $mut)
                            <tr>
                                <td class="text-center">{{ $mutations->firstItem() + $index }}</td>
                                <td>
                                    {{ $mut->user->name }}
                                </td>
                                {{-- <td class="ps-3 text-secondary">
                                    <b>
                                        [{{ $mut->user->name }}]
                                    </b>
                                    <b>
                                        {{ $mut->created_at->format('d-m-Y') }}
                                    </b>
                                    <br>

                                    
                                </td> --}}
                                <td>
                                    {{ $mut->product->sku ?? '-' }}
                                </td>
                                <td>
                                    {{ $mut->product->name ?? 'Produk Dihapus' }}
                                </td>
                                
                                
                                <td>
                                    {{ \Carbon\Carbon::parse($mut->date)->format('d-m-Y') }}
                                </td>
                                
                                
                                {{-- <td class="text-center">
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
                                </td> --}}
                                <td class="text-center fw-bold text-danger">{{ $mut->qty_out > 0 ? '-'.$mut->qty_out : '+' }}

                                 </td>
                               
                                <td class="text-center fw-bold bg-success rounded text-white">{{ $mut->stock_snapshot }}</td>
                               <td class="text-center">
                                  
                                    
                                    <button type="button" 
                                            class="btn btn-xs btn-outline-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal" 
                                            data-id="{{ $mut->id }}"
                                            data-url="{{ route('admin.reports.harvest.destroyPemakaian', $mut->id) }}">
                                        🗑️ Hapus
                                    </button> 
                                </td>
                                
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-5">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($mutations->hasPages())
            <div class="card-footer bg-white border-0 py-3 ">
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
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin hapus permanen data pemakaian ini? 
                       <br><strong>Jika ya semua data yang berkaitan dengan Transaksi ini akan ikut terhapus</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya!</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const url = button.getAttribute('data-url');
        const form = document.getElementById('deleteForm');
        form.action = url;
    });
</script>
@endsection