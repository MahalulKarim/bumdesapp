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
                             <button
                                class="btn btn-sm btn-outline-primary"
                                data-id="{{ $c->id }}"
                                data-name="{{ $c->name }}"
                                data-email="{{ $c->email }}"
                                data-menus='@json($c->menus->pluck("id"))'
                                onclick="editModal(this)">
                                ✏️ Edit
                            </button>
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
    <div class="modal-dialog modal-lg">
        <form id="formKasir">
            @csrf
            <input type="hidden" id="id_kasir" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Kasir</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-2"><label>Nama</label><input type="text" name="name" id="name" class="form-control" required></div>

                        </div>
                        <div class="col-lg-6">
                            <div class="mb-2"><label>Email</label><input type="email" name="email" id="email" class="form-control" required></div>

                        </div>
                        <div class="col-lg-6">
                            <div class="mb-2"><label>Password</label><input type="password" name="password" id="password" class="form-control"></div>

                        </div>
                        <div class="col-lg-6">
                            <div class="mb-2"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" id="password_confirmation" class="form-control"></div>

                        </div>
                    </div>
                        <div class="card mt-3">
                            <div class="card-header">
                                Hak Akses Menu
                            </div>

                            <div class="card-body">

                                @foreach($menus->groupBy('group') as $group => $groupMenus)

                                    <h6 class="fw-bold mb-2">
                                        {{ $group }}
                                    </h6>

                                    <div class="row mb-3">

                                        @foreach($groupMenus as $menu)

                                            <div class="col-md-4">

                                                <div class="form-check">

                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        name="menus[]"
                                                        value="{{ $menu->id }}"

                                                        @if(isset($cashier))
                                                            {{ $cashier->menus->contains($menu->id) ? 'checked' : '' }}
                                                        @endif
                                                    >

                                                    <label class="form-check-label">
                                                        {{ $menu->name }}
                                                    </label>

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                @endforeach

                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                   <button type="submit" id="btnSaveKasir" class="btn btn-success">
                        Simpan Data
                    </button>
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

    $('#btnSaveKasir')
        .prop('disabled', false)
        .html('Simpan Data');

    $('#modalTitle').text('Tambah Kasir');
    $('#modalKasir').modal('show');
}

function editModal(btn) {

    $('#formKasir')[0].reset();

    let data = {
        id: $(btn).data('id'),
        name: $(btn).data('name'),
        email: $(btn).data('email'),
        menus: $(btn).data('menus')
    };

    $('#id_kasir').val(data.id);
    $('#name').val(data.name);
    $('#email').val(data.email);

    // uncheck semua
    $('input[name="menus[]"]').prop('checked', false);

    // check yang dimiliki user
    if (data.menus && data.menus.length) {
        data.menus.forEach(function(menuId) {
            $(`input[name="menus[]"][value="${menuId}"]`)
                .prop('checked', true);
        });
    }

    $('#modalTitle').text('Edit Kasir');
    $('#modalKasir').modal('show');
}

    // Submit AJAX (Tambah & Edit)
    $('#formKasir').on('submit', function(e) {
        e.preventDefault();

        const $btn = $('#btnSaveKasir');

        // cegah klik ganda
        if ($btn.prop('disabled')) {
            return;
        }

        let id = $('#id_kasir').val();
        let url = id ? '/admin/cashiers/' + id : '/admin/cashiers';

        let formData = $(this).serializeArray();

        if (id) {
            formData.push({
                name: '_method',
                value: 'PUT'
            });
        }

        // loading state
        const originalText = $btn.html();

        $btn.prop('disabled', true);
        $btn.html(`
            <span class="spinner-border spinner-border-sm me-1"></span>
            Menyimpan...
        `);

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,

            success: function(response) {
                $('#modalKasir').modal('hide');
                location.reload();
            },

            error: function(xhr) {
                console.error(xhr.responseText);

                alert('Gagal menyimpan data!');

                // aktifkan kembali jika gagal
                $btn.prop('disabled', false);
                $btn.html(originalText);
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
        showLoading();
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
                 hideLoading();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('Gagal menghapus data!');
                 hideLoading();
            }
        });
    }
</script>
@endsection