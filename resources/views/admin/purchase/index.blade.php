@extends('admin.layouts.app')
@include('admin.layouts.component.alerts')
@php
    $title='Pembelian'
@endphp
@section('content')
<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Input Pembelian Barang (Kulakan)</h4>
            <p class="text-secondary small mb-0">Pencatatan stok masuk dari supplier luar (Tunai & Kredit)</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 mb-3">
                <div class="card-body p-3">
                    <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">1. Informasi Supplier & Nota</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Supplier</label>
                            <input type="text" id="supplier-name" class="form-control" placeholder="Contoh: PT. Sumber Makmur">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Nota Pembelian</label>
                            <input type="date" id="purchase-date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3 position-relative">
                        <h6 class="fw-bold text-secondary mb-0">2. Item Barang Yang Dibeli</h6>
                        
                        <div style="width: 320px;" class="position-relative">
                            <input type="text" id="search-product-input" class="form-control form-control-sm" placeholder="🔍 Ketik Nama Produk / Scan SKU...">
                            <div id="search-results-dropdown" class="list-group position-absolute w-100 shadow-lg d-none" style="z-index: 1050; max-height: 250px; overflow-y: auto;">
                                </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle" id="table-purchase-items">
                            <thead class="table-light">
                                <tr style="font-size: 0.85rem;">
                                    <th>Nama Produk</th>
                                    <th width="150">Qty Beli</th>
                                    <th width="200">Harga Beli Baru (Pcs)</th>
                                    <th width="180" class="text-end">Subtotal</th>
                                    <th width="50"></th>
                                </tr>
                            </thead>
                            <tbody id="purchase-items-body">
                                <tr id="empty-row">
                                    <td colspan="5" class="text-center text-muted py-4 small">
                                        Belum ada produk dipilih. Silakan cari produk lewat kolom pencarian di kanan atas.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-light border mb-3">
                <div class="card-body p-3">
                    <h6 class="fw-bold border-bottom pb-2 mb-3 text-dark">3. Total & Pembayaran</h6>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary fw-semibold">Total Tagihan Nota:</span>
                        <span class="fw-bolder text-primary fs-4" id="label-total-purchase">Rp 0</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">Sistem Pembayaran Nota:</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="purchase_type" id="pay-tunai" value="tunai" checked>
                                <label class="btn btn-sm btn-outline-success w-100 py-2" for="pay-tunai">Lunas (Cash)</label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="purchase_type" id="pay-kredit" value="kredit">
                                <label class="btn btn-sm btn-outline-danger w-100 py-2" for="pay-kredit">Tempo (Kredit)</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" id="label-pay-title">Jumlah Uang Dibayarkan:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white fw-bold text-secondary">Rp</span>
                            <input type="number" id="input-pay" class="form-control fw-bold text-end" value="0">
                        </div>
                    </div>

                    <div class="mb-3 d-none" id="due-date-container">
                        <label class="form-label small fw-semibold text-danger">Tanggal Jatuh Tempo Hutang</label>
                        <input type="date" id="due-date" class="form-control border-danger" value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-2 rounded bg-white border mb-3">
                        <span class="small fw-semibold text-secondary" id="label-status-title">Kembalian</span>
                        <span class="fw-bold text-dark fs-5" id="label-status-amount">Rp 0</span>
                    </div>

                    <button type="button" class="btn btn-primary w-100 py-2 fw-bold rounded-3 shadow-sm" id="btn-save-purchase">
                        Simpan Nota Pembelian
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let items = [];

    function formatRupiah(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    // LOGIKA PENCARIAN PRODUK VIA AJAX (LIVE SEARCH)
    $('#search-product-input').on('keyup', function() {
        let keyword = $(this).val();
        let dropdown = $('#search-results-dropdown');

        if (keyword.length < 2) {
            dropdown.addClass('d-none').html('');
            return;
        }

        $.get("{{ route('admin.purchase.search') }}", { search: keyword }, function(data) {
            if (data.length === 0) {
                dropdown.removeClass('d-none').html('<div class="list-group-item text-muted small">Produk tidak ditemukan</div>');
                return;
            }

            let html = '';
            data.forEach(product => {
                html += `
                    <button type="button" class="list-group-item list-group-item-action p-2 select-searched-product" 
                        data-id="${product.id}" 
                        data-name="${product.name}" 
                        data-sku="${product.sku}" 
                        data-cost="${product.purchase_price}">
                        <div class="fw-bold small text-dark">${product.name}</div>
                        <div class="text-muted" style="font-size:0.75rem;">SKU: ${product.sku} | Modal: Rp ${formatRupiah(product.purchase_price)}</div>
                    </button>`;
            });

            dropdown.removeClass('d-none').html(html);
        });
    });

    // Event Klik Item dari Hasil Pencarian
    $(document).on('click', '.select-searched-product', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        let sku = $(this).data('sku');
        let cost = parseInt($(this).data('cost')) || 0;

        let exist = items.find(i => i.id == id);
        if(exist) {
            exist.qty++;
        } else {
            items.push({ id: id, name: name, sku: sku, qty: 1, cost_price: cost });
        }

        // Reset Input Pencarian
        $('#search-product-input').val('');
        $('#search-results-dropdown').addClass('d-none').html('');
        
        renderTable();
    });

    // Menutup dropdown klik di luar area input
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#search-product-input').length) {
            $('#search-results-dropdown').addClass('d-none');
        }
    });

    // Sisanya adalah fungsi render tabel kalkulasi matematika bawaan Anda sebelumnya
    function renderTable() {
        if(items.length === 0) {
            $('#purchase-items-body').html(`
                <tr id="empty-row"><td colspan="5" class="text-center text-muted py-4 small">
                Belum ada produk dipilih. Silakan cari produk lewat kolom pencarian di kanan atas.
                </td></tr>`);
            calculateTotalPurchase();
            return;
        }

        let html = '';
        items.forEach((item, idx) => {
            html += `
                <tr>
                    <td>
                        <span class="fw-bold d-block small">${item.name}</span>
                        <small class="text-muted" style="font-size:0.75rem;">${item.sku}</small>
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm change-qty" data-idx="${idx}" value="${item.qty}" min="1">
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control change-cost" data-idx="${idx}" value="${item.cost_price}">
                        </div>
                    </td>
                    <td class="text-end fw-bold text-dark small">
                        Rp ${formatRupiah(item.qty * item.cost_price)}
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm text-danger btn-delete-row" data-idx="${idx}">Hapus</button>
                    </td>
                </tr>`;
        });
        $('#purchase-items-body').html(html);
        calculateTotalPurchase();
    }

    $(document).on('input', '.change-qty', function() {
        let idx = $(this).data('idx');
        items[idx].qty = parseInt($(this).val()) || 1;
        renderTable();
    });

    $(document).on('input', '.change-cost', function() {
        let idx = $(this).data('idx');
        items[idx].cost_price = parseInt($(this).val()) || 0;
        let subtotal = items[idx].qty * items[idx].cost_price;
        $(this).closest('tr').find('td:nth-child(4)').text('Rp ' + formatRupiah(subtotal));
        calculateTotalPurchase();
    });

    $(document).on('click', '.btn-delete-row', function() {
        let idx = $(this).data('idx');
        items.splice(idx, 1);
        renderTable();
    });

    $('input[name="purchase_type"]').on('change', function() {
        if ($(this).val() === 'kredit') {
            $('#due-date-container').removeClass('d-none');
            $('#label-pay-title').text('Uang Muka / DP Beli:');
            $('#label-status-title').text('Sisa Hutang Toko');
            $('#input-pay').val(0);
        } else {
            $('#due-date-container').addClass('d-none');
            $('#label-pay-title').text('Jumlah Uang Dibayarkan:');
            $('#label-status-title').text('Kembalian');
            calculateTotalPurchase();
        }
        calculateStatusAmount();
    });

    $('#input-pay').on('input', function() {
        calculateStatusAmount();
    });

    function calculateTotalPurchase() {
        let total = items.reduce((sum, item) => sum + (item.qty * item.cost_price), 0);
        $('#label-total-purchase').text('Rp ' + formatRupiah(total));
        
        let type = $('input[name="purchase_type"]:checked').val();
        if(type === 'tunai') {
            $('#input-pay').val(total);
        }
        calculateStatusAmount();
    }

    function calculateStatusAmount() {
        let total = items.reduce((sum, item) => sum + (item.qty * item.cost_price), 0);
        let pay = parseInt($('#input-pay').val()) || 0;
        let type = $('input[name="purchase_type"]:checked').val();

        if (type === 'kredit') {
            let debt = total - pay;
            if(debt < 0) debt = 0;
            $('#label-status-amount').text('Rp ' + formatRupiah(debt)).addClass('text-danger').removeClass('text-success');
        } else {
            let change = pay - total;
            if(change < 0) change = 0;
            $('#label-status-amount').text('Rp ' + formatRupiah(change)).addClass('text-success').removeClass('text-danger');
        }
    }

    $('#btn-save-purchase').on('click', function() {
        const $btn = $(this);

        if(items.length === 0) return showAlert('Daftar barang kulakan masih kosong!');

        let total = items.reduce((sum, item) => sum + (item.qty * item.cost_price), 0);
        let pay = parseInt($('#input-pay').val()) || 0;
        let type = $('input[name="purchase_type"]:checked').val();

        if (type === 'tunai' && pay < total) {
            return showAlert('Pembayaran tunai lunas tidak boleh kurang dari total nota!');
        }

        // loading state
        $btn.prop('disabled', true);
        const originalText = $btn.html();
        $btn.html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        let payload = {
            supplier_name: $('#supplier-name').val(),
            purchase_date: $('#purchase-date').val(),
            purchase_type: type,
            total_amount: total,
            pay_amount: pay,
            due_date: type === 'kredit' ? $('#due-date').val() : null,
            items: items,
            _token: '{{ csrf_token() }}'
        };

        $.post("{{ route('admin.purchase.store') }}", payload, function(res) {
            if(res.success) {
                showAlertSuccess(res.message);
                window.location.reload();
            }
        }).fail(function(xhr) {
            showAlert('Gagal: ' + (xhr.responseJSON?.message || 'Terjadi kesalahan'));

            // aktifkan lagi jika gagal
            $btn.prop('disabled', false);
            $btn.html(originalText);
        });
    });
});
</script>
@endsection