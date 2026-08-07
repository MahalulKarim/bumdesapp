@extends('admin.layouts.app')

@php
    $title = 'Laporan Pembelian';
@endphp

@section('content')
@include('admin.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
    <h4 class="fw-bold text-dark mb-1">📈 Laporan Analisis Pembelian Barang</h4>
    <p class="text-muted small">Monitor pengeluaran restok, status nota utang ke supplier, dan rekapitulasi performa belanja gudang.</p>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body bg-light">
            <form action="{{ route('admin.reports.purchases.index') }}" method="GET" id="filterForm" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date', $startDate->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date', $endDate->format('Y-m-d')) }}">
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-secondary mb-1">Status Bayar</label>
                    <select name="payment_status" class="form-select form-select-sm">
                        <option value="">-- Semua --</option>
                        <option value="tunai" {{ request('payment_status') == 'tunai' ? 'selected' : '' }}>Tunai / Lunas</option>
                        <option value="kredit" {{ request('payment_status') == 'kredit' ? 'selected' : '' }}>Kredit / Utang</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Kasir / Petugas</label>
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">-- Semua --</option>
                        @foreach($cashiers as $c)
                            <option value="{{ $c->id }}" {{ request('user_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-1 pt-4">
                    <button type="submit" class="btn btn-sm btn-dark px-3">🔍 Filter</button>
                    <a href="{{ route('admin.reports.purchases.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                    
                    <a href="#" id="btnExcel" class="btn btn-sm btn-success fw-semibold">🟢 Excel</a>
                    <a href="#" id="btnPdf" target="_blank" class="btn btn-sm btn-danger fw-semibold">🔴 Rekap PDF</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-3 bg-white border-start border-primary border-4 rounded shadow-sm">
                <small class="text-muted d-block text-uppercase fw-bold">Total Pengeluaran Belanja</small>
                <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($summary['total_purchase'], 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 bg-white border-start border-success border-4 rounded shadow-sm">
                <small class="text-muted d-block text-uppercase fw-bold">Uang Kas Keluar</small>
                <h4 class="fw-bold text-success mb-0">Rp {{ number_format($summary['total_paid'], 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 bg-white border-start border-danger border-4 rounded shadow-sm">
                <small class="text-muted d-block text-uppercase fw-bold">Total Utang Dagang</small>
                <h4 class="fw-bold text-danger mb-0">Rp {{ number_format($summary['total_debt'], 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Tanggal Masuk</th>
                            <th>No. Faktur</th>
                            <th>Supplier / Vendor</th>
                            <th>Status</th>
                            <th class="text-end">Total Belanja</th>
                            <th class="text-end">Uang Keluar</th>
                            <th class="text-end">Sisa Utang</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchases as $index => $p)
                        <tr>
                            <td class="text-center">{{ $purchases->firstItem() + $index }}</td>
                            <td>{{ $p->created_at->format('d-m-Y H:i') }} WIB</td>
                            <td><code>{{ $p->purchase_code ?? $p->invoice_number ?? $p->reference_invoice }}</code></td>
                            <td class="fw-semibold">{{ $p->supplier->name ?? 'Supplier Umum' }}</td>
                            <td>
                                <span class="badge {{ $p->payment_status === 'tunai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ strtoupper($p->payment_status) }}
                                </span>
                            </td>
                            <td class="text-end fw-semibold">Rp {{ number_format($p->total_amount, 0, ',', '.') }}</td>
                            <td class="text-end text-success">Rp {{ number_format($p->pay_amount, 0, ',', '.') }}</td>
                            <td class="text-end text-danger fw-bold">Rp {{ number_format($p->debt_amount, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <div class="btn-group gap-1">
                                    <button class="btn btn-xs btn-outline-dark btn-detail-purchase" data-id="{{ $p->id }}">👁️ Detail</button>
                                    <a href="{{ route('admin.reports.purchases.invoice', $p->id) }}" target="_blank" class="btn btn-xs btn-danger">🖨️ Faktur</a>
                                    
                                    <button type="button" 
                                            class="btn btn-xs btn-outline-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal" 
                                            data-id="{{ $p->id }}"
                                            data-url="{{ route('admin.reports.purchases.destroy', $p->id) }}">
                                        🗑️ Hapus
                                    </button>

                                </div>
                           
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Tidak ditemukan data pembelian pada rentang tanggal ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3">
            <div class="float-end">
                {{ $purchases->links() }}
            </div>
            <span class="text-muted small">Menampilkan {{ $purchases->firstItem() ?? 0 }} s/d {{ $purchases->lastItem() ?? 0 }} dari keseluruhan {{ $purchases->total() }} nota pembelian.</span>
        </div>
    </div>
</div>

<div class="modal fade" id="purchaseDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold">📦 Detail Rincian Barang Restok</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="p-2 mb-3 bg-light border rounded row mx-0">
                    <div class="col-6">No. Faktur: <br><strong id="det-invoice"></strong></div>
                    <div class="col-6 text-end">Supplier: <br><strong id="det-supplier"></strong></div>
                </div>
                <table class="table table-sm table-striped border">
                    <thead class="table-secondary">
                        <tr>
                            <th>Nama Item Barang</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="purchase-item-rows">
                        </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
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
                    <p>Apakah Anda yakin ingin hapus transaksi pembelian ini? 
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>

const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const url = button.getAttribute('data-url');
        const form = document.getElementById('deleteForm');
        form.action = url;
    });

document.addEventListener("DOMContentLoaded", function() {
    // 1. Sinkronisasi Link Ekspor Otomatis Berdasarkan Filter Parameter
    const form = document.getElementById('filterForm');
    function updateExportLinks() {
        const params = new URLSearchParams(new FormData(form)).toString();
        document.getElementById('btnExcel').href = "{{ route('admin.reports.purchases.excel') }}?" + params;
        document.getElementById('btnPdf').href = "{{ route('admin.reports.purchases.pdf') }}?" + params;
    }
    if (form) {
        form.addEventListener('change', updateExportLinks);
        updateExportLinks();
    }

    // 2. AJAX Ambil Rincian Item Gudang
    $('.btn-detail-purchase').on('click', function() {
        let purchaseId = $(this).data('id');
        $('#purchase-item-rows').html('<tr><td colspan="4" class="text-center">Memuat rincian barang...</td></tr>');
        
        $.ajax({
            url: "{{ url('admin/reports/purchases') }}/" + purchaseId,
            type: "GET",
            success: function(data) {
                $('#det-invoice').text(data.purchase_code ?? data.invoice_number ?? data.reference_invoice);
                $('#det-supplier').text(data.supplier_name ? data.supplier_name : 'Supplier Umum');
                
                let htmlRows = '';
                
                $.each(data.details, function(i, item) {
                    // console.log(data.supplier_name);
                    let produk = item.product;
                    let namaProduk = produk ? produk.name : 'Barang Terhapus';
                    
                    // Ambil harga modal riil pas transaksi terjadi
                    let hargaModalFix = Number(item.price_at_transaction || item.cost_price || item.purchase_price || 0);
                    let qty = Number(item.qty || 0);
                    let subtotalFix = item.subtotal || (qty * hargaModalFix);

                    htmlRows += `
                        <tr>
                            <td>${namaProduk}</td>
                            <td class="text-center fw-bold">${qty}</td>
                            <td class="text-end">Rp ${hargaModalFix.toLocaleString('id-ID')}</td>
                            <td class="text-end fw-bold text-success">Rp ${Number(subtotalFix).toLocaleString('id-ID')}</td>
                        </tr>
                    `;
                });
                
                $('#purchase-item-rows').html(htmlRows);
                $('#purchaseDetailModal').modal('show');
            },
            error: function() {
                $('#purchase-item-rows').html('<tr><td colspan="4" class="text-center text-danger">Gagal memuat rincian data!</td></tr>');
            }
        });
    });
});
</script>
@endsection