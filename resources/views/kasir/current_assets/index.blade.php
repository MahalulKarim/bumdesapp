@extends('kasir.layouts.app')
@php
    $title='Aset Berjalan';
@endphp
@section('content')
@include('kasir.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
       <!-- HEADER TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-uppercase mb-0">Manajemen Aset Berjalan</h5>
            <small class="text-muted">Daftar kekayaan likuid / kas / piutang jangka pendek BUMDes </small>
        </div>
        <button type="button" class="btn btn-primary fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalAdd">
            ➕ Tambah Aset Berjalan
        </button>
    </div>
    <!-- PANEL FILTER & ACTION BUTTONS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 small">
            <form action="{{ route('kasir.current-assets.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Dari Tanggal Opname</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Sampai Tanggal Opname</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                </div>
                {{-- <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Oleh Petugas</label>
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
                        <a href="{{ route('kasir.current-assets.index') }}" class="btn btn-sm btn-outline-secondary">🔄 Reset</a>
                    @endif
                </div>
            </form>
            <div class="border-top my-2 pt-2 d-flex justify-content-end gap-1">
                <a href="{{ route('kasir.current-assets.exportExcel', request()->all()) }}" class="btn btn-sm btn-success fw-bold px-3">🟢 Excel (.xlsx)</a>
                <a href="{{ route('kasir.current-assets.exportPdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger fw-bold px-3">🔴 Cetak PDF</a>
            </div>
        </div>
    </div>

 

    

    <!-- DATA TABLE -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light fw-bold text-secondary">
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Tgl Catat</th>
                        <th>Nama Komponen Aset Berjalan</th>
                        <th>Keterangan</th>
                        <th width="12%">Oleh</th>
                        <th width="15%" class="text-end">Nilai Nominal</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $key => $item)
                    <tr>
                        <td>{{ $assets->firstItem() + $key }}</td>
                        <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                        <td class="fw-bold text-success">{{ $item->name }}</td>
                        <td class="text-muted">{{ $item->description ?? '-' }}</td>
                        <td><span class="badge bg-secondary small">{{ $item->user->name ?? 'Sistem' }}</span></td>
                        <td class="text-end fw-bold text-success">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-xs btn-outline-primary btn-edit fw-bold me-1" 
                                    data-id="{{ $item->id }}" data-name="{{ $item->name }}"
                                    data-amount="{{ number_format($item->amount, 0, ',', '.') }}"
                                    data-date="{{ $item->date }}" data-description="{{ $item->description }}">✏️</button>
                            <button type="button" class="btn btn-xs btn-outline-danger btn-delete fw-bold" data-id="{{ $item->id }}" data-name="{{ $item->name }}">🗑️</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada aset berjalan terdaftar, bree.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{!! $assets->links() !!}</div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kasir.current-assets.store') }}" method="POST" class="modal-content border-0 shadow small">
            @csrf
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">Tambah Rekaman Aset Berjalan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="fw-bold mb-1">Nama Aset Berjalan (Likuid)</label>
                    <input type="text" name="name" class="form-control form-control-sm" required placeholder="Contoh: Kas Tunai Toko, Saldo Bank Jateng BUMDes">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Nilai Nominal / Saldo (Rp)</label>
                    <input type="text" name="amount" class="form-control form-control-sm input-rupiah" required placeholder="0">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Tanggal Opname / Pencatatan</label>
                    <input type="date" name="date" class="form-control form-control-sm" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-12">
                    <label class="fw-bold mb-1">Keterangan Tambahan</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Catatan posisi saldo atau piutang..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-dark fw-bold px-3">💾 Simpan Aset</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEdit" method="POST" class="modal-content border-0 shadow small">
            @csrf @method('PUT')
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">✏️ Ubah Data Aset Berjalan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12"><label class="fw-bold mb-1">Nama Aset Berjalan (Likuid)</label><input type="text" name="name" id="edit_name" class="form-control form-control-sm" required></div>
                <div class="col-md-6"><label class="fw-bold mb-1">Nilai Nominal / Saldo (Rp)</label><input type="text" name="amount" id="edit_amount" class="form-control form-control-sm input-rupiah" required></div>
                <div class="col-md-6"><label class="fw-bold mb-1">Tanggal Opname / Pencatatan</label><input type="date" name="date" id="edit_date" class="form-control form-control-sm" required></div>
                <div class="col-12"><label class="fw-bold mb-1">Keterangan Tambahan</label><textarea name="description" id="edit_description" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer bg-light border-top-0"><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-sm btn-primary fw-bold">Simpan Perubahan</button></div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form id="formDelete" method="POST" class="modal-content border-0 shadow small">
            @csrf @method('DELETE')
            <div class="modal-header bg-danger text-white py-2"><h6 class="modal-title fw-bold">⚠️ Hapus Aset?</h6><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body text-center py-4"><p class="mb-1 text-muted">Hapus data komponen aset berjalan ini?</p><h6 class="fw-bold text-dark mb-0" id="delete_target_name"></h6></div>
            <div class="modal-footer bg-light border-top-0 d-flex justify-content-center py-2"><button type="button" class="btn btn-xs btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-xs btn-danger fw-bold">Ya, Hapus!</button></div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // JQuery Binding Data ke Modal Edit Aset Berjalan
        $('.btn-edit').on('click', function() {
            let id = $(this).data('id');
            $('#formEdit').attr('action', "{{ url('admin/current-assets') }}/" + id);
            $('#edit_name').val($(this).data('name'));
            $('#edit_amount').val($(this).data('amount')); // Mengisi amount rupiah terformat
            $('#edit_date').val($(this).data('date'));     // Mengisi date biasa
            $('#edit_description').val($(this).data('description'));
            $('#modalEdit').modal('show');
        });

        // JQuery Binding ke Modal Delete
        $('.btn-delete').on('click', function() {
            let id = $(this).data('id');
            $('#formDelete').attr('action', "{{ url('admin/current-assets') }}/" + id);
            $('#delete_target_name').text('"' + $(this).data('name') + '"');
            $('#modalDelete').modal('show');
        });

        // Auto format angka ke Rupiah saat mengetik
        $('.input-rupiah').on('keyup', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            if(val !== "") { $(this).val(new Intl.NumberFormat('id-ID').format(val)); }
        });
    });
</script>
@endsection