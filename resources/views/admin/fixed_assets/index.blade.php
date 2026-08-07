@extends('admin.layouts.app')
@php
    $title='Aset Tetap';
@endphp
@section('content')
@include('admin.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-uppercase mb-0">Manajemen Aset Tetap</h5>
            <small class="text-muted">Daftar harta jangka panjang / inventaris fisik BUMDes </small>
        </div>
        <button type="button" class="btn btn-primary fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalAdd">
            ➕ Tambah Aset Tetap
        </button>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 small">
            <form action="{{ route('admin.fixed-assets.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Dari Tanggal Beli</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Sampai Tanggal Beli</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Oleh Petugas</label>
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">-- Semua Petugas --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ $userId == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-dark flex-fill fw-bold">🔍 Filter</button>
                    @if($startDate || $endDate || $userId)
                        <a href="{{ route('admin.fixed-assets.index') }}" class="btn btn-sm btn-outline-secondary">🔄 Reset</a>
                    @endif
                </div>
            </form>
            <div class="border-top my-2 pt-2 d-flex justify-content-end gap-1">
                <a href="{{ route('admin.fixed-assets.exportExcel', request()->all()) }}" class="btn btn-sm btn-success fw-bold px-3">🟢 Excel (.xlsx)</a>
                <a href="{{ route('admin.fixed-assets.exportPdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger fw-bold px-3">🔴 Cetak PDF</a>
            </div>
        </div>
    </div>



    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light fw-bold text-secondary">
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Tgl Beli</th>
                        <th>Nama Item Aset Inventaris</th>
                        <th>Keterangan</th>
                        <th width="12%">Oleh</th>
                        <th width="15%" class="text-end">Harga Perolehan</th>
                        <th width="15%" class="text-end">Estimasi Pemakaian (Bulan)</th>
                        <th class="text-end text-danger">Penyusutan Periode Ini</th>
                        <th class="text-end text-success">Nilai Buku (Neraca)</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $key => $item)
                    <tr>
                        <td>{{ $assets->firstItem() + $key }}</td>
                        <td>{{ date('d-m-Y', strtotime($item->purchase_date)) }}</td>
                        <td class="fw-bold text-primary">{{ $item->name }}</td>
                        <td class="text-muted">{{ $item->description ?? '-' }}</td>
                        <td><span class="badge bg-secondary small">{{ $item->user->name ?? 'Sistem' }}</span></td>
                        <td class="text-end fw-bold">Rp {{ number_format($item->purchase_cost, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold">{{ $item->estimated_life }}</td>
                        <td class="text-end text-danger">- Rp {{ number_format($item->penyusutan_periode_ini, 0, ',', '.') }}</td>
                        
                        <td class="text-end text-success fw-bold">Rp {{ number_format($item->nilai_buku_akhir, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-xs btn-outline-primary btn-edit fw-bold me-1" 
                                    data-id="{{ $item->id }}" data-name="{{ $item->name }}"
                                    data-cost="{{ number_format($item->purchase_cost, 0, ',', '.') }}"
                                    data-date="{{ $item->purchase_date }}" data-description="{{ $item->description }} " data-estimated_life="{{ $item->estimated_life }}">✏️</button>
                            <button type="button" class="btn btn-xs btn-outline-danger btn-delete fw-bold" data-id="{{ $item->id }}" data-name="{{ $item->name }}">🗑️</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada aset tetap terdaftar, bree.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{!! $assets->links() !!}</div>
</div>

<div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.fixed-assets.store') }}" method="POST" class="modal-content border-0 shadow small">
            @csrf
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">Tambah Rekaman Aset Tetap</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Nama Item Harta / Inventaris</label>
                    <input type="text" name="name" class="form-control form-control-sm" required placeholder="Contoh: Sepeda Motor Operasional ">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Harga Perolehan Awal (Rp)</label>
                    <input type="text" name="purchase_cost" class="form-control form-control-sm input-rupiah" required placeholder="0">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Tanggal Pembelian</label>
                    <input type="date" name="purchase_date" class="form-control form-control-sm" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-6">
                    <label>Masa Manfaat (Bulan)</label>
                    <input  type="number" name="estimated_life" class="form-control" placeholder="Contoh: 48 untuk 4 tahun">

                </div>
                <div class="col-12">
                    <label class="fw-bold mb-1">Keterangan Kondisi / Lokasi</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Catatan inventaris..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-dark fw-bold px-3">💾 Simpan Aset</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEdit" method="POST" class="modal-content border-0 shadow small">
            @csrf @method('PUT')
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">✏️ Ubah Data Aset Tetap</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-lg-6"><label class="fw-bold mb-1">Nama Item Harta / Inventaris</label><input type="text" name="name" id="edit_name" class="form-control form-control-sm" required></div>
                <div class="col-md-6"><label class="fw-bold mb-1">Harga Perolehan Awal (Rp)</label><input type="text" name="purchase_cost" id="edit_cost" class="form-control form-control-sm input-rupiah" required></div>
                <div class="col-md-6"><label class="fw-bold mb-1">Tanggal Pembelian</label><input type="date" name="purchase_date" id="edit_date" class="form-control form-control-sm" required></div>
                <div class="col-md-6">
                    <label>Masa Manfaat (Bulan)</label>
                    <input  type="number" name="estimated_life" id="edit_estimated_life" class="form-control" placeholder="Contoh: 48 untuk 4 tahun">

                </div>
                <div class="col-12"><label class="fw-bold mb-1">Keterangan Kondisi</label><textarea name="description" id="edit_description" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer bg-light border-top-0"><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-sm btn-primary fw-bold">Simpan Perubahan</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form id="formDelete" method="POST" class="modal-content border-0 shadow small">
            @csrf @method('DELETE')
            <div class="modal-header bg-danger text-white py-2"><h6 class="modal-title fw-bold">⚠️ Hapus Aset?</h6><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body text-center py-4"><p class="mb-1 text-muted">Hapus data perlengkapan aset tetap ini?</p><h6 class="fw-bold text-dark mb-0" id="delete_target_name"></h6></div>
            <div class="modal-footer bg-light border-top-0 d-flex justify-content-center py-2"><button type="button" class="btn btn-xs btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-xs btn-danger fw-bold">Ya, Hapus!</button></div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.btn-edit').on('click', function() {
            let id = $(this).data('id');
            $('#formEdit').attr('action', "{{ url('admin/fixed-assets') }}/" + id);
            $('#edit_name').val($(this).data('name'));
            $('#edit_cost').val($(this).data('cost'));
            $('#edit_date').val($(this).data('date'));
            $('#edit_estimated_life').val($(this).data('estimated_life'));
            $('#edit_description').val($(this).data('description'));
            $('#modalEdit').modal('show');
        });
        $('.btn-delete').on('click', function() {
            let id = $(this).data('id');
            $('#formDelete').attr('action', "{{ url('admin/fixed-assets') }}/" + id);
            $('#delete_target_name').text('"' + $(this).data('name') + '"');
            $('#modalDelete').modal('show');
        });
        $('.input-rupiah').on('keyup', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            if(val !== "") { $(this).val(new Intl.NumberFormat('id-ID').format(val)); }
        });
    });
</script>
@endsection