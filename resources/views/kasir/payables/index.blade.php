@extends('kasir.layouts.app')
@include('kasir.layouts.component.alerts')
@php
    $title='Hutang'
@endphp
@section('content')
<div class="container-fluid px-4 py-3">
    <h4 class="fw-bold text-dark mb-3">💳 Manajemen Utang Toko (Pembelian Kredit)</h4>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('kasir.payables.index') }}" method="GET" class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari Nota Beli atau Nama Supplier..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Semua Status --</option>
                        <option value="belum_bayar">Belum Bayar</option>
                        <option value="dicicil">Dicicil</option>
                        <option value="lunas">Lunas</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-sm btn-dark">🔍 Filter</button>
                    <a href="{{ route('kasir.payables.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Nota/PO</th>
                        <th>Supplier/Vendor</th>
                        <th>Total Tagihan</th>
                        <th>Sudah Dibayar</th>
                        <th>Sisa Utang Toko</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payables as $pay)
                    <tr>
                        <td><code>{{ $pay->reference_number }}</code></td>
                        <td class="fw-bold text-secondary">{{ $pay->supplier_name }}</td>
                        <td>Rp {{ number_format($pay->total_amount, 0, ',', '.') }}</td>
                        <td class="text-primary">Rp {{ number_format($pay->paid_amount, 0, ',', '.') }}</td>
                        <td class="text-danger fw-bold">Rp {{ number_format($pay->remaining_amount, 0, ',', '.') }}</td>
                        <td>{{ $pay->due_date ? date('d-m-Y', strtotime($pay->due_date)) : '-' }}</td>
                        <td class="text-center">
                            <span class="badge {{ $pay->status === 'lunas' ? 'bg-success' : ($pay->status === 'dicicil' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ strtoupper(str_replace('_', ' ', $pay->status)) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info text-white fw-semibold btn-history-payable" data-id="{{ $pay->id }}">
                                👁️ Riwayat
                            </button>
                            @if($pay->status !== 'lunas')
                                <button class="btn btn-sm btn-danger fw-bold" data-bs-toggle="modal" data-bs-target="#payDebtModal{{ $pay->id }}">
                                    💸 Bayar Utang
                                </button>
                            @else
                                <span class="badge bg-light text-success border border-success">Lunas ✔️</span>
                            @endif
                        </td>
                    </tr>

                    <div class="modal fade" id="payDebtModal{{ $pay->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('kasir.payables.pay', $pay->id) }}" method="POST">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white py-2">
                                        <h6 class="modal-title fw-bold">Bayar Utang Vendor - {{ $pay->reference_number }}</h6>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body small">
                                        <div class="mb-3 p-2 bg-light border rounded">
                                            <div>Sisa Utang: <strong class="text-danger float-end">Rp {{ number_format($pay->remaining_amount, 0, ',', '.') }}</strong></div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nominal yang Dibayarkan (Rp)</label>
                                            <input type="number" name="amount_paid" class="form-control form-control-sm" max="{{ $pay->remaining_amount }}" value="{{ $pay->remaining_amount }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Metode Pembayaran</label>
                                            <select name="payment_method" class="form-select form-select-sm" required>
                                                <option value="cash">Uang Tunai (Kas Toko)</option>
                                                <option value="transfer">Transfer Rekening Bank</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Catatan</label>
                                            <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Misal: Pelunasan nota restock bahan baku awal bulan"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer py-1 bg-light">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-sm btn-danger fw-bold">Keluarkan Uang Kas</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-3">Tidak ada riwayat utang dagang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="historyPayableModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold text-white">📜 Riwayat Pembayaran Utang Toko</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body small">
                <div class="row g-2 mb-3 p-2 bg-light border rounded mx-0">
                    <div class="col-6"><strong>No. PO / Nota Beli:</strong> <span id="p-invoice">-</span></div>
                    <div class="col-6 text-end"><strong>Supplier:</strong> <span id="p-supplier">-</span></div>
                    <div class="col-4">Total Tagihan: <br><strong id="p-total" class="text-dark">Rp 0</strong></div>
                    <div class="col-4 text-center">Toko Telah Bayar: <br><strong id="p-paid" class="text-success">Rp 0</strong></div>
                    <div class="col-4 text-end">Sisa Utang Toko: <br><strong id="p-remaining" class="text-danger">Rp 0</strong></div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-striped table-bordered align-middle mb-0">
                        <thead class="table-secondary">
                            <tr>
                                <th>Kode Bayar</th>
                                <th>Tanggal Bayar</th>
                                <th>Metode Kas</th>
                                <th>Keterangan Pengeluaran</th>
                                <th class="text-end">Nominal Keluar</th>
                            </tr>
                        </thead>
                        <tbody id="history-payable-table-body">
                            </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light d-flex justify-content-between">
                <a href="#" id="btn-print-payable-pdf" target="_blank" class="btn btn-sm btn-danger fw-bold">
                    🖨️ Cetak PDF / Print Kartu Utang
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!-- Memuat jQuery versi 3.7.1 (Terbaru dan Stabil) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>
$(document).ready(function() {
    // Handler Klik Tombol Riwayat Utang
    $('.btn-history-payable').on('click', function() {
        let payableId = $(this).data('id');
        
        // Bersihkan rows tabel lama
        $('#history-payable-table-body').html('<tr><td colspan="5" class="text-center py-3">⏳ Memuat riwayat utang...</td></tr>');
        
        $.ajax({
            url: "{{ url('kasir/payables') }}/" + payableId,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                // Set Link URL Cetak PDF Dinamis
                $('#btn-print-payable-pdf').attr('href', "{{ url('kasir/payables') }}/" + data.id + "/print-pdf");

                // Isi Ringkasan Atas
                $('#p-invoice').text(data.reference_number);
                $('#p-supplier').text(data.supplier_name);
                $('#p-total').text(formatRp(data.total_amount));
                $('#p-paid').text(formatRp(data.paid_amount));
                $('#p-remaining').text(formatRp(data.remaining_amount));

                // Looping Data Mutasi Pembayaran Keluar
                let rows = '';
                if(data.payments.length > 0) {
                    $.each(data.payments, function(index, pay) {
                        let dateObj = new Date(pay.payment_date);
                        let formattedDate = String(dateObj.getDate()).padStart(2, '0') + '-' + 
                                            String(dateObj.getMonth() + 1).padStart(2, '0') + '-' + 
                                            dateObj.getFullYear();

                        rows += `
                            <tr>
                                <td><code>${pay.payment_code}</code></td>
                                <td>${formattedDate}</td>
                                <td><span class="badge bg-danger">${pay.payment_method.toUpperCase()}</span></td>
                                <td class="text-muted">${pay.notes ?? '-'}</td>
                                <td class="text-end fw-bold text-danger">${formatRp(pay.amount_paid)}</td>
                            </tr>
                        `;
                    });
                } else {
                    rows = '<tr><td colspan="5" class="text-center text-muted py-3">Belum ada catatan cicilan keluar untuk nota PO ini.</td></tr>';
                }

                $('#history-payable-table-body').html(rows);
                $('#historyPayableModal').modal('show');
            },
            error: function() {
                alert('Gagal mengambil riwayat dari server.');
            }
        });
    });

    function formatRp(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }
});
</script>
@endsection