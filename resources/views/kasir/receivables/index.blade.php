@extends('admin.layouts.app')
@include('admin.layouts.component.alerts')
@php
    $title='Piutang'
@endphp
@section('content')
<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-dark m-0">📊 Manajemen Piutang (POS Kredit)</h4>
    </div>

    

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.receivables.index') }}" method="GET" class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari Kode Nota atau Nama Pelanggan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Semua Status --</option>
                        <option value="belum_bayar" {{ request('status') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="dicicil" {{ request('status') == 'dicicil' ? 'selected' : '' }}>Dicicil</option>
                        <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-dark w-100">🔍 Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.receivables.index') }}" class="btn btn-sm btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No Nota</th>
                            <th>Pelanggan</th>
                            <th>Total Belanja</th>
                            <th>Sudah Diangsur</th>
                            <th>Sisa Utang</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($receivables as $rec)
                        <tr>
                            <td><code>{{ $rec->reference_invoice }}</code></td>
                            <td class="fw-semibold">
                                {{ $rec->transaction->member->name ?? 'Pelanggan Umum (Non-Member)' }}
                            </td>
                            <td>Rp {{ number_format($rec->total_amount, 0, ',', '.') }}</td>
                            <td class="text-success">Rp {{ number_format($rec->paid_amount, 0, ',', '.') }}</td>
                            <td class="text-danger fw-bold">Rp {{ number_format($rec->remaining_amount, 0, ',', '.') }}</td>
                            <td>{{ $rec->due_date ? date('d-m-Y', strtotime($rec->due_date)) : '-' }}</td>
                            <td class="text-center">
                                @if($rec->status === 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($rec->status === 'dicicil')
                                    <span class="badge bg-warning text-dark">Dicicil</span>
                                @else
                                    <span class="badge bg-danger">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info text-white fw-semibold btn-history" 
                                        data-id="{{ $rec->id }}">
                                    👁️ Riwayat
                                </button>
                                @if($rec->status !== 'lunas')
                                    <button class="btn btn-sm btn-primary fw-bold" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#payModal{{ $rec->id }}">
                                        💰 Bayar Angsuran
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-outline-success" disabled>✔️ Beres</button>
                                @endif
                            </td>
                        </tr>

                        @if($rec->status !== 'lunas')
                        <div class="modal fade" id="payModal{{ $rec->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('admin.receivables.pay', $rec->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header bg-dark text-white py-2">
                                            <h6 class="modal-title fw-bold">Input Angsuran - {{ $rec->reference_invoice }}</h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body small">
                                            <div class="mb-3 p-2 bg-light border rounded">
                                                <div class="d-flex justify-content-between"><span>Total Piutang:</span> <span><strong>Rp {{ number_format($rec->total_amount, 0, ',', '.') }}</strong></span></div>
                                                <div class="d-flex justify-content-between text-success"><span>Sudah Dibayar:</span> <span>Rp {{ number_format($rec->paid_amount, 0, ',', '.') }}</span></div>
                                                <div class="d-flex justify-content-between text-danger fw-bold border-top pt-1 mt-1"><span>Sisa Tagihan:</span> <span>Rp {{ number_format($rec->remaining_amount, 0, ',', '.') }}</span></div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Nominal Angsuran (Rp)</label>
                                                <input type="number" name="amount_paid" class="form-control form-control-sm" max="{{ $rec->remaining_amount }}" min="1" value="{{ $rec->remaining_amount }}" required>
                                                <span class="text-muted style-italic" style="font-size: 11px;">*Default terisi lunas, silakan ganti angka jika ingin mencicil.</span>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Metode Pembayaran</label>
                                                <select name="payment_method" class="form-select form-select-sm" required>
                                                    <option value="cash">Tunai / Cash</option>
                                                    <option value="transfer">Transfer Bank</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Keterangan / Catatan</label>
                                                <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Contoh: Angsuran cicilan ke-2 oleh perwakilan keluarga"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light py-2">
                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sm btn-success fw-bold">Simpan Pembayaran</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif

                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada data piutang kredit ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $receivables->links() }}
    </div>
</div>
<div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold  text-white">📜 Riwayat Angsuran Pembayaran</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body small">
                <div class="row g-2 mb-3 p-2 bg-light border rounded mx-0">
                    <div class="col-6"><strong>No Nota:</strong> <span id="hist-invoice">-</span></div>
                    <div class="col-6 text-end"><strong>Pelanggan:</strong> <span id="hist-customer">-</span></div>
                    <div class="col-4">Total: <br><strong id="hist-total" class="text-dark">Rp 0</strong></div>
                    <div class="col-4 text-center">Terbayar: <br><strong id="hist-paid" class="text-success">Rp 0</strong></div>
                    <div class="col-4 text-end">Sisa Utang: <br><strong id="hist-remaining" class="text-danger">Rp 0</strong></div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-striped table-bordered align-middle mb-0">
                        <thead class="table-secondary">
                            <tr>
                                <th>Kode Bayar</th>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Keterangan / Catatan</th>
                                <th class="text-end">Nominal Masuk</th>
                            </tr>
                        </thead>
                        <tbody id="history-table-body">
                            </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                <a href="#" id="btn-print-pdf-modal" target="_blank" class="btn btn-sm btn-danger fw-bold">
                    🖨️ Cetak PDF / Print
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
    // Aksi ketika tombol "Riwayat" diklik
    $('.btn-history').on('click', function() {
        let receivableId = $(this).data('id');
        
        // Bersihkan data modal lama sebelum memuat yang baru
        $('#history-table-body').html('<tr><td colspan="5" class="text-center py-3">⏳ Memuat data riwayat...</td></tr>');
        
        // Tembak URL controller show menggunakan AJAX GET
        $.ajax({
            url: "{{ url('admin/receivables') }}/" + receivableId,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $('#btn-print-pdf-modal').attr('href', "{{ url('admin/receivables') }}/" + data.id + "/print-pdf");
                // 1. Isikan Data Ringkasan Atas
                $('#hist-invoice').text(data.reference_invoice);
                
                let namaPelanggan = (data.transaction && data.transaction.member) 
                                    ? data.transaction.member.name 
                                    : 'Pelanggan Umum (Non-Member)';
                $('#hist-customer').text(namaPelanggan);
                
                $('#hist-total').text(formatRupiah(data.total_amount));
                $('#hist-paid').text(formatRupiah(data.paid_amount));
                $('#hist-remaining').text(formatRupiah(data.remaining_amount));

                // 2. Isikan Data Tabel Riwayat Pembayaran (Looping array payments)
                let tableRows = '';
                if(data.payments.length > 0) {
                    $.each(data.payments, function(index, pay) {
                        // Format tanggal bawaan DB (YYYY-MM-DD) jadi (DD-MM-YYYY)
                        let rawDate = new Date(pay.payment_date);
                        let formattedDate = String(rawDate.getDate()).padStart(2, '0') + '-' + 
                                            String(rawDate.getMonth() + 1).padStart(2, '0') + '-' + 
                                            rawDate.getFullYear();

                        tableRows += `
                            <tr>
                                <td><code>${pay.payment_code}</code></td>
                                <td>${formattedDate}</td>
                                <td><span class="badge bg-dark">${pay.payment_method.toUpperCase()}</span></td>
                                <td class="text-muted">${pay.notes ?? '-'}</td>
                                <td class="text-end fw-bold text-success">${formatRupiah(pay.amount_paid)}</td>
                            </tr>
                        `;
                    });
                } else {
                    tableRows = '<tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat angsuran/pembayaran masuk.</td></tr>';
                }

                // Masukkan rows ke dalam tbody modal
                $('#history-table-body').html(tableRows);
                
                // Tampilkan Modalnya ke layar komputer
                $('#historyModal').modal('show');
            },
            error: function() {
                alert('Gagal mengambil data dari server, silakan coba lagi.');
            }
        });
    });

    // Fungsi Pembantu Konversi Angka ke Format Rupiah di Javascript
    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }
});
</script>
@endsection