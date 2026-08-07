@extends('kasir.layouts.app')
@php
    $title='Pemasukan Lain';
@endphp
@section('content')
@include('kasir.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-uppercase mb-0">Pemasukan Lain-Lain</h5>
            <small class="text-muted">Kelola dana masuk non-toko BUMDes </small>
        </div>
        <button type="button" class="btn btn-primary fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalAdd">
            ➕ Tambah Pemasukan
        </button>
    </div>
    <div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3 small">
        <form action="{{ route('kasir.other-incomes.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="small fw-bold text-secondary mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
            </div>
            <div class="col-md-3">
                <label class="small fw-bold text-secondary mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
            </div>
            {{-- <div class="col-md-3">
                <label class="small fw-bold text-secondary mb-1">Oleh Petugas / User</label>
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">-- Semua Petugas --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ $userId == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div> --}}
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark flex-fill fw-bold">🔍 Filter</button>
                @if($startDate || $endDate || $userId)
                    <a href="{{ route('kasir.other-incomes.index') }}" class="btn btn-sm btn-outline-secondary">🔄 Reset</a>
                @endif
            </div>
        </form>
        <div class="border-top my-2 pt-2 d-flex justify-content-end gap-1">
            <a href="{{ route('kasir.other-incomes.exportExcel', request()->all()) }}" class="btn btn-sm btn-success fw-bold px-3">🟢 Excel (.xlsx)</a>
            <a href="{{ route('kasir.other-incomes.exportPdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger fw-bold px-3">🔴 Cetak PDF</a>
        </div>
    </div>
</div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light fw-bold text-secondary">
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Tanggal</th>
                        <th>Nama / Judul Pemasukan</th>
                        <th>Keterangan</th>
                        <th width="12%">Oleh</th> <!-- <-- Tambah Kolom Head Ini -->
                        <th width="15%" class="text-end">Nominal</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incomes as $key => $item)
                    <tr>
                        <td>{{ $incomes->firstItem() + $key }}</td>
                        <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                        <td class="fw-bold">{{ $item->title }}</td>
                        <td class="text-muted">{{ $item->description ?? '-' }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td class="text-end fw-bold text-success">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-xs btn-outline-primary btn-edit fw-bold me-1" 
                                    data-id="{{ $item->id }}"
                                    data-title="{{ $item->title }}"
                                    data-amount="{{ number_format($item->amount, 0, ',', '.') }}"
                                    data-date="{{ $item->date }}"
                                    data-description="{{ $item->description }}">
                                ✏️ Edit
                            </button>
                        <!-- UPDATE: Tombol pemicu modal hapus -->
                            <button type="button" class="btn btn-xs btn-outline-danger btn-delete fw-bold" 
                                    data-id="{{ $item->id }}" 
                                    data-title="{{ $item->title }}">
                                🗑️ Hapus
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat pemasukan lain-lain, bree.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{!! $incomes->links() !!}</div>
</div>

<div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kasir.other-incomes.store') }}" method="POST" class="modal-content border-0 shadow small">
            @csrf
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">Tambah Pemasukan Lain</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="fw-bold mb-1">Judul / Sumber Pendapatan</label>
                    <input type="text" name="title" class="form-control form-control-sm" required placeholder="Contoh: Bunga Bank / Pendapatan Hibah">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Nominal (Rp)</label>
                    <input type="text" name="amount" class="form-control form-control-sm input-rupiah" required placeholder="0">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Tanggal</label>
                    <input type="date" name="date" class="form-control form-control-sm" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-12">
                    <label class="fw-bold mb-1">Keterangan Tambahan</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Catatan opsional..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-dark fw-bold px-3">💾 Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEdit" method="POST" class="modal-content border-0 shadow small">
            @csrf @method('PUT')
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">✏️ Ubah Data Pemasukan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="fw-bold mb-1">Judul / Sumber Pendapatan</label>
                    <input type="text" name="title" id="edit_title" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Nominal (Rp)</label>
                    <input type="text" name="amount" id="edit_amount" class="form-control form-control-sm input-rupiah" required>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Tanggal</label>
                    <input type="date" name="date" id="edit_date" class="form-control form-control-sm" required>
                </div>
                <div class="col-12">
                    <label class="fw-bold mb-1">Keterangan Tambahan</label>
                    <textarea name="description" id="edit_description" class="form-control form-control-sm" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary fw-bold px-3">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form id="formDelete" method="POST" class="modal-content border-0 shadow small">
            @csrf @method('DELETE')
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold">⚠️ Konfirmasi Hapus</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="mb-1 text-muted">Apakah kamu yakin ingin menghapus data pemasukan ini, bree?</p>
                <h6 class="fw-bold text-dark mb-0" id="delete_target_title"></h6>
            </div>
            <div class="modal-footer bg-light border-top-0 d-flex justify-content-center py-2">
                <button type="button" class="btn btn-xs btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-xs btn-danger fw-bold px-3">Ya, Hapus!</button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.btn-delete').on('click', function() {
            let id = $(this).data('id');
            let title = $(this).data('title');
            
            // Tembak action URL form delete secara dinamis sesuai ID data
            $('#formDelete').attr('action', "{{ url('admin/other-incomes') }}/" + id);
            $('#delete_target_title').text('"' + title + '"');
            $('#modalDelete').modal('show');
        });

        // Tembak Data ke Modal Edit saat Tombol Ditekan
        $('.btn-edit').on('click', function() {
            let id = $(this).data('id');
            $('#formEdit').attr('action', "{{ url('admin/other-incomes') }}/" + id);
            $('#edit_title').val($(this).data('title'));
            $('#edit_amount').val($(this).data('amount'));
            $('#edit_date').val($(this).data('date'));
            $('#edit_description').val($(this).data('description'));
            $('#modalEdit').modal('show');
        });

        // Script Auto Format Rupiah Ketikan Lapangan Form
        $('.input-rupiah').on('keyup', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            if(val !== "") {
                $(this).val(new Intl.NumberFormat('id-ID').format(val));
            }
        });
    });
</script>
@endsection