@extends('admin.layouts.app') <!-- Pastikan mengacu ke layout utama kamu -->
@php
    $title='Penjualan'
@endphp
@section('content')
<div class="container-fluid p-2">
    <div class="row">
        <!-- Area Operasional -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="input-group input-group">
                                <span class="input-group-text" id="searching">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-upc-scan" viewBox="0 0 16 16">
                                    <path d="M1.5 1a.5.5 0 0 0-.5.5v3a.5.5 0 0 1-1 0v-3A1.5 1.5 0 0 1 1.5 0h3a.5.5 0 0 1 0 1zM11 .5a.5.5 0 0 1 .5-.5h3A1.5 1.5 0 0 1 16 1.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 1-.5-.5M.5 11a.5.5 0 0 1 .5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 1 0 1h-3A1.5 1.5 0 0 1 0 14.5v-3a.5.5 0 0 1 .5-.5m15 0a.5.5 0 0 1 .5.5v3a1.5 1.5 0 0 1-1.5 1.5h-3a.5.5 0 0 1 0-1h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 1 .5-.5M3 4.5a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0zm2 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0zm2 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0zm2 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0z"/>
                                    </svg>
                                </span>
                                <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="searching" id="search-product" placeholder="Scan atau Ketik Nama Barang...">
        
                                <div id="suggestion-box" class="list-group position-absolute w-100 shadow-lg d-none" style="z-index: 1000; max-height: 300px; overflow-y: auto;"></div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <!-- Bagian Pengelolaan Member Transaksi -->
                                <div class="card border-0 bg-light mb-3 shadow-sm">
                                    <div class="card-body p-3">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-dark">Pilih Member / Pelanggan</label>
                                            <div class="input-group">
                                                <!-- Ikon Depan -->
                                                <span class="input-group-text bg-light text-muted">
                                                    <i class="bi bi-person-badge"></i>
                                                </span>
                                                
                                                <!-- Dropdown Pilihan Member -->
                                                <select id="select-member" class="form-select select2-member">
                                                    <option value="">-- Pelanggan Umum --</option>
                                                    @foreach($members as $member)
                                                        <!-- Gabungkan Nama, No Telp, dan Kode di baris opsi agar terindeks oleh mesin cari Select2 -->
                                                        <option value="{{ $member->id }}" 
                                                                data-points="{{ $member->points }}"
                                                                data-phone="{{ $member->phone }}">
                                                            {{ $member->name }} ( {{ $member->phone ?? 'Tidak ada No.Telp' }} )
                                                        </option>
                                                    @endforeach
                                                </select>
                                                
                                                <!-- Tombol Tambah Member Baru Langsung -->
                                                <button class="btn btn-success fw-bold px-3" type="button" id="btn-modal-member" data-bs-toggle="modal" data-bs-target="#addMemberModal" title="Tambah Member Baru">
                                                    <i class="bi bi-person-plus-fill"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Letakkan include modal di luar input-group agar tidak merusak layouting flexbox -->
                                        @include('admin.pos.modalmemberadd')
                                        
                                        <!-- Box Info Poin Dinamis (Muncul via jQuery jika member dipilih) -->
                                        <div id="member-info-box" class="mt-3 p-2 bg-white rounded border border-dashed d-none">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="small text-muted">Poin Member Saat Ini:</span>
                                                <span id="current-member-points" class="badge bg-secondary fw-bold fs-7">0</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="small text-muted">Estimasi Poin Baru Nota Ini:</span>
                                                <span id="estimated-new-points" class="fw-bold text-success fs-6">+0</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <!-- Tab Keranjang Dinamis -->
                        <ul class="nav nav-pills" id="pos-tabs">
                            <!-- Akan diisi otomatis oleh jQuery -->
                        </ul>
                        <!-- Tombol Tambah Keranjang -->
                        <button type="button" class="btn btn-outline-primary btn-sm" id="btn-add-cart">
                            <i class="bi bi-plus-circle-fill"></i> Tambah Nota Baru
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Produk</th>
                                    <th>Tipe Harga</th>
                                    <th>Harga</th>
                                    <th width="120">Qty</th>
                                    <th>Subtotal</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cart-table">
                                <!-- Data Cart akan muncul di sini via JS -->
                            </tbody>
                        </table>
                    </div>
                    {{-- <div id="empty-cart-msg" class="text-center py-5">
                        <i class="bi bi-cart-x display-1 text-muted"></i>
                        <p class="text-muted">Belum ada barang di keranjang.</p>
                    </div> --}}
                </div>
            </div>
        </div>

        <!-- Area Pembayaran -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white mb-3">
                <div class="card-body text-end p-4">
                    <h6 class="text-white-50 mb-1">TOTAL PEMBAYARAN</h6>
                    <h1 class="fw-bold mb-0" id="display-total">Rp 0</h1>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    

                    <!-- Input Diskon -->
                   
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Transaksi</label>
                        <div class="input-group">
                           
                            
                            <!-- Input Nilai Diskon (Default tipe text agar bisa format rupiah) -->
                            <input type="date" id="tanggal" class="form-control" >
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Diskon Transaksi</label>
                        <div class="input-group">
                            <!-- Dropdown Pilihan Tipe Diskon -->
                            <select id="discount-type" class="form-select" style="max-width: 100px;">
                                <option value="nominal">Rp</option>
                                <option value="percentage">%</option>
                            </select>
                            
                            <!-- Input Nilai Diskon (Default tipe text agar bisa format rupiah) -->
                            <input type="text" id="input-discount" class="form-control text-end" value="0" inputmode="numeric">
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Metode Bayar</label>
                        <select id="payment-method" class="form-select">
                            <option value="cash">Cash / Tunai</option>
                            <option value="transfer">Transfer Bank / QRIS</option>
                        </select>
                    </div>

                    <!-- Jenis Pembayaran -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Pembayaran</label>
                        <select id="payment-status" class="form-select">
                            <option value="lunas">Lunas</option>
                            <option value="kredit">Kredit / Piutang</option>
                        </select>
                    </div>

                    <!-- Ringkasan Akhir Dinamis -->
                    <div class="p-3 bg-light rounded mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Subtotal:</span>
                            <span id="text-subtotal" class="fw-bold">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 text-danger">
                            <span>Diskon:</span>
                            <span id="text-discount">-Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 fs-5 fw-bold text-primary border-top pt-2">
                            <span>Grand Total:</span>
                            <span id="text-grand-total">Rp 0</span>
                        </div>
                        <div id="box-debt" class="d-flex justify-content-between text-warning d-none">
                            <span>Sisa Utang:</span>
                            <span id="text-debt" class="fw-bold">Rp 0</span>
                        </div>
                    </div>

                    <!-- Input Bayar -->
                    <div class="mb-3">
                        <label id="label-pay" class="form-label fw-bold">Total Bayar (Uang Diterima)</label>
                        <input type="text" id="input-pay" class="form-control" value="0" min="0" inputmode="numeric">
                    </div>


                    {{-- <div class="mb-3">
                        <label class="form-label fw-bold">Nominal Bayar (F8)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">Rp</span>
                            <input type="text" id="input-pay" class="form-control text-end fw-bold" placeholder="0">
                        </div>
                    </div> --}}
                    <div class="mb-4">
                        <label class="form-label text-muted">Kembalian</label>
                        <h3 id="display-change" class="text-danger">Rp 0</h3>
                    </div>
                    <button id="btn-checkout" class="btn btn-success btn-lg w-100 py-3 fw-bold">
                        <i class="bi bi-printer me-2"></i> SIMPAN & CETAK (F10)
                    </button>
                </div>
            </div>

            <!-- Modal Alert Bootstrap DInamis -->
            <div class="modal fade" id="posAlertModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <!-- Icon Peringatan -->
                            <div class="text-warning mb-3">
                                <i class="bi bi-exclamation-triangle-fill" style="font-size: 3rem;"></i>
                            </div>
                            <!-- Pesan Error -->
                            <h5 class="modal-title fw-bold text-dark mb-2">Perhatian!</h5>
                            <p id="posAlertMessage" class="text-muted mb-4">Pesan peringatan akan muncul di sini.</p>
                            <!-- Tombol Tutup -->
                            <button type="button" class="btn btn-warning w-100 fw-bold text-white" data-bs-dismiss="modal">Mengerti</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Alert succes Bootstrap DInamis -->
            <div class="modal fade" id="posAlertSuccesModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <!-- Icon Peringatan -->
                            <div class="text-success mb-3">
                                <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                                
                            </div>
                            <!-- Pesan Error -->
                            <h5 class="modal-title fw-bold text-dark mb-2">Perhatian!</h5>
                            <p id="posAlertSuccessMessage" class="text-success mb-4">Pesan peringatan akan muncul di sini.</p>
                            <!-- Tombol Tutup -->
                            <button type="button" class="btn btn-success w-100 fw-bold text-white" data-bs-dismiss="modal">Mengerti</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Konfirmasi Hapus Tab Bootstrap -->
            <div class="modal fade" id="posConfirmModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <!-- Icon Bahaya -->
                            <div class="text-danger mb-3">
                                <i class="bi bi-exclamation-octagon-fill" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="modal-title fw-bold text-dark mb-2">Hapus Antrean?</h5>
                            <p class="text-muted mb-4">Apakah Anda yakin ingin menghapus seluruh isi <span id="confirmTargetName" class="fw-bold text-danger"></span>?</p>
                            
                            <!-- Pilihan Tombol -->
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-light w-50 fw-bold" data-bs-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-danger w-50 fw-bold" id="btn-confirm-delete">Ya, Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<!-- Modal Konfirmasi Simpan Transaksi -->
<div class="modal fade" id="posCheckoutConfirmModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <!-- Icon Sukses/Proses -->
                <div class="text-primary mb-3">
                    <i class="bi bi-question-circle-fill" style="font-size: 3rem;"></i>
                </div>
                <h5 class="modal-title fw-bold text-dark mb-2">Simpan Transaksi?</h5>
                <p class="text-muted mb-4">Apakah Anda yakin ingin memproses dan menyimpan transaksi untuk <span id="checkoutTargetName" class="fw-bold text-primary"></span>?</p>
                
                <!-- Pilihan Tombol -->
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light w-50 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary w-50 fw-bold" id="btn-submit-checkout">Ya, Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>



        </div>
    </div>
</div>
<!-- Memuat jQuery versi 3.7.1 (Terbaru dan Stabil) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // Taruh ini di file blade POS (.blade.php) sebelum script JS POS kamu dipanggil
    const currentStockPolicy = "{{ \App\Models\Setting::where('key', 'stock_policy')->value('value') ?? '1' }}";
</script>

<script>
$(document).ready(function() {
    // --- MANAJEMEN MULTI-KERANJANG (LOCALSTORAGE) ---
    let carts = JSON.parse(localStorage.getItem('pos_carts')) || { "Nota 1": [] };
    let currentCartKey = localStorage.getItem('pos_current_cart_key') || "Nota 1";
    let selectedMemberId = localStorage.getItem('pos_selected_member_id') || "";
    let selectedSuggestionIndex = -1;
    let searchTimeout = null;
    let tabKeyToDelete = null; // FIX: Deklarasikan variabel ini agar tidak menyebabkan global leak / error undefined

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    const $searchInput = $('#search-product');
    const $suggestionBox = $('#suggestion-box');
    const $inputPay = $('#input-pay');

    // Inisialisasi awal saat halaman dimuat
    initPOS();

    function initPOS() {
        $searchInput.focus();
        
        // FIX: Set value select member dari localStorage jika ada saat reload halaman
        if (selectedMemberId) {
            $('#select-member').val(selectedMemberId);
        }
        
        renderTabs();
        renderCart();
    }

    function saveToStorage() {
        localStorage.setItem('pos_carts', JSON.stringify(carts));
        localStorage.setItem('pos_current_cart_key', currentCartKey);
        localStorage.setItem('pos_selected_member_id', selectedMemberId);
    }

    // --- LOGIKA TAB MULTI-KERANJANG ---
    function renderTabs() {
        const $tabsContainer = $('#pos-tabs');
        let html = '';
        
        Object.keys(carts).forEach(key => {
            const isActive = key === currentCartKey ? 'active' : 'bg-light text-dark';
            const count = carts[key].length;
            html += `
                <li class="nav-item me-2 mb-2 d-flex align-items-center">
                    <button class="nav-link btn-sm ${isActive} position-relative me-1 tab-select" data-key="${key}">
                        ${key}
                        ${count > 0 ? `<span class="badge bg-danger ms-1">${count}</span>` : ''}
                    </button>
                    ${Object.keys(carts).length > 1 ? `
                        <button class="btn btn-sm text-danger p-0 remove-tab" data-key="${key}">
                            <i class="bi bi-x"></i>
                        </button>
                    ` : ''}
                </li>
            `;
        });
        $tabsContainer.html(html);
    }

    // Tambah Nota Baru
    $('#btn-add-cart').on('click', function() {
        let nextNumber = Object.keys(carts).length + 1;
        let newKey = "Nota " + nextNumber;
        
        while (carts[newKey]) {
            nextNumber++;
            newKey = "Nota " + nextNumber;
        }

        carts[newKey] = [];
        currentCartKey = newKey;
        saveToStorage();
        renderTabs();
        renderCart();
    });

    // Pindah Tab Keranjang
    $('#pos-tabs').on('click', '.tab-select', function() {
        currentCartKey = $(this).data('key');
        saveToStorage();
        renderTabs();
        renderCart();
    });

    // Hapus Tab Keranjang
    $('#pos-tabs').on('click', '.remove-tab', function(e) {
        e.stopPropagation(); 
        tabKeyToDelete = $(this).data('key'); 
        
        $('#confirmTargetName').text(tabKeyToDelete);
        const confirmModal = new bootstrap.Modal(document.getElementById('posConfirmModal'));
        confirmModal.show();
    });

    $('#btn-confirm-delete').on('click', function() {
        if (tabKeyToDelete) {
            delete carts[tabKeyToDelete];
            
            if (currentCartKey === tabKeyToDelete) {
                currentCartKey = Object.keys(carts)[0];
            }
            
            saveToStorage();
            renderTabs();
            renderCart();
            
            const modalElement = document.getElementById('posConfirmModal');
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            modalInstance.hide();
            
            tabKeyToDelete = null;
            $searchInput.focus();
        }
    });

    // --- LOGIKA INPUT & SUGESTI ---
    $searchInput.on('keyup', function(e) {
        if ([38, 40, 13].includes(e.keyCode)) return;

        let query = $(this).val().trim();
        selectedSuggestionIndex = -1;

        clearTimeout(searchTimeout);

        if (query.length < 2) {
            $suggestionBox.addClass('d-none');
            return;
        }

        searchTimeout = setTimeout(function() {
            $.get(`/admin/pos/search`, { q: query }, function(data) {
                if (data.length > 0) {
                    renderSuggestions(data);
                    $suggestionBox.removeClass('d-none');
                } else {
                    $suggestionBox.addClass('d-none');
                    $searchInput.val(''); 
                }
            }).fail(function() {
                $suggestionBox.addClass('d-none');
                $searchInput.val(''); 
            });
        }, 200); 
    });

    $searchInput.on('keydown', function(e) {
        const items = $suggestionBox.find('.list-group-item');
        if (e.keyCode === 40) { 
            e.preventDefault();
            selectedSuggestionIndex = (selectedSuggestionIndex + 1) % items.length;
            updateActiveSuggestion(items);
        } else if (e.keyCode === 38) { 
            e.preventDefault();
            selectedSuggestionIndex = (selectedSuggestionIndex - 1 + items.length) % items.length;
            updateActiveSuggestion(items);
        } else if (e.keyCode === 13) { 
            e.preventDefault();
            if (selectedSuggestionIndex > -1) {
                items.eq(selectedSuggestionIndex).click();
            } else if (items.length > 0) {
                items.first().click();
            }
        }
    });

    function renderSuggestions(products) {
        // FIX: Menyematkan data-stock dan data-name ke HTML agar dibaca akurat oleh click event handler
        let html = products.map((product) => `
            <a href="javascript:void(0)" class="list-group-item list-group-item-action py-2 suggestion-item" 
               data-sku="${product.sku}" 
               data-stock="${product.stock}" 
               data-name="${product.name}">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold text-dark">${product.name}</div>
                        <small class="text-muted">${product.sku} | Stok: ${product.stock}</small>
                    </div>
                    <div class="text-primary fw-bold">
                        Rp ${parseFloat(product.price_common).toLocaleString('id-ID')}
                    </div>
                </div>
            </a>
        `).join('');
        $suggestionBox.html(html);
    }

    $suggestionBox.on('click', '.suggestion-item', function() {
        const sku = $(this).data('sku');
        const stock = parseInt($(this).data('stock')) || 0;
        const name = $(this).data('name') || 'Produk';

        // Validasi Opsi 1 (Stok Ketat) saat memilih produk dari kotak pencarian
        if (typeof currentStockPolicy !== 'undefined' && currentStockPolicy === '1') {
            if (stock <= 0) {
                showAlert(`Gagal menambah barang! Stok untuk '${name}' sudah habis.`);
                return; 
            }
        }

        selectProduct(sku);
    });

    function updateActiveSuggestion(items) {
        items.removeClass('active bg-primary text-white');
        if (selectedSuggestionIndex > -1) {
            items.eq(selectedSuggestionIndex).addClass('active bg-primary text-white');
        }
    }

    function selectProduct(sku) {
        $.get(`/admin/pos/find-product/${sku}`, function(result) {
            if (result.success) {
                addToCart(result.data);
                resetSearch();
            }
        });
    }

    function resetSearch() {
        $searchInput.val('').focus();
        $suggestionBox.addClass('d-none');
        selectedSuggestionIndex = -1;
    }

    // --- LOGIKA PROSES KERANJANG AKTIF ---
    function addToCart(product) {
        let activeCart = carts[currentCartKey];
        let exists = activeCart.find(item => item.id === product.id);

        if (exists) {
            // FIX: Cek kebijakan stok saat menambah jumlah via scan ulang produk yang sama
            if (currentStockPolicy === '1' && exists.qty >= product.stock) {
                showAlert(`Stok tidak mencukupi! Maksimal stok untuk ${product.name} adalah ${product.stock}`);
                return;
            }
            exists.qty++;
        } else {
            activeCart.push({
                id: product.id,
                name: product.name,
                sku: product.sku,
                price: product.prices.common,
                price_type: 'common',
                prices: product.prices,
                stock: product.stock, // FIX: Menyimpan info master stok ke dalam data cart item browser
                qty: 1
            });
        }
        saveToStorage();
        renderTabs(); 
        renderCart();
    }

    function renderCart() {
        const $tableBody = $('#cart-table');
        let activeCart = carts[currentCartKey] || [];

        if(activeCart.length === 0) {
            $tableBody.html(`<tr><td colspan="6" class="text-center py-4 text-muted">Keranjang kosong</td></tr>`);
            calculateSummary();
            updateMemberUI();
            return;
        }

        let html = activeCart.map((item, index) => `
            <tr class="align-middle">
                <td>
                    <div class="fw-bold">${item.name}</div>
                    <small class="text-muted">${item.sku}</small>
                </td>
                <td>
                    <select class="form-select form-select-sm cart-price-type" data-index="${index}">
                        <option value="common" ${item.price_type === 'common' ? 'selected' : ''}>Umum</option>
                        <option value="member" ${item.price_type === 'member' ? 'selected' : ''}>Member</option>
                        <option value="wholesale" ${item.price_type === 'wholesale' ? 'selected' : ''}>Grosir</option>
                    </select>
                </td>
                <td>Rp ${item.price.toLocaleString('id-ID')}</td>
                <td width="100">
                    <input type="number" 
                        class="form-control form-control-sm cart-qty" 
                        data-index="${index}" 
                        value="${item.qty}" 
                        min="1" 
                        max="${item.stock}">
                </td>
                <td class="text-end fw-bold">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</td>
                <td class="text-center">
                    <button class="btn btn-link text-danger p-0 remove-item" data-index="${index}">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                </td>
            </tr>
        `).join('');
        
        $tableBody.html(html);
        calculateSummary();
        updateMemberUI();
    }

    // Perubahan Tipe Harga di Tabel
    $('#cart-table').on('change', '.cart-price-type', function() {
        const index = $(this).data('index');
        const type = $(this).val();
        let activeCart = carts[currentCartKey];
        
        activeCart[index].price_type = type;
        activeCart[index].price = activeCart[index].prices[type];
        
        saveToStorage();
        renderCart();
    });

    // Perubahan Qty langsung dari input tabel
    $('#cart-table').on('change keyup', '.cart-qty', function() {
        const index = $(this).data('index');
        let activeCart = carts[currentCartKey] || [];
        let item = activeCart[index];
        if(!item) return;

        let val = parseInt($(this).val());
        let maxStock = parseInt(item.stock) || 0;

        if (currentStockPolicy === '1' && val > maxStock) {
            showAlert(`Stok tidak mencukupi! Maksimal stok untuk ${item.name} adalah ${maxStock}`);
            val = maxStock;
            $(this).val(maxStock);
        }
        
        if (val < 1 || isNaN(val)) { 
            val = 1; 
        }

        item.qty = val;
        saveToStorage();
        
        // FIX: Mencegah loop infinity/double-render, kita panggil hitungan ringkasan saja
        const subtotal = activeCart.reduce((sum, i) => sum + (i.price * i.qty), 0);
        $(`#cart-table tr:eq(${index}) td:eq(4)`).text('Rp ' + (item.price * val).toLocaleString('id-ID'));
        calculateSummary();
        updateMemberUI();
    });

    // Hapus Item dari Keranjang
    $('#cart-table').on('click', '.remove-item', function() {
        const index = $(this).data('index');
        carts[currentCartKey].splice(index, 1);
        
        saveToStorage();
        renderTabs();
        renderCart();
    });

    // --- KELOLA TOTAL & FORMAT RUPIAH ---
    $inputPay.on('keyup input', function() {
        let rawValue = $(this).val().replace(/[^0-9]/g, '');
        if (rawValue === '') {
            $(this).val('');
        } else {
            let formattedValue = parseInt(rawValue).toLocaleString('id-ID'); // FIX: Menggunakan formatter bawaan JS agar ringan
            $(this).val(formattedValue);
        }
        calculateSummary();
    });


// Listener saat tipe diskon berubah (Rp ke % atau sebaliknya)
$(document).on('change', '#discount-type', function() {
    $('#input-discount').val('0'); // Reset nilai saat tipe ditukar
    calculateSummary();
    $('#input-discount').focus();
});

// Listener untuk memformat input diskon secara realtime
$(document).on('keyup input', '#input-discount', function() {
    const type = $('#discount-type').val();
    let rawValue = $(this).val().replace(/[^0-9]/g, '');

    if (rawValue === '' || rawValue === '0') {
        $(this).val('0');
    } else {
        if (type === 'percentage') {
            // Jika persen, batasi maksimal 100%
            let percentValue = parseInt(rawValue);
            if (percentValue > 100) percentValue = 100;
            $(this).val(percentValue);
        } else {
            // Jika nominal, format menjadi ribuan lokal (contoh: 15.000)
            let formattedValue = parseInt(rawValue).toLocaleString('id-ID');
            $(this).val(formattedValue);
        }
    }
    
    calculateSummary();
});


function calculateSummary() {
    let activeCart = carts[currentCartKey] || [];
    const subtotal = activeCart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    
    // Ambil input diskon dan tipinya
    const discountType = $('#discount-type').val() || 'nominal';
    const rawDiscount = unformatRupiahToNumber($('#input-discount').val());
    
    // VARIABEL UNTUK MENAMPUNG POTONGAN RUPIAH ASLI
    let discountAmount = 0;

    if (discountType === 'percentage') {
        // Jika persen: (Subtotal * nilai persen) / 100
        discountAmount = Math.round((subtotal * rawDiscount) / 100);
    } else {
        // Jika nominal langsung ambil nilai murninya
        discountAmount = rawDiscount;
    }

    // Ambil data pembayaran dan status
    const payAmount = unformatRupiahToNumber($('#input-pay').val());
    const paymentStatus = $('#payment-status').val() || 'lunas';

    // Grand total dipotong oleh total rupiah diskon yang sudah dihitung
    const grandTotal = Math.max(0, subtotal - discountAmount);

    let change = 0;
    let debt = 0;

    if (paymentStatus === 'kredit') {
        debt = Math.max(0, grandTotal - payAmount);
        $('#box-debt').removeClass('d-none');
        $('#label-pay').text('Bayar Awal (DP / Uang Muka)');
        change = 0; 
    } else {
        change = Math.max(0, payAmount - grandTotal);
        $('#box-debt').addClass('d-none');
        $('#label-pay').text('Total Bayar (Uang Diterima)');
    }

    // RENDER KE TAMPILAN SUMMARY BOX
    $('#text-subtotal').text('Rp ' + subtotal.toLocaleString('id-ID'));
    $('#text-discount').text('-Rp ' + discountAmount.toLocaleString('id-ID')); // Menampilkan total potongan rupiah
    $('#text-grand-total').text('Rp ' + grandTotal.toLocaleString('id-ID'));
    $('#display-total').text('Rp ' + grandTotal.toLocaleString('id-ID'));
    $('#text-debt').text('Rp ' + debt.toLocaleString('id-ID'));
    
    // Render kembalian
    if (change > 0) {
        $('#display-change').text('Rp ' + change.toLocaleString('id-ID')).removeClass('text-danger').addClass('text-success');
    } else {
        $('#display-change').text('Rp 0').removeClass('text-success').addClass('text-danger');
    }
}

        // 1. KHUSUS UNTUK INPUT BAYAR: Mengatur format ribuan otomatis saat mengetik
        $('#input-pay').on('keyup input', function() {
            let rawValue = $(this).val().replace(/[^0-9]/g, '');
            
            if (rawValue === '' || rawValue === '0') {
                $(this).val('0');
            } else {
                // Format angka murni menjadi ribuan lokal (contoh: 12.000)
                let formattedValue = parseInt(rawValue).toLocaleString('id-ID');
                $(this).val(formattedValue);
            }
            
            // Jalankan hitung kalkulasi subtotal & kembalian
            calculateSummary();
        });

        // 2. KHUSUS UNTUK DISKON & STATUS BAYAR: Cukup panggil kalkulasi saja saat nilainya berubah
        $(document).on('input change', '#input-discount, #payment-status', function() {
            calculateSummary();
        });

        // 3. BONUS FITUR: Supaya kasir tidak lelah menghapus angka '0' manual saat kolom diklik
        $('#input-pay').on('focus', function() {
            if ($(this).val() === '0') {
                $(this).val('');
            } else {
                this.select(); // Otomatis memblok teks jika sudah ada isinya
            }
        }).on('blur', function() {
            if ($(this).val().trim() === '') {
                $(this).val('0');
            }
        });

    // --- BUTTON CHECKOUT & TRIGGER MODAL ---
    $('#btn-checkout').on('click', function() {
        processCheckout();
    });

    $(document).on('keydown', function(e) {
        if (e.keyCode === 121) { // F10
            e.preventDefault();
            processCheckout();
        }
        if (e.keyCode === 119) { // F8
            e.preventDefault();
            $('#input-pay').focus();
        }
    });

    function processCheckout() {
        let activeCart = carts[currentCartKey] || [];
        
        if (activeCart.length === 0) {
            showAlert('Keranjang belanja masih kosong!');
            $searchInput.focus();
            return;
        }

        // 1. Hitung subtotal murni keranjang
        const subtotal = activeCart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        
        // 2. Ambil nilai mentah dari input HTML (gunakan fallback string kosong jika undefined/null)
        const rawDiscount = $('#input-discount').val() || '0';
        const rawPay = $('#input-pay').val() || '0';
        
        // 3. Paksa konversi ke angka murni lewat unformatRupiahToNumber
        const discount   = unformatRupiahToNumber(rawDiscount);
        const pay        = unformatRupiahToNumber(rawPay);
        const grandTotal = Math.max(0, subtotal - discount);
        
        const paymentStatus = $('#payment-status').val() || 'lunas';
        const tanggal= $('#tanggal').val();
        
        // DEBUGGING LOG: Buka inspect (F12) di browser untuk melihat perbandingan angka aslinya jika masih macet
        console.log("=== Pengecekan Validasi Checkout ===");
        console.log("Subtotal    :", subtotal);
        console.log("Diskon      :", discount);
        console.log("Grand Total :", grandTotal);
        console.log("Uang Bayar  :", pay);
        console.log("Status      :", paymentStatus);
        console.log("Tanggal      :", tanggal);
         if (tanggal === '') {
            
                showAlert(`Tanggal Transaksi Harus Di Isi!`);
                $('#tanggal').focus();
                return;
           
        }
        // 4. Eksekusi Validasi Ketat Metode Lunas
        if (paymentStatus === 'lunas') {
            if (pay < grandTotal) {
                showAlert(`Uang pembayaran kurang! Total tagihan adalah Rp ${grandTotal.toLocaleString('id-ID')}, sedangkan uang yang dimasukkan baru Rp ${pay.toLocaleString('id-ID')}.`);
                $('#input-pay').focus();
                return;
            }
        }

        // Jika lolos validasi, tampilkan modal konfirmasi belanja
        $('#checkoutTargetName').text(currentCartKey);
        const checkoutModal = new bootstrap.Modal(document.getElementById('posCheckoutConfirmModal'));
        checkoutModal.show();
    }

    // TAHAP EKSEKUSI DATA KE CONTROLLER LARAVEL VIA AJAX
    $('#btn-submit-checkout').on('click', function() {
        let activeCart = carts[currentCartKey] || [];
       
        const subtotal = activeCart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const discount = unformatRupiahToNumber($('#input-discount').val());
        const pay = unformatRupiahToNumber($('#input-pay').val());
        const paymentMethod = $('#payment-method').val() || 'cash';
        const paymentStatus = $('#payment-status').val() || 'lunas';
       const tanggal= $('#tanggal').val();
        // alert(paymentStatus);

        let currentMemberId = $('#select-member').val() || "";

        $(this).prop('disabled', true).text('Memproses...');

        $.post('/admin/pos/store/penjualan', {
            cart: activeCart,
            total_price: subtotal,       
            discount_amount: discount,   
            pay_amount: pay,             
            payment_method: paymentMethod, 
            payment_status: paymentStatus, 
            member_id: currentMemberId,
            tanggal:tanggal


        }, function(res) {
            if (res.success) {
                // console.log(res.date);
                const modalElement = document.getElementById('posCheckoutConfirmModal');
                const modalInstance = bootstrap.Modal.getInstance(modalElement);
                modalInstance.hide();


                localStorage.removeItem('pos_selected_member');
                $('#select-member').val('').trigger('change.select2');

                // 2. BUAT URL MANUAL BERDASARKAN ID/KODE DARI BACKEND
                // Pastikan variabel res.data.id sesuai dengan struktur JSON respon backend kamu
                if (res.data && res.data.id) {
                    let idTransaksi = res.data.id;
                    let urlCetakManual = '/admin/pos/print/' + idTransaksi; // <-- Sesuaikan path ini dengan web.php kamu

                    // Buka jendela baru dengan ukuran pas untuk struk thermal
                    const printWindow = window.open(
                        urlCetakManual, 
                        '_blank', 
                        'width=450,height=650,top=100,left=100,menubar=no,toolbar=no,location=no,status=no'
                    );
                    
                    if (printWindow) {
                        printWindow.focus();
                    }
                } else {
                    console.error("ID Transaksi tidak ditemukan dalam respon backend untuk mencetak nota.");
                }

                // 3. TAMPILKAN NOTIFIKASI SUKSES KAMU
                showAlertSuccess('Transaksi Berhasil Simpan!');

                
                delete carts[currentCartKey];
                if (Object.keys(carts).length === 0) {
                    carts["Nota 1"] = [];
                }
                currentCartKey = Object.keys(carts)[0];
                
                $('#input-pay').val('');
                $('#input-discount').val('0');
                $('#payment-method').val('cash');
                $('#payment-status').val('lunas');
                
                selectedMemberId = "";
                localStorage.removeItem('pos_selected_member_id');
                
                saveToStorage();
                location.reload();
            } else {
                showAlert('Gagal menyimpan transaksi: ' + res.message);
                $('#btn-submit-checkout').prop('disabled', false).text('Ya, Simpan');
            }
        }).fail(function(xhr) {
            let errorText = "Terjadi kesalahan sistem.";
            if(xhr.responseJSON && xhr.responseJSON.message){
                errorText = xhr.responseJSON.message;
            }
            showAlert("Gagal Transaksi: " + errorText);
            $('#btn-submit-checkout').prop('disabled', false).text('Ya, Simpan');
        });
    });

    // --- UTALITAS UTILS ---
   function unformatRupiahToNumber(stringAmount) {
    if (!stringAmount) return 0;
    // Menghapus semua karakter selain angka murni (0-9)
    let cleanNumber = stringAmount.toString().replace(/[^0-9]/g, "");
    return parseInt(cleanNumber) || 0;
}

    function showAlert(message) {
        $('#posAlertMessage').text(message);
        const myModal = new bootstrap.Modal(document.getElementById('posAlertModal'));
        myModal.show();
    }
    function showAlertSuccess(message) {
        $('#posAlertSuccessMessage').text(message);
        const myModal = new bootstrap.Modal(document.getElementById('posAlertSuccesModal'));
        myModal.show();
    }

    $(document).on('click', function(e) {
        if (!$searchInput.is(e.target) && !$suggestionBox.is(e.target) && $suggestionBox.has(e.target).length === 0) {
            $suggestionBox.addClass('d-none');
        }
    });

    // --- MANAJEMEN MEMBER ---
// Inisialisasi Pencarian Member via Select2


$('#select-member').select2({
        theme: 'bootstrap-5',
        placeholder: '-- Pelanggan Umum --',
        allowClear: true,
        width: '70%',
        matcher: function(params, data) {
            if ($.trim(params.term) === '') {
                return data;
            }
            if (typeof data.text === 'undefined' || data.id === '') {
                return null;
            }
            let searchTerm = params.term.toLowerCase();
            let optionText = data.text.toLowerCase();

            if (optionText.indexOf(searchTerm) > -1) {
                return data;
            }
            return null;
        }
    });

    // 2. KUNCI MEMORI MEMBER SAAT REFRESH (Penyebab otomatis balik ke Dimas)
    let savedMemberId = localStorage.getItem('pos_selected_member');
    if (savedMemberId !== null) {
        // Ambil data lama, set ke select, dan trigger pembaruan visual Select2
        $('#select-member').val(savedMemberId).trigger('change.select2');
    } else {
        // Jika tidak ada data tersimpan, paksa default ke Pelanggan Umum
        $('#select-member').val('').trigger('change.select2');
    }
    // Update tampilan box poin pertama kali saat halaman dimuat
    updateMemberUI();


    // 3. EVENT HANDLER: KETIKA MEMBER DIUBAH / DIKOSONGKAN
    $('#select-member').on('change', function() {
        const memberId = $(this).val();
        const selectedOption = $(this).find(':selected');
        const points = selectedOption.data('points') || 0;
        
        console.log("=== Member Terpilih ===");
        console.log("ID Member   :", memberId || "Pelanggan Umum");
        console.log("Poin Member :", points);

        // Simpan / hapus status dari memori browser berdasarkan pilihan kasir
        if (memberId) {
            localStorage.setItem('pos_selected_member', memberId);
        } else {
            localStorage.removeItem('pos_selected_member');
        }

        // Jalankan fungsi hitung poin bawaan jika ada
        if (typeof calculatePoints === 'function') {
            calculatePoints(points); 
        }

        // Sinkronkan tampilan Box Informasi Poin di kanan/bawah layar
        updateMemberUI();
    });


    // 4. SUBMIT FORM: TAMBAH MEMBER BARU VIA AJAX ASYNC
    $('#form-add-member').on('submit', function(e) {
        e.preventDefault(); 

        const $btnSave = $('#btn-save-member');
        $btnSave.prop('disabled', true).text('Menyimpan...');

        let memberData = {
            name: $('#member-name').val(),
            phone: $('#member-phone').val()
        };

        // Kirim data ke backend Laravel
        $.post('/admin/pos/store-member', memberData, function(res) {
            if (res.success) {
                // SINKRONISASI FORMAT: Samakan format teks agar pencarian No.Telp member baru ini langsung aktif
                let phoneDisplay = res.data.phone ? res.data.phone : 'Tidak ada No.Telp';
                let optionText = `${res.data.name} | ${phoneDisplay} (${res.data.member_code})`;

                // Buat elemen objek option baru
                let newOption = new Option(optionText, res.data.id, true, true);
                
                // Pasang atribut pendukung untuk data poin & nomor telepon murni
                $(newOption).attr('data-points', 0);
                $(newOption).attr('data-phone', res.data.phone);

                // Masukkan ke dalam DOM select dan trigger event change agar tersimpan ke localStorage
                $('#select-member').append(newOption).trigger('change');

                // Reset Input form modal dan sembunyikan modalnya
                $('#form-add-member')[0].reset();
                const memberModalElement = document.getElementById('addMemberModal');
                const memberModalInstance = bootstrap.Modal.getInstance(memberModalElement);
                memberModalInstance.hide();

                // Kembalikan fokus kursor ke pencarian barang utama POS
                if (typeof $searchInput !== 'undefined') {
                    $searchInput.focus();
                }
            }
            $btnSave.prop('disabled', false).text('Simpan');
        }).fail(function(xhr) {
            let errMsg = 'Terjadi kesalahan sistem.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errMsg = xhr.responseJSON.message;
            }
            // Gunakan fallback alert bawaan browser jika fungsi showAlert belum di-include
            if (typeof showAlert === 'function') { showAlert(errMsg); } else { alert(errMsg); }
            $btnSave.prop('disabled', false).text('Simpan');
        });
    });

    function updateMemberUI() {
    let activeCart = carts[currentCartKey] || [];
    const subtotal = activeCart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    
    // Gunakan logika diskon fleksibel (Nominal/Persen) milikmu
    const discountType = $('#discount-type').val() || 'nominal';
    const rawDiscount = unformatRupiahToNumber($('#input-discount').val()) || 0;
    let discountAmount = discountType === 'percentage' ? Math.round((subtotal * rawDiscount) / 100) : rawDiscount;

    const grandTotal = Math.max(0, subtotal - discountAmount); 
    
    let currentSelect = $('#select-member').val();
    
    if (currentSelect && currentSelect !== "") {
        // Ambil data poin awal dari properti data-points opsi terpilih
        let currentPoints = $('#select-member').find(':selected').attr('data-points') || 0;
        currentPoints = parseInt(currentPoints);
        
        // Aturan Toko: Setiap kelipatan Rp 10.000 mendapatkan 1 Poin belanja
        let newPoints = Math.floor(grandTotal / 10000) || 0;

        $('#current-member-points').text(currentPoints.toLocaleString('id-ID'));
        $('#estimated-new-points').text('+' + newPoints.toLocaleString('id-ID') + ' Poin');
        
        $('#member-info-box').removeClass('d-none').show(); 
    } else {
        // Sembunyikan box informasi jika tipenya Pelanggan Umum
        $('#member-info-box').addClass('d-none').hide();
    }
}

 

});
</script>
@endsection