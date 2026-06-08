@extends('admin.layouts.app')
@section('content')
@php
    $title='Kasir';
@endphp
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">

        <button type="button" class="btn btn-primary" onclick="showModal()">+ Tambah Kasir</button>
        
        <form action="{{ route('admin.cashiers.index') }}" method="GET" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari nama atau email..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        @if(request()->filled('search'))
            <a href="{{ route('admin.cashiers.index') }}" class="btn btn-outline-secondary ms-2">Reset</a>
        @endif
    </form>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="cashierTableBody">
                    @foreach($cashiers as $no => $c)
                    <tr>
                        <td>{{ $no + 1 }}</td>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->email }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary" onclick="editModal({{ json_encode($c) }})">✏️ Edit</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="hapus({{ $c->id }})">🗑️ Hapus</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKasir" tabindex="-1">
    <div class="modal-dialog">
        <form id="formKasir">
            @csrf
            <input type="hidden" id="id_kasir" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Kasir</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label>Nama</label><input type="text" name="name" id="name" class="form-control" required></div>
                    <div class="mb-2"><label>Email</label><input type="email" name="email" id="email" class="form-control" required></div>
                    <div class="mb-2"><label>Password</label><input type="password" name="password" id="password" class="form-control"></div>
                    <div class="mb-2"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" id="password_confirmation" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-center">Konfirmasi</h5>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus data kasir ini? Aksi ini tidak bisa dibatalkan.
            </div>
            <div class="modal-footer border-0 pt-0">
                <input type="hidden" id="id_hapus">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-sm" onclick="prosesHapus()">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function showModal() {
        $('#formKasir')[0].reset();
        $('#id_kasir').val('');
        $('#modalTitle').text('Tambah Kasir');
        $('#modalKasir').modal('show');
    }

    function editModal(data) {
        $('#id_kasir').val(data.id);
        $('#name').val(data.name);
        $('#email').val(data.email);
        $('#modalTitle').text('Edit Kasir');
        $('#modalKasir').modal('show');
    }

    // Submit AJAX (Tambah & Edit)
    $('#formKasir').on('submit', function(e) {
        e.preventDefault();
        let id = $('#id_kasir').val();
        let url = id ? '/admin/cashiers/' + id : '/admin/cashiers';
        let formData = $(this).serializeArray();
        
        if (id) formData.push({name: '_method', value: 'PUT'});

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function() {
                $('#modalKasir').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('Gagal! Cek console (F12) untuk detail error.');
            }
        });
    });

    // Hapus AJAX
    function hapus(id) {
        $('#id_hapus').val(id); // Simpan ID ke input hidden
        $('#modalHapus').modal('show'); // Tampilkan modal
    }

    // Fungsi eksekusi hapus via AJAX
    function prosesHapus() {
        let id = $('#id_hapus').val();
        
        $.ajax({
            url: '/admin/cashiers/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
            },
            success: function() {
                $('#modalHapus').modal('hide'); // Tutup modal
                location.reload(); // Refresh tabel
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('Gagal menghapus data!');
            }
        });
    }
</script>
@endsection