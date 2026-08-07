@extends('kasir.layouts.app')
@php
    $title='Hasil Produksi'
@endphp
@section('content')
@include('kasir.layouts.component.alerts')
<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Log Penerimaan Hasil Produksi / Panen</h4>
            <p class="text-secondary small mb-0">Masukkan komoditi hasil ternak atau kerajinan mandiri sekaligus ke stok retail toko</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3">
                    <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">1. Daftar Hasil Produksi Internal</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div style="" class="position-relative">
                                <label class="form-label small fw-semibold">Hasil Ternak / Panen</label>
                                <input type="text" id="search-harvest-input" class="form-control" placeholder="🔍 Cari Hasil Ternak / Panen...">
                                <div id="harvest-results-dropdown" class="list-group position-absolute w-100 shadow-lg d-none" style="z-index: 1050; max-height: 250px; overflow-y: auto;">
                                    </div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Panen</label>
                            <input type="date" id="harvest-date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr style="font-size: 0.85rem;">
                                    <th>Nama Komoditi</th>
                                    <th width="150">Jumlah Hasil</th>
                                    <th width="240">Taksiran HPP Per Item</th>
                                    <th width="120" class="text-center">Alat Bantu</th>
                                    <th width="80" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="harvest-items-body">
                                <tr id="empty-harvest-row">
                                    <td colspan="5" class="text-center text-muted py-4 small">
                                        Belum ada hasil produksi dipilih. Silakan cari produk di kanan atas.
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
                    <h6 class="fw-bold border-bottom pb-2 mb-3 text-dark">Informasi Tambahan</h6>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Produksi / Kandang / Bengkel</label>
                        <textarea id="harvest-notes" class="form-control" rows="4" placeholder="Contoh: Produksi kloter kerajinan tangan / panen telur blok B pagi ini."></textarea>
                    </div>

                    <div class="alert alert-info py-2 px-3 mb-4" style="font-size: 0.8rem;">
                        <i class="bi bi-info-circle-fill me-1"></i> Sistem akan me-leveraging HPP lama Anda menggunakan metode *Moving Average* secara otomatis.
                    </div>

                    <button type="button" class="btn btn-success w-100 py-2.5 fw-bold rounded-3 shadow-sm" id="btn-save-harvest">
                        Simpan Semua Hasil Produksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="calculatorModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold" id="calc-modal-title">Kalkulator HPP Produksi</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="calc-item-idx">
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Jumlah Item Yang Dihasilkan</label>
                    <input type="number" id="calc-qty" class="form-control bg-light fw-bold" readonly>
                </div>
                <hr>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">1. Total Biaya Bahan Baku Riil</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">Rp</span>
                        <input type="number" id="calc-bahan" class="form-control text-end calc-trigger" value="0">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">2. Total Upah Tenaga Kerja Langsung</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">Rp</span>
                        <input type="number" id="calc-tenaga" class="form-control text-end calc-trigger" value="0">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">3. Total Biaya Overhead (Listrik, Lem, Gas, dll)</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">Rp</span>
                        <input type="number" id="calc-overhead" class="form-control text-end calc-trigger" value="0">
                    </div>
                </div>
                
                <div class="p-3 bg-light rounded-3 border border-dashed text-center">
                    <div class="small text-secondary fw-semibold mb-1">Hasil Formula Kalkulasi HPP:</div>
                    <h4 class="fw-black text-primary mb-0" id="calc-result-label">Rp 0</h4>
                    <span class="text-muted" style="font-size: 0.75rem;">(Total Biaya ÷ Jumlah Item)</span>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-primary fw-bold" id="btn-apply-hpp">Terapkan Nilai HPP</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let harvestItems = [];

    function formatRupiah(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    // HANDLER LIVE SEARCH KOMODITI TERNAK/KERAJINAN
    $('#search-harvest-input').on('keyup', function() {
        let keyword = $(this).val();
        let dropdown = $('#harvest-results-dropdown');

        if (keyword.length < 2) {
            dropdown.addClass('d-none').html('');
            return;
        }

        $.get("{{ route('kasir.harvest.search') }}", { search: keyword }, function(data) {
            if (data.length === 0) {
                dropdown.removeClass('d-none').html('<div class="list-group-item text-muted small">Komoditi tidak ditemukan</div>');
                return;
            }

            let html = '';
            data.forEach(product => {
                html += `
                    <button type="button" class="list-group-item list-group-item-action p-2 select-harvest-product" 
                        data-id="${product.id}" 
                        data-name="${product.name}" 
                        data-sku="${product.sku}" 
                        data-unit="${product.unit || 'Pcs'}"
                        data-cost="${product.purchase_price}">
                        <div class="fw-bold small text-dark">${product.name}</div>
                        <div class="text-muted" style="font-size:0.75rem;">Modal Saat Ini: Rp ${formatRupiah(product.purchase_price)} / ${product.unit || 'Pcs'}</div>
                    </button>`;
            });

            dropdown.removeClass('d-none').html(html);
        });
    });

    // PILIH ITEM MASUK KE TABEL
    $(document).on('click', '.select-harvest-product', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        let sku = $(this).data('sku');
        let unit = $(this).data('unit');
        let cost = parseInt($(this).data('cost')) || 0;

        let exist = harvestItems.find(i => i.id == id);
        if(exist) {
            exist.qty++;
        } else {
            harvestItems.push({ id: id, name: name, sku: sku, unit: unit, qty: 1, cost_price: cost });
        }

        $('#search-harvest-input').val('');
        $('#harvest-results-dropdown').addClass('d-none').html('');
        
        renderHarvestTable();
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('#search-harvest-input').length) {
            $('#harvest-results-dropdown').addClass('d-none');
        }
    });

    // RENDER TABEL LIST
    function renderHarvestTable() {
        if(harvestItems.length === 0) {
            $('#harvest-items-body').html(`
                <tr id="empty-harvest-row"><td colspan="5" class="text-center text-muted py-4 small">
                Belum ada hasil produksi dipilih. Silakan cari produk di kanan atas.
                </td></tr>`);
            return;
        }

        let html = '';
        harvestItems.forEach((item, idx) => {
            html += `
                <tr>
                    <td>
                        <span class="fw-bold d-block small">${item.name}</span>
                        <small class="text-muted" style="font-size:0.75rem;">${item.sku}</small>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control text-center change-harvest-qty" data-idx="${idx}" value="${item.qty}" min="1">
                            <span class="input-group-text">${item.unit}</span>
                        </div>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control text-end change-harvest-cost input-cost-target-${idx}" data-idx="${idx}" value="${item.cost_price}">
                        </div>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-xs btn-outline-primary py-1 px-2 open-calc-btn" data-idx="${idx}" style="font-size: 0.75rem;">
                            🧮 Hitung HPP
                        </button>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm text-danger btn-delete-harvest-row" data-idx="${idx}">Hapus</button>
                    </td>
                </tr>`;
        });
        $('#harvest-items-body').html(html);
    }

    $(document).on('input', '.change-harvest-qty', function() {
        let idx = $(this).data('idx');
        harvestItems[idx].qty = parseInt($(this).val()) || 1;
    });

    $(document).on('input', '.change-harvest-cost', function() {
        let idx = $(this).data('idx');
        harvestItems[idx].cost_price = parseInt($(this).val()) || 0;
    });

    $(document).on('click', '.btn-delete-harvest-row', function() {
        let idx = $(this).data('idx');
        harvestItems.splice(idx, 1);
        renderHarvestTable();
    });

    // ==================== LOGIKA KALKULATOR POP-UP ====================
    $(document).on('click', '.open-calc-btn', function() {
        let idx = $(this).data('idx');
        let item = harvestItems[idx];

        // Set nilai awal ke dalam modal pop-up
        $('#calc-item-idx').val(idx);
        $('#calc-modal-title').text('Kalkulator HPP: ' + item.name);
        $('#calc-qty').val(item.qty);
        
        // Reset form biaya
        $('#calc-bahan').val(0);
        $('#calc-tenaga').val(0);
        $('#calc-overhead').val(0);
        $('#calc-result-label').text('Rp 0');

        // Tampilkan Modal Bootstrap
        $('#calculatorModal').modal('show');
    });

    // Hitung otomatis saat mengetik di dalam modal kalkulator
    $(document).on('input', '.calc-trigger', function() {
        let qty = parseInt($('#calc-qty').val()) || 1;
        let bahan = parseInt($('#calc-bahan').val()) || 0;
        let tenaga = parseInt($('#calc-tenaga').val()) || 0;
        let overhead = parseInt($('#calc-overhead').val()) || 0;

        let totalBiaya = bahan + tenaga + overhead;
        let hppPerPcs = Math.round(totalBiaya / qty);

        $('#calc-result-label').text('Rp ' + formatRupiah(hppPerPcs));
    });

    // Terapkan hasil kalkulasi ke tabel utama
    $('#btn-apply-hpp').on('click', function() {
        let idx = $('#calc-item-idx').val();
        let qty = parseInt($('#calc-qty').val()) || 1;
        let bahan = parseInt($('#calc-bahan').val()) || 0;
        let tenaga = parseInt($('#calc-tenaga').val()) || 0;
        let overhead = parseInt($('#calc-overhead').val()) || 0;

        let totalBiaya = bahan + tenaga + overhead;
        let hppPerPcs = Math.round(totalBiaya / qty);

        // Masukkan nilainya ke dalam array global dan input di tabel
        harvestItems[idx].cost_price = hppPerPcs;
        $('.input-cost-target-' + idx).val(hppPerPcs);

        // Tutup modal
        $('#calculatorModal').modal('hide');
    });

    // PROSES SIMPAN VIA AJAX
    $('#btn-save-harvest').on('click', function() {
        if(harvestItems.length === 0) return showAlert('Daftar item masih kosong!');

        let payload = {
            notes: $('#harvest-notes').val(),
            date: $('#harvest-date').val(),
            items: harvestItems,
            _token: '{{ csrf_token() }}'
        };

        $(this).prop('disabled', true).text('Menyimpan...');

        $.post("{{ route('kasir.harvest.store') }}", payload, function(res) {
            if(res.success) {
                showAlertSuccess(res.message);
                window.location.reload();
            }
        }).fail(function(xhr) {
            showAlert('Gagal: ' + xhr.responseJSON.message);
            $('#btn-save-harvest').prop('disabled', false).text('Simpan Semua Hasil Panen');
        });
    });
});
</script>

@endsection