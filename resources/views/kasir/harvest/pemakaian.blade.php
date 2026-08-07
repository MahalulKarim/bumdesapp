@extends('kasir.layouts.app')
@php
    $title='Pemakaian Untuk Produksi'
@endphp
@section('content')
@include('kasir.layouts.component.alerts')
<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Form Pemakaian Bahan Baku / Pakan</h4>
            <p class="text-secondary small mb-0">Catat pengurangan stok bahan baku gudang yang digunakan untuk keperluan produksi internal</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3">
                    <h6 class="fw-bold text-danger mb-0">1. Daftar Bahan Baku Dipakai</h6>
                    <hr>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pakan / Bahan Baku</label>
                            <div style="" class="position-relative">
                                <input type="text" id="search-use-input" class="form-control " placeholder="🔍 Cari Pakan / Bahan Baku...">
                                <div id="use-results-dropdown" class="list-group position-absolute w-100 shadow-lg d-none" style="z-index: 1050; max-height: 250px; overflow-y: auto;">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Pakai</label>
                            <input type="date" id="use-date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr style="font-size: 0.85rem;">
                                    <th>Nama Bahan Baku</th>
                                    <th width="180" class="text-center">Jumlah Yang Dipakai</th>
                                    <th width="80" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="use-items-body">
                                <tr id="empty-use-row">
                                    <td colspan="3" class="text-center text-muted py-4 small">
                                        Belum ada bahan baku dipilih. Silakan cari item di kanan atas.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-light border">
                <div class="card-body p-3">
                    <h6 class="fw-bold border-bottom pb-2 mb-3 text-dark">Keterangan Pemakaian</h6>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan / Alokasi Pemakaian</label>
                        <textarea id="use-notes" class="form-control" rows="4" placeholder="Contoh: Pengeluaran 2 karung pakan untuk Kandang A porsi siang, dan 1 botol vitamin harian."></textarea>
                    </div>

                    <button type="button" class="btn btn-danger w-100 py-2.5 fw-bold rounded-3 shadow-sm" id="btn-save-use">
                        Proses Potong Stok Gudang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let useItems = [];

    // PINJAM API SEARCH PURCHASE KARENA RELEVAN (SAMA-SAMA BARANG SUPPLIER)
    $('#search-use-input').on('keyup', function() {
        let keyword = $(this).val();
        let dropdown = $('#use-results-dropdown');

        if (keyword.length < 2) {
            dropdown.addClass('d-none').html('');
            return;
        }

        $.get("{{ route('kasir.harvest.search_bahan') }}", { search: keyword }, function(data) {
            if (data.length === 0) {
                dropdown.removeClass('d-none').html('<div class="list-group-item text-muted small">Bahan tidak ditemukan</div>');
                return;
            }

            let html = '';
            data.forEach(product => {
                html += `
                    <button type="button" class="list-group-item list-group-item-action p-2 select-use-product" 
                        data-id="${product.id}" 
                        data-name="${product.name}" 
                        data-sku="${product.sku}">
                        <div class="fw-bold small text-dark">${product.name}</div>
                        <small class="text-muted" style="font-size:0.75rem;">SKU: ${product.sku}</small>
                    </button>`;
            });
            dropdown.removeClass('d-none').html(html);
        });
    });

    $(document).on('click', '.select-use-product', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        let sku = $(this).data('sku');

        let exist = useItems.find(i => i.id == id);
        if(exist) {
            exist.qty++;
        } else {
            useItems.push({ id: id, name: name, sku: sku, qty: 1 });
        }

        $('#search-use-input').val('');
        $('#use-results-dropdown').addClass('d-none').html('');
        renderUseTable();
    });

    function renderUseTable() {
        if(useItems.length === 0) {
            $('#use-items-body').html(`
                <tr id="empty-use-row"><td colspan="3" class="text-center text-muted py-4 small">
                Belum ada bahan baku dipilih. Silakan cari item di kanan atas.
                </td></tr>`);
            return;
        }

        let html = '';
        useItems.forEach((item, idx) => {
            html += `
                <tr>
                    <td>
                        <span class="fw-bold d-block small">${item.name}</span>
                        <small class="text-muted" style="font-size:0.75rem;">${item.sku}</small>
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm text-center change-use-qty" data-idx="${idx}" value="${item.qty}" min="1">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm text-danger btn-delete-use-row" data-idx="${idx}">Hapus</button>
                    </td>
                </tr>`;
        });
        $('#use-items-body').html(html);
    }

    $(document).on('input', '.change-use-qty', function() {
        let idx = $(this).data('idx');
        useItems[idx].qty = parseInt($(this).val()) || 1;
    });

    $(document).on('click', '.btn-delete-use-row', function() {
        let idx = $(this).data('idx');
        useItems.splice(idx, 1);
        renderUseTable();
    });

    // KIRIM KE CONTROLLER VIA AJAX
    $('#btn-save-use').on('click', function() {
        if(useItems.length === 0) return showAlert('Daftar item pemakaian masih kosong!');

        
        let payload = {
            notes: $('#use-notes').val(),
            date: $('#use-date').val(),
            items: useItems,
            _token: '{{ csrf_token() }}'
        };

        $(this).prop('disabled', true).text('Memproses Potong Stok...');

        $.post("{{ route('kasir.harvest.pemakaian.store') }}", payload, function(res) {
            if(res.success) {
                showAlertSuccess(res.message);
                window.location.reload();
            }
        }).fail(function(xhr) {
            showAlert('Gagal: ' + xhr.responseJSON.message);
            $('#btn-save-use').prop('disabled', false).text('Proses Potong Stok Gudang');
        });
    });
});
</script>

@endsection