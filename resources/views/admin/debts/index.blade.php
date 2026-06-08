@extends('admin.layouts.app')
@php
    $title='Hutang Pihak Ketiga';
@endphp
@section('content')
@include('admin.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-uppercase mb-0">💸 Manajemen Utang Pihak Ketiga</h5>
            <small class="text-muted">Kelola liabilitas komitmen jangka pendek/panjang BUMDes Tegalsari</small>
        </div>
        <div class="d-flex gap-1">
            <!-- Tombol Utilities Export -->
            <a href="{{ route('admin.third-party-debts.exportExcel', request()->all()) }}" class="btn btn-sm btn-outline-success fw-bold">🟢 Excel</a>
            <a href="{{ route('admin.third-party-debts.exportPdf', request()->all()) }}" class="btn btn-sm btn-outline-danger fw-bold">🔴 PDF</a>
            <button type="button" class="btn btn-sm btn-dark fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahDebt">
                + Tambah Catatan Utang
            </button>
        </div>
    </div>

    <!-- FILTER & PENCARIAN -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-2 bg-light">
            <form action="{{ route('admin.third-party-debts.index') }}" method="GET" class="row g-2 align-items-center small">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama pemberi pinjaman..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Semua Status --</option>
                        <option value="Belum Lunas" {{ request('status') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="Lunas" {{ request('status') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-dark w-100 fw-bold">Filter</button>
                    <a href="{{ route('admin.third-party-debts.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Pemberi Pinjaman</th>
                        <th>Nominal Utang</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th width="12%" class="text-center">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($debts as $key => $item)
                        <tr>
                            <td>{{ $debts->firstItem() + $key }}</td>
                            <td>
                                <span class="fw-bold d-block">{{ $item->creditor_name }}</span>
                                <small class="text-muted">{{ $item->description ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="small">
                                    <span class="d-block text-secondary">Pokok: Rp {{ number_format($item->amount, 0, ',', '.') }}</span>
                                    <span class="d-block text-success">Dibayar: Rp {{ number_format($item->total_paid, 0, ',', '.') }}</span>
                                    <span class="d-block text-danger fw-bold">Sisa: Rp {{ number_format($item->remaining_debt, 0, ',', '.') }}</span>
                                </div>
                            </td>
                            <td>{{ date('d/m/Y', strtotime($item->date)) }}</td>
                            <td>{{ $item->due_date ? date('d/m/Y', strtotime($item->due_date)) : '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $item->status == 'Belum Lunas' ? 'bg-danger' : 'bg-success' }}">{{ $item->status }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    @if($item->status == 'Belum Lunas')
                                        <button type="button" 
                                                class="btn btn-xs btn-outline-success btn-sm py-0 px-2 btn-angsur-debt"
                                                data-id="{{ $item->id }}"
                                                data-creditor="{{ $item->creditor_name }}"
                                                data-remaining="{{ number_format($item->remaining_debt, 0, ',', '.') }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalAngsurDebt" title="Bayar Angsuran">
                                            💰
                                        </button>
                                    @endif
                                    <div class="btn-group dropend">
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-sm py-0 px-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Cetak Riwayat">
                                            📄
                                        </button>
                                        <ul class="dropdown-menu shadow small">
                                            <li><a class="dropdown-item" href="{{ route('admin.debt-installments.exportPdf', $item->id) }}" target="_blank">🖨️ Cetak PDF</a></li>
                                            <li><a class="dropdown-item" href="{{ route('admin.debt-installments.exportExcel', $item->id) }}">📊 Ekspor Excel</a></li>
                                        </ul>
                                    </div>

                                    <button type="button" class="btn btn-xs btn-dark btn-sm py-0 px-2 btn-edit-debt"
                                            data-id="{{ $item->id }}"
                                            data-lender="{{ $item->creditor_name }}"
                                            data-amount="{{ number_format($item->amount, 0, ',', '.') }}"
                                            data-date="{{ date('Y-m-d', strtotime($item->date)) }}" data-duedate="{{ $item->due_date ? date('Y-m-d', strtotime($item->due_date)) : '' }}" data-status="{{ $item->status }}"
                                            data-desc="{{ $item->description }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditDebt">
                                        Edit
                                    </button>
                                    
                                    <button type="button" class="btn btn-xs btn-danger btn-sm py-0 px-2 btn-delete-debt" 
                                            data-id="{{ $item->id }}" 
                                            data-lender="{{ $item->creditor_name }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalHapusDebt">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada rekaman data utang pihak ketiga.</td>
                        </tr>
                    @endforelse 
                </tbody>
            </table>
        </div>
        @if($debts->hasPages())
            <div class="card-footer bg-white pt-3">
                {{ $debts->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ==================== 1. MODAL TAMBAH DATA ==================== -->
<div class="modal fade" id="modalTambahDebt" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold text-uppercase mb-0">➕ Catat Utang Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.third-party-debts.store') }}" method="POST" class="small">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="fw-bold text-secondary mb-1">Nama Pemberi Pinjaman</label>
                        <input type="text" name="lender_name" class="form-control form-control-sm" required placeholder="Contoh: Bank Jateng">
                    </div>
                    <div class="mb-2">
                        <label class="fw-bold text-secondary mb-1">Nominal Pokok Pinjaman (Rp)</label>
                        <!-- Input menggunakan kelas rupiah-mask -->
                        <input type="text" name="amount" class="form-control form-control-sm rupiah-mask" required placeholder="0">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="fw-bold text-secondary mb-1">Tanggal Pinjam</label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="fw-bold text-secondary mb-1">Jatuh Tempo (Opsional)</label>
                            <input type="date" name="due_date" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="fw-bold text-secondary mb-1">Keterangan</label>
                        <textarea name="description" rows="3" class="form-control form-control-sm" placeholder="Rincian komitmen pinjaman..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-dark fw-bold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== 2. MODAL EDIT DATA ==================== -->
<div class="modal fade" id="modalEditDebt" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold text-uppercase mb-0">📝 Edit Catatan Utang</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditDebt" method="POST" class="small">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="fw-bold text-secondary mb-1">Nama Pemberi Pinjaman</label>
                        <input type="text" name="lender_name" id="edit_lender_name" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="fw-bold text-secondary mb-1">Nominal Pokok (Rp)</label>
                        <input type="text" name="amount" id="edit_amount" class="form-control form-control-sm rupiah-mask" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="fw-bold text-secondary mb-1">Tanggal Pinjam</label>
                            <input type="date" name="date" id="edit_date" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="fw-bold text-secondary mb-1">Status Pembayaran</label>
                            <select name="status" id="edit_status" class="form-select form-select-sm fw-bold">
                                <option value="Belum Lunas">🔴 Belum Lunas</option>
                                <option value="Lunas">🟢 Lunas</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="fw-bold text-secondary mb-1">Jatuh Tempo</label>
                        <input type="date" name="due_date" id="edit_due_date" class="form-control form-control-sm">
                    </div>
                    <div class="mb-0">
                        <label class="fw-bold text-secondary mb-1">Keterangan</label>
                        <textarea name="description" id="edit_description" rows="3" class="form-control form-control-sm"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-dark fw-bold">Update Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== 3. MODAL KONFIRMASI HAPUS ==================== -->
<div class="modal fade" id="modalHapusDebt" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold mb-0">⚠️ Konfirmasi Hapus</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body small text-center py-3">
                Apakah Anda yakin ingin menghapus data utang dari <strong id="delete_lender_text"></strong>? Tindakan ini tidak bisa dibatalkan.
            </div>
            <div class="modal-footer bg-light py-2 d-flex justify-content-center gap-1">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="formDeleteDebt" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger fw-bold">Ya, Hapus Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL ANGSURAN UTANG ==================== -->
<div class="modal fade" id="modalAngsurDebt" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white py-2">
                <h6 class="modal-title fw-bold text-uppercase mb-0">💰 Catat Angsuran Utang</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.debt-installments.store') }}" method="POST" class="small">
                @csrf
                <input type="hidden" name="third_party_debt_id" id="angsur_debt_id">
                <div class="modal-body">
                    
                    @if($errors->has('amount_paid') || $errors->has('third_party_debt_id'))
                        <div class="alert alert-danger py-2 mb-2 JSON small">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="p-2 bg-light rounded mb-3 border-start border-success border-3">
                        <span class="d-block text-muted">Pemberi Pinjaman:</span>
                        <strong id="angsur_creditor_text" class="d-block text-uppercase mb-1">-</strong>
                        <span class="d-block text-muted">Sisa Tagihan Utang:</span>
                        <strong id="angsur_remaining_text" class="text-danger">-</strong>
                    </div>

                    <div class="mb-2">
                        <label class="fw-bold text-secondary mb-1">Nominal Angsuran (Rp)</label>
                        <input type="text" name="amount_paid" class="form-control form-control-sm rupiah-mask" value="{{ old('amount_paid') }}" required placeholder="0">
                    </div>
                    
                    <div class="mb-2">
                        <label class="fw-bold text-secondary mb-1">Tanggal Pembayaran</label>
                        <input type="date" name="payment_date" class="form-control form-control-sm" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="mb-2">
                        <label class="fw-bold text-secondary mb-1">Nomor Bukti Transaksi (Opsional)</label>
                        <input type="text" name="reference_proof" class="form-control form-control-sm" value="{{ old('reference_proof') }}" placeholder="Contoh: BKK-00213">
                    </div>

                    <div class="mb-0">
                        <label class="fw-bold text-secondary mb-1">Catatan Tambahan</label>
                        <textarea name="note" rows="2" class="form-control form-control-sm" placeholder="Keterangan opsional...">{{ old('note') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success fw-bold">Simpan Angsuran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== JAVASCRIPT CORNER ==================== -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- A. HANDLING MODAL EDIT ---
        const editButtons = document.querySelectorAll('.btn-edit-debt');
        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                document.getElementById('formEditDebt').action = `/admin/third-party-debts/${id}`;
                document.getElementById('edit_lender_name').value = this.getAttribute('data-lender');
                document.getElementById('edit_amount').value = this.getAttribute('data-amount');
                // Ambil data date dari attribute tombol
                    let rawDate = this.getAttribute('data-date'); // Hasil: "2026-06-03 23:34:56" atau "2026-06-03"
                    let rawDueDate = this.getAttribute('data-duedate');

                    // Potong dan ambil 10 karakter pertama saja (YYYY-MM-DD) agar bersih dari format jam
                    if (rawDate) {
                        document.getElementById('edit_date').value = rawDate.substr(0, 10);
                    }

                    if (rawDueDate) {
                        document.getElementById('edit_due_date').value = rawDueDate.substr(0, 10);
                    } else {
                        document.getElementById('edit_due_date').value = '';
                    }
               
                document.getElementById('edit_status').value = this.getAttribute('data-status');
                document.getElementById('edit_description').value = this.getAttribute('data-desc') || '';
            });
        });

        // --- B. HANDLING MODAL HAPUS ---
        const deleteButtons = document.querySelectorAll('.btn-delete-debt');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const lender = this.getAttribute('data-lender');
                document.getElementById('formDeleteDebt').action = `/admin/third-party-debts/${id}`;
                document.getElementById('delete_lender_text').innerText = lender;
            });
        });

        // --- C. AUTO-MASKING FORMAT RUPIAH ---
        const rupiahInputs = document.querySelectorAll('.rupiah-mask');
        rupiahInputs.forEach(input => {
            input.addEventListener('input', function (e) {
                // Bersihkan karakter non-angka
                let value = this.value.replace(/[^0-9]/g, '');
                // Format angka menjadi ribuan dengan pemisah titik
                if(value) {
                    this.value = formatRibuan(value);
                } else {
                    this.value = '';
                }
            });
        });

        function formatRibuan(angkaStr) {
            let number_string = angkaStr.toString(),
                sisa  = number_string.length % 3,
                rupiah  = number_string.substr(0, sisa),
                ribuan  = number_string.substr(sisa).match(/\d{3}/g);
                
            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            return rupiah;
        }


         @if($errors->has('amount_paid') || $errors->has('third_party_debt_id') || old('third_party_debt_id'))
        const modalAngsur = new bootstrap.Modal(document.getElementById('modalAngsurDebt'));
        
        // Kembalikan data id dan teks yang lama agar form tidak kosong melongpong
        document.getElementById('angsur_debt_id').value = "{{ old('third_party_debt_id') }}";
        
        modalAngsur.show();
    @endif
    });
    const angsurButtons = document.querySelectorAll('.btn-angsur-debt');
    angsurButtons.forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const creditor = this.getAttribute('data-creditor');
            const remaining = this.getAttribute('data-remaining');

            document.getElementById('angsur_debt_id').value = id;
            document.getElementById('angsur_creditor_text').innerText = creditor;
            document.getElementById('angsur_remaining_text').innerText = 'Rp ' + remaining;
        });
    });
   
</script>
@endsection