@extends('admin.layouts.app')
@php
    $title='Arsip';
@endphp
@section('content')
@include('admin.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-uppercase mb-0">Manajemen Arsip</h5>
        </div>
        <button type="button" class="btn btn-primary fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalAdd">
            ➕ Tambah Arsip
        </button>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 small">
            <form action="{{ route('admin.arsips.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                </div>
                <div class="col-md-3 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-dark flex-fill fw-bold">🔍 Filter</button>
                    @if($startDate || $endDate || $userId)
                        <a href="{{ route('admin.arsips.index') }}" class="btn btn-sm btn-outline-secondary">🔄 Reset</a>
                    @endif
                </div>
            </form>
            {{-- <div class="border-top my-2 pt-2 d-flex justify-content-end gap-1">
                <a href="{{ route('admin.arsips.exportExcel', request()->all()) }}" class="btn btn-sm btn-success fw-bold px-3">🟢 Excel (.xlsx)</a>
                <a href="{{ route('admin.arsips.exportPdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger fw-bold px-3">🔴 Cetak PDF</a>
            </div> --}}
        </div>
    </div>



    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light fw-bold text-secondary">
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Tgl</th>
                        <th>Nama Arsip</th>
                        <th>Keterangan</th>
                        <th width="12%">file</th>
                        
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($arsips as $key => $item)
                    <tr>
                        <td>{{ $arsips->firstItem() + $key }}</td>
                        <td>{{ date('d-m-Y', strtotime($item->tanggal)) }}</td>
                        <td class="fw-bold text-primary">{{ $item->nama }}</td>
                        <td class="text-muted">{{ $item->keterangan ?? '-' }}</td>
                        <td>

                            @if($item->file)
                                 @php
                                     // Ambil ekstensi file (mengubahnya ke huruf kecil untuk keamanan pengecekan)
                                     $ekstensi = pathinfo($item->file, PATHINFO_EXTENSION);
                                 @endphp
     
                                 @if(in_array($ekstensi, ['jpg', 'jpeg', 'png', 'gif']))
                                     <a href="{{ asset('arsip/' . $item->file) }}" target="_blank" title="Klik untuk memperbesar">
                                         <img src="{{ asset('arsip/' . $item->file) }}" alt="{{ $item->nama }}" class="rounded border" style="width: 40px; height: 40px; object-fit: cover; background-color: #f8f9fa;">
                                     </a>
                                 @elseif($ekstensi == 'pdf')
                                     <a href="{{ asset('arsip/' . $item->file) }}" target="_blank" class="btn btn-sm btn-danger d-flex align-items-center justify-content-center rounded border" style="width: 40px; height: 40px; min-width: 40px;" title="Lihat PDF">
                                         <i class="bi bi-file-earmark-pdf fs-5"></i>
                                     </a>
                                 @else
                                     <a href="{{ asset('arsip/' . $item->file) }}" target="_blank" class="btn btn-sm btn-secondary d-flex align-items-center justify-content-center rounded border" style="width: 40px; height: 40px; min-width: 40px;">
                                         <i class="bi bi-file-earmark fs-5"></i>
                                     </a>
                                 @endif
                             @else
                                 <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px; min-width: 40px;">
                                     <i class="bi bi-file-earmark-x fs-5"></i>
                                 </div>
                             @endif
                        </td>
                       
                        <td class="text-center">
                            <button type="button" class="btn btn-xs btn-outline-primary btn-edit fw-bold me-1" 
                                    data-id="{{ $item->id }}" data-nama="{{ $item->nama }}"
                                    data-tanggal="{{ $item->tanggal }}"
                                    data-file="{{ $item->file }}"
                                    data-keterangan="{{ $item->keterangan }}">✏️</button>

                            <button type="button" class="btn btn-xs btn-outline-danger btn-delete fw-bold" data-id="{{ $item->id }}" data-nama="{{ $item->nama }}">🗑️</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada aset tetap terdaftar, bree.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{!! $arsips->links() !!}</div>
</div>

<div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.arsips.store') }}" method="POST" class="modal-content border-0 shadow small" enctype="multipart/form-data">
            @csrf
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">Tambah Rekaman Arsip</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Nama</label>
                    <input type="text" name="nama" class="form-control form-control-sm" required placeholder="Contoh: Transaksi Bulan Januari">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm input-rupiah" required placeholder="0">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">File</label>
                    <input type="file" name="file" class="form-control form-control-sm" placeholder="0">
                </div>
               
                <div class="col-12">
                    <label class="fw-bold mb-1">Keterangan</label>
                    <textarea name="keterangan" class="form-control form-control-sm" rows="2" placeholder="Catatan..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-dark fw-bold px-3">💾 Simpan Arsip</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEdit" method="POST" class="modal-content border-0 shadow small" enctype="multipart/form-data">
            @csrf 
            @method('PUT')
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">✏️ Ubah Data Arsip</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Nama</label>
                    <input type="text" id="edit_nama" name="nama" class="form-control form-control-sm" required placeholder="Contoh: Transaksi Bulan Januari">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Tanggal</label>
                    <input type="date" id="edit_tanggal" name="tanggal" class="form-control form-control-sm input-rupiah" required placeholder="0">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">File</label>
                    <input type="file" id="edit_file" name="file" class="form-control form-control-sm" placeholder="0">
                </div>
               
                <div class="col-12">
                    <label class="fw-bold mb-1">Keterangan</label>
                    <textarea id="edit_keterangan" name="keterangan" class="form-control form-control-sm" rows="2" placeholder="Catatan..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0"><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-sm btn-primary fw-bold">Simpan Perubahan</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form id="formDelete" method="POST" class="modal-content border-0 shadow small">
            @csrf @method('DELETE')
            <div class="modal-header bg-danger text-white py-2"><h6 class="modal-title fw-bold">⚠️ Hapus Arsip?</h6><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body text-center py-4"><p class="mb-1 text-muted">Hapus data arsip aset tetap ini?</p><h6 class="fw-bold text-dark mb-0" id="delete_target_nama"></h6></div>
            <div class="modal-footer bg-light border-top-0 d-flex justify-content-center py-2"><button type="button" class="btn btn-xs btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-xs btn-danger fw-bold">Ya, Hapus!</button></div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.btn-edit').on('click', function() {
            let id = $(this).data('id');
            $('#formEdit').attr('action', "{{ url('admin/arsips') }}/" + id);
            $('#edit_nama').val($(this).data('nama'));
            // $('#edit_file').val($(this).data('file'));
            $('#edit_tanggal').val($(this).data('tanggal'));
            $('#edit_keterangan').val($(this).data('keterangan'));
            $('#modalEdit').modal('show');
        });
        
        $('.btn-delete').on('click', function() {
            let id = $(this).data('id');
            $('#formDelete').attr('action', "{{ url('admin/arsips') }}/" + id);
            $('#delete_target_nama').text('"' + $(this).data('nama') + '"');
            $('#modalDelete').modal('show');
        });
       
    });
</script>
@endsection