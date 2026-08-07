@extends('admin.layouts.appchart') <!-- Pastikan mengacu ke layout utama kamu -->
@php
    $title='POS'
@endphp
@section('content')
@include('admin.pos.alerts.alerts')
<style>
    /* Mengatur ukuran dan tampilan scrollbar horizontal agar super minimalis */
.custom-scrollbar::-webkit-scrollbar {
    height: 4px; /* Membuat tinggi baris scrollbar menjadi sangat tipis */
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9; /* Warna dasar jalur scrollbar (abu-abu sangat terang) */
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1; /* Warna batang slider scrollbar */
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8; /* Warna batang saat kursor diarahkan ke scrollbar */
}

/* Standar untuk browser Firefox */
.custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f1f5f9;
}

/* Memastikan teks di dalam tombol sm tidak terlalu besar */
.filter-category.btn-sm {
    font-size: 0.85rem;
    font-weight: 500;
    white-space: nowrap; /* Mencegah teks kategori panjang patah ke bawah */
}

/* Warna Lencana Kategori Custom */
.bg-orange { background-color: #ff7e3b !important; }
.fs-8 { font-size: 0.75rem !important; }
.btn-white { background-color: #ffffff; border-color: #e2e8f0; }

/* Efek Hover Sentuhan Modern pada Kartu Produk */
.product-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    cursor: pointer;
}
.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
}

#search-pos:focus {
    /* Mengubah warna border dasar saat fokus */
    border: 1px solid #3b82f6 !important; 
    
    /* Membuat efek border menyala (glow effect) lembut berwarna biru */
    box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25) !important;
    
    /* Memastikan background tetap bersih dan transisi halus */
    background-color: #fff !important;
    outline: 0;
    transition: box-shadow 0.2s ease-in-out, border-color 0.2s ease-in-out;
}
/* Tombol Radio Pembayaran Custom */
.btn-check:checked + .btn-outline-primary {
    background-color: #eff6ff !important;
    color: #1e40af !important;
    border-color: #1e40af !important;
}

/* Mengatasi bullet points pecah pada Select2 */
    .select2-container--default .select2-selection--single {
        border: 1px solid #dee2e6 !important;
        height: calc(1.5em + 0.5rem + 2px) !important; /* Menyesuaikan form-control-sm */
        padding: 0.25rem 0.5rem !important;
        font-size: .875rem !important;
        border-radius: 0.375rem !important;
    }
    .select2-container .select2-selection--single .select2-selection__rendered {
        padding-left: 0 !important;
        line-height: 1.5 !important;
    }
    .select2-container .select2-selection--single .select2-selection__arrow {
        height: 31px !important;
    }
    .select2-dropdown {
        border: 1px solid #dee2e6 !important;
        z-index: 1050 !important;
    }
    /* Menghilangkan tanda list peluru */
    .select2-results__options {
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
</style>
<div class="container-fluid min-vh-100 p-4">
    <div class="row g-4">        
        <div class="col-lg-8">
            <div class="mb-3">               
                <div class="input-group input-group-lg shadow-sm rounded overflow-hidden">
                    {{-- <span class="input-group-text bg-white border-0 text-muted" style="margin-top:-21px">
                        <i class="bi bi-search"></i></span> --}}
                    <input type="search" id="search-pos" class="form-control border-0 fs-6" placeholder="Cari barcode / nama produk (F2)..." autofocus>
                </div>
            </div>

            <div class="d-flex flex-nowrap gap-2 overflow-x-auto pb-2 mb-3 custom-scrollbar" style="-webkit-overflow-scrolling: touch; width: 100%;">
                
                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 filter-category active flex-shrink-0" data-id="">
                    Semua produk
                </button>
                
                @foreach($categories as $category)
                    <button type="button" class="btn btn-sm btn-white text-secondary bg-white border shadow-sm rounded-pill px-3 filter-category flex-shrink-0" data-id="{{ $category->id }}">
                        {{ $category->name }}
                    </button>
                @endforeach

            </div>

           <div class="row g-3" id="product-grid" style="max-height: 70vh; overflow-y: auto;">
</div>
        </div>

        <div class="col-lg-4">


            <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                    <ul class="nav nav-pills gap-1 flex-nowrap overflow-x-auto custom-scrollbar" id="pos-tabs-container" style="max-width: 85%;">
                        </ul>
                    <button type="button" class="btn btn-sm btn-primary rounded-circle p-1 d-flex align-items-center justify-content-center" id="btn-add-tab" style="width: 28px; height: 28px;" title="Tambah Antrean (F4)">
                        <i class="bi bi-plus-lg fw-bold" style="margin-top:-8px"></i>
                    </button>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="fw-bold mb-0 text-dark">Detail Transaksi</h5>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 fs-7" id="cart-count">0 Item</span>
                </div>

                <div class="mb-3">
                    <label class="small text-secondary fw-semibold mb-1 d-block">Tipe Harga Pelanggan:</label>
                    <select class="form-select form-select-sm bg-light fw-bold text-primary border-0 shadow-sm" id="price-type-select">
                        <option value="price_common" selected>Harga Umum (Retail)</option>
                        <option value="price_member">Harga Member</option>
                        <option value="price_wholesale">Harga Grosir</option>
                    </select>
                </div>

                <div class="mb-3">
                     <div class="d-flex justify-content-between mb-2 small text-secondary">
                        <span>Pilih Member (Opsional) </span>
                        <span>
                            <button class="btn btn-sm btn-success text-end" id="btn-modal-member" data-bs-toggle="modal" data-bs-target="#addMemberModal" title="Tambah Member Baru">
                                Baru  <i class="bi bi-person-plus-fill"></i>
                            </button>
                        </span>
                    </div>
                    <label class="small text-secondary ">
                    </label>
                    <select class="form-select form-select-sm" id="select-member" style="width: 100%;">
                        <option value="">-- Bukan Member (Pelanggan Umum) --</option>
                        @foreach($members ?? [] as $member)
                            <option value="{{ $member->id }}">{{ $member->name }} - {{ $member->phone ?? '-' }}</option>
                        @endforeach
                    </select>

   @include('admin.pos.modalmemberadd')
                </div>

                <div class="flex-grow-1 overflow-y-auto mb-3" id="cart-items" style="max-height: 280px; min-height: 200px;">
                </div>
                
                <div class="border-top pt-3">
                
                    
                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-5">
                            <span class="small text-secondary">Diskon</span>
                        </div>
                        <div class="col-7">
                            <div class="input-group input-group-sm">
                                <select class="form-select border-end-0 bg-warning text-white" id="discount-type" style="max-width: 70px;">
                                    <option value="percentage">%</option>
                                    <option value="fixed">Rp</option>
                                </select>
                                <input type="number" id="discount-value" class="form-control bg-warning text-white text-end" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3 border-top pt-2">
                        <span class="fw-bold text-dark mt-1">Total bayar</span>
                        <span class="fw-bolder text-primary fs-4" id="label-grandtotal">Rp 0</span>
                    </div>

                    <div class="mb-3">
                        <label class="small text-secondary fw-semibold mb-1 d-block">Jenis Transaksi:</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="transaction_type" id="type-tunai" value="tunai" checked>
                                <label class="btn btn-sm btn-outline-primary w-100 py-2 fw-semibold" for="type-tunai">
                                    <i class="bi bi-wallet2 me-1"></i> Tunai (Langsung)
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="transaction_type" id="type-kredit" value="kredit">
                                <label class="btn btn-sm btn-outline-primary w-100 py-2 fw-semibold" for="type-kredit">
                                    <i class="bi bi-calendar-event me-1"></i> Kredit / Tempo
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="payment-method-container" class="mb-3">
                        <label class="small text-secondary fw-semibold mb-1 d-block" id="label-method-title">Metode Pembayaran:</label>
                        <div class="row g-2">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="pay-cash" value="cash" checked>
                                <label class="btn btn-sm btn-outline-secondary w-100 py-2" for="pay-cash">Cash</label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="pay-transfer" value="transfer">
                                <label class="btn btn-sm btn-outline-secondary w-100 py-2" for="pay-transfer">Transfer</label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="pay-qris" value="qris">
                                <label class="btn btn-sm btn-outline-secondary w-100 py-2" for="pay-qris">QRIS</label>
                            </div>
                        </div>
                    </div>

                    <div id="cash-calculation-container">
                        <div class="mb-2">
                            <label class="small text-secondary fw-semibold mb-1 d-block" id="label-pay-title">Jumlah Bayar / Uang Diterima:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold text-secondary">Rp</span>
                                <input type="text" id="input-pay-amount" class="form-control form-control-lg fw-bold text-end text-success" placeholder="0" style="font-size: 1.25rem;">
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-1 mb-3 justify-content-between" id="fast-money-buttons">
                            <button type="button" class="btn btn-xs btn-light border flex-grow-1 btn-fast-cash" data-amount="pas">Uang Pas</button>
                            <button type="button" class="btn btn-xs btn-light border flex-grow-1 btn-fast-cash" data-amount="20000">20k</button>
                            <button type="button" class="btn btn-xs btn-light border flex-grow-1 btn-fast-cash" data-amount="50000">50k</button>
                            <button type="button" class="btn btn-xs btn-light border flex-grow-1 btn-fast-cash" data-amount="100000">100k</button>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light border mb-3">
                            <span class="small fw-semibold text-secondary" id="label-dynamic-status">Uang Kembalian</span>
                            <span class="fw-bolder text-dark fs-5" id="label-change-amount">Rp 0</span>
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary w-100 py-3 fw-bold rounded-3 mb-2 shadow" id="btn-submit-pos">
                        <i class="bi bi-check-circle-fill me-2"></i>Simpan Transaksi (F9)
                    </button>

                    
                    <button type="button" class="btn btn-outline-danger w-100 py-2 small border-0" id="btn-clear-cart">
                        <i class="bi bi-trash me-1"></i> Hapus Keranjang (Esc)
                    </button>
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

$(document).ready(function () {
   let csrfToken = $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val();
});
$(document).ready(function() {
    $('#select-member').select2({
        placeholder: "-- Cari Nama / No.Telepon Member --",
        allowClear: true,
        dropdownParent: $('#select-member').parent() // KUNCI: Menjaga kotak dropdown mekar di posisi yang tepat
    });
});



  // ====================================================
// STATE MANAGEMENT & LOCALSTORAGE MULTI TAB
// ====================================================
let posState = {
    activeTabId: 'tab_1',
    tabs: {
        'tab_1': {
            name: 'Antrean 1',
            cart: [],
            priceType: 'price_common',
            discountValue: 0,
            transactionType: 'tunai', // tambahan baru
            paymentMethod: 'cash',
            payAmount: 0 // tambahan baru
        }
    }
};

// Fungsi memuat data lama dari LocalStorage saat browser direfresh
function loadStateFromStorage() {
    const savedState = localStorage.getItem('mkdev_pos_state');
    if (savedState) {
        try {
            posState = JSON.parse(savedState);
        } catch (e) {
            console.error("Gagal memuat POS state dari storage", e);
        }
    }
}

// Fungsi menyimpan setiap perubahan ke LocalStorage
function saveStateToStorage() {
    localStorage.setItem('mkdev_pos_state', JSON.stringify(posState));
}

// Helper untuk mengambil data tab yang sedang dibuka saat ini
function getCurrentTab() {
    return posState.tabs[posState.activeTabId];
}

let currentCategory = '';
let searchQuery = '';
let currentPage = 1;
let isLoading = false;
let hasMoreData = true;
let globalStockPolicy = 1;

$(document).ready(function() {



    document.addEventListener('keydown', function (event) {
    let targetButtonId = null;

    // Memetakan tombol keyboard ke ID tombol HTML
    switch (event.key) {
        case 'F2':
            event.preventDefault(); // Mencegah fungsi bawaan browser
            targetButtonId = '';
            $('#search-pos').focus();
            break;
        case 'F4':
            event.preventDefault();
            targetButtonId = 'btn-add-tab';
            break;
        case 'F9':
            event.preventDefault();
            targetButtonId = 'btn-submit-pos';
            break;
        case 'Escape': // 'Escape' adalah nama key untuk tombol Esc
            event.preventDefault();
            targetButtonId = 'btn-clear-cart';
            break;
        default:
            return; // Keluar dari fungsi jika tombol yang ditekan tidak terdaftar
    }

    // Eksekusi klik jika tombol ditemukan di halaman dan tidak sedang disabled
    if (targetButtonId) {
        const btn = document.getElementById(targetButtonId);
        if (btn) {
            if (!btn.disabled) {
                btn.click();
            } else {
                console.log(`Tombol ${targetButtonId} sedang dinonaktifkan.`);
            }
        }
    }
});






    // 1. Inisialisasi Data dari Storage
    loadStateFromStorage();
    renderTabsHeader();
    fetchProducts(false);
    applyCurrentTabStateToUI();

    // 2. Filter Kategori & Live Search
    $('.filter-category').on('click', function() {
        $('.filter-category').removeClass('btn-primary text-white').addClass('btn-white text-secondary bg-white');
        $(this).removeClass('btn-white text-secondary bg-white').addClass('btn-primary text-white');
        currentCategory = $(this).data('id');
        fetchProducts(false);
    });

    let searchTimeout;

    $('#search-pos').on('input', function() {
        clearTimeout(searchTimeout);
        searchQuery = $(this).val();
        searchTimeout = setTimeout(() => { fetchProducts(false); }, 300);
    });

    $(window).on('scroll', function() {
        if ($(window).scrollTop() + window.innerHeight >= document.documentElement.scrollHeight - 100) {
            if (!isLoading && hasMoreData) {
                currentPage++;
                fetchProducts(true);
            }
        }
    });

    // 3. Tangkap Event klik Tombol Tambah Produk (+)
    $(document).on('click', '.btn-add-to-cart', function() {
        const item = {
            id: $(this).data('id'),
            name: $(this).data('name'),
            price_common: parseInt($(this).data('price-common')),
            price_member: parseInt($(this).data('price-member')),
            price_wholesale: parseInt($(this).data('price-grosir')),
            stock: parseInt($(this).data('stock'))
        };
        addToCart(item);
    });

    // 4. Logika Aksi Penambahan Tab Baru (+)
    $('#btn-add-tab').on('click', function() {
        const nextId = 'tab_' + (new Date().getTime()); // ID Unik berbasis timestamp
        const totalTabs = Object.keys(posState.tabs).length + 1;
        
        posState.tabs[nextId] = {
            name: 'Antrean ' + totalTabs,
            cart: [],
            priceType: 'price_common',
            discountValue: 0,
            discountType: 'percentage',
            paymentMethod: 'cash'
        };
        
        posState.activeTabId = nextId; // Otomatis pindah ke tab baru
        saveStateToStorage();
        renderTabsHeader();
        applyCurrentTabStateToUI();
        updateProductPriceLabels();
        calculateTotals(); // <-- PANGGIL DISINI
    });

    // 5. Ganti Tab Aktif saat Di-klik
    $(document).on('click', '.switch-pos-tab', function() {
        posState.activeTabId = $(this).data('tab-id');
        saveStateToStorage();
        renderTabsHeader();
        applyCurrentTabStateToUI();
        updateProductPriceLabels();
    });

    // 6. Hapus/Tutup Salah Satu Tab Sampingan
    $(document).on('click', '.close-pos-tab', function(e) {
        e.stopPropagation(); // Mencegah bentrok event klik induk tab
        const targetTabId = $(this).data('tab-id');
        const tabKeys = Object.keys(posState.tabs);
        
        if (tabKeys.length <= 1) {
            showAlert('Minimal harus ada 1 antrean aktif!');
            return;
        }

        delete posState.tabs[targetTabId];

        // Jika tab yang dihapus kebetulan sedang dibuka, oper fokus aktif ke tab pertama yang tersisa
        if (posState.activeTabId === targetTabId) {
            posState.activeTabId = Object.keys(posState.tabs)[0];
        }

        saveStateToStorage();
        renderTabsHeader();
        applyCurrentTabStateToUI();
        updateProductPriceLabels();
    });

    // 7. Pengikat Nilai Inputan Form ke State Tab Aktif
    $('#price-type-select').on('change', function() {
        let currentTab = getCurrentTab();
        currentTab.priceType = $(this).val();
        
        currentTab.cart.forEach(item => {
            item.price_active = item[currentTab.priceType];
        });
        
        saveStateToStorage();
        renderCart();
        updateProductPriceLabels();
    });

    $('#discount-value').on('input', function() {
        getCurrentTab().discountValue = parseInt($(this).val()) || 0;
        saveStateToStorage();
        calculateTotals();
    });

    $('#discount-type').on('change', function() {
        getCurrentTab().discountType = $(this).val();
        saveStateToStorage();
        calculateTotals();
    });

    $('input[name="payment_method"]').on('change', function() {
        getCurrentTab().paymentMethod = $(this).val();
        saveStateToStorage();
    });

// 1. Ketika Tombol "Bersihkan Keranjang/Antrean" Diklik
$('#btn-clear-cart').on('click', function() {
    // Ambil data tab aktif menggunakan fungsi bawaan Anda
    const tabAktif = getCurrentTab();
    
    // Ambil nama atau identifier dari tab tersebut. 
    // (Silakan sesuaikan '.name' atau '.label' atau '.id' sesuai struktur objek tab Anda)
    const namaAntreanAktif = tabAktif.name || 'Antrean Aktif'; 

    // Isi nama antrean ke dalam elemen span di dalam modal
    $('#confirmTargetName').text(namaAntreanAktif);

    // Tampilkan Modal Konfirmasi Bootstrap
    const modalElement = document.getElementById('posConfirmModal');
    const modalInstance = new bootstrap.Modal(modalElement);
    modalInstance.show();
});

// 2. Ketika Tombol "Ya, Hapus" di Dalam Modal Diklik
$('#btn-confirm').on('click', function() {
    // Eksekusi logika pengosongan keranjang Anda
    getCurrentTab().cart = [];
    saveStateToStorage();
    renderCart();

    // Sembunyikan modal setelah berhasil menghapus
    const modalElement = document.getElementById('posConfirmModal');
    const modalInstance = bootstrap.Modal.getInstance(modalElement);
    if (modalInstance) {
        modalInstance.hide();
    }
    
    
});

    // Aksi saat Jenis Transaksi Diubah (Tunai / Kredit)
// Aksi saat Jenis Transaksi Diubah (Tunai / Kredit)
    $('input[name="transaction_type"]').on('change', function() {
        let currentTab = getCurrentTab();
        currentTab.transactionType = $(this).val();
        
        if (currentTab.transactionType === 'kredit') {
            // Sesuaikan label teks panduan kasir ke model DP/Kredit
            $('#label-method-title').text('Metode Pembayaran Muka (DP):');
            $('#label-pay-title').text('Jumlah Bayar Pertama (DP / Uang Muka):');
            $('#label-dynamic-status').text('Sisa Hutang / Piutang');
        } else {
            // Kembalikan ke model Tunai Normal
            $('#label-method-title').text('Metode Pembayaran:');
            $('#label-pay-title').text('Jumlah Bayar / Uang Diterima:');
            $('#label-dynamic-status').text('Uang Kembalian');
        }
        
        saveStateToStorage();
        calculateTotals();
    });

    // Jalankan kalkulasi kembalian sewaktu kasir mengetik uang bayar
    $('#input-pay-amount').on('input', function() {
        // Hapus karakter non-angka agar bisa dihitung secara matematis
        let rawAmount = parseInt($(this).val().replace(/\D/g, '')) || 0;
        
        getCurrentTab().payAmount = rawAmount;
        saveStateToStorage();
        
        // Format inputan layar dengan pemisah ribuan otomatis (Gaya Rupiah)
        $(this).val(formatNumber(rawAmount));
        
        calculateChange();
    });

    // Tangkap klik Tombol Nominal Cepat
    $(document).on('click', '.btn-fast-cash', function() {
        let currentTab = getCurrentTab();
        let grandTotalText = $('#label-grandtotal').text().replace(/\D/g, '');
        let grandTotal = parseInt(grandTotalText) || 0;
        
        let val = $(this).data('amount');
        let finalCash = 0;

        if (val === 'pas') {
            finalCash = grandTotal;
        } else {
            finalCash = parseInt(val);
        }

        currentTab.payAmount = finalCash;
        $('#input-pay-amount').val(formatNumber(finalCash));
        
        saveStateToStorage();
        calculateChange();
    });

});

// ====================================================
// FUNCTIONS RENDERING UI
// ====================================================

// Menggambar Header Navigasi Tab secara Dinamis
function renderTabsHeader() {
    let html = '';
    Object.keys(posState.tabs).forEach(tabId => {
        const tab = posState.tabs[tabId];
        const isActive = tabId === posState.activeTabId;
        const activeClass = isActive ? 'active fw-bold' : 'bg-white border text-secondary';
        const itemCount = tab.cart.reduce((sum, item) => sum + item.qty, 0);

        html += `
            <li class="nav-item position-relative flex-shrink-0" style="margin-right: 4px;">
                <button type="button" class="btn btn-sm ${activeClass} rounded-pill pe-4 ps-3 switch-pos-tab shadow-sm" data-tab-id="${tabId}" style="font-size: 0.8rem; white-space: nowrap;">
                    ${tab.name}
                </button>
                <span class="close-pos-tab position-absolute text-muted hover-danger" data-tab-id="${tabId}" style="top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer; font-size: 0.75rem;">
                    <i class="bi bi-x-lg"></i>
                </span>
            </li>`;
    });
    $('#pos-tabs-container').html(html);
}

// Menyelaraskan Seluruh Isi Nilai Form dengan State Tab yang Dipilih
function applyCurrentTabStateToUI() {
    const currentTab = getCurrentTab();
    
    $('#price-type-select').val(currentTab.priceType);
    $('#discount-value').val(currentTab.discountValue);
    $('#discount-type').val(currentTab.discountType);
    $(`input[name="payment_method"][value="${currentTab.paymentMethod}"]`).prop('checked', true);
    $(`input[name="transaction_type"][value="${currentTab.transactionType}"]`).prop('checked', true);
    
    $('#input-pay-amount').val(currentTab.payAmount > 0 ? formatNumber(currentTab.payAmount) : '');
    
    // Perbarui label secara statis saat tab dipindah
    if (currentTab.transactionType === 'kredit') {
        $('#label-method-title').text('Metode Pembayaran Muka (DP):');
        $('#label-pay-title').text('Jumlah Bayar Pertama (DP / Uang Muka):');
        $('#label-dynamic-status').text('Sisa Hutang / Piutang');
    } else {
        $('#label-method-title').text('Metode Pembayaran:');
        $('#label-pay-title').text('Jumlah Bayar / Uang Diterima:');
        $('#label-dynamic-status').text('Uang Kembalian');
    }
    
    renderCart();
}

function fetchProducts(isAppend = false) {
    if (isLoading) return;
    isLoading = true;
    
    if (!isAppend) {
        currentPage = 1;
        hasMoreData = true;
        $('#product-grid').html('<div class="col-12 text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>');
    } else {
        $('#product-grid').append('<div id="load-more-spinner" class="col-12 text-center py-2"><div class="spinner-border spinner-border-sm text-primary" role="status"></div></div>');
    }

    $.ajax({
        url: '/admin/pos/get-products',
        method: 'GET',
        data: { category_id: currentCategory, search: searchQuery, page: currentPage },
        success: function(response) {
            $('#load-more-spinner').remove();
            if (!isAppend) $('#product-grid').empty();

            globalStockPolicy = response.stock_policy; 
            const products = response.products;
            hasMoreData = response.has_more;

            let html = '';
            if(products.length === 0 && !isAppend) {
                html = `<div class="col-12 text-center py-5 text-muted"><i class="bi bi-box fs-1 d-block mb-2"></i>Produk tidak ditemukan</div>`;
                $('#product-grid').html(html);
            } else {
                products.forEach(product => {
                    let badgeColor = product.category && product.category.name === 'Makanan' ? 'bg-orange' : 'bg-info';
                    let isStockOut = product.stock <= 0;
                    let isStockWarning = product.stock <= product.min_stock;
                    
                    let cardOpacity = '';
                    let stockBadgeHtml = '';
                    let buttonDisabledAttr = '';

                    if (globalStockPolicy === 1) {
                        if (isStockOut) {
                            cardOpacity = 'opacity-50';
                            stockBadgeHtml = `<span class="badge bg-danger position-absolute top-0 start-0 m-2 fs-8">Habis</span>`;
                            buttonDisabledAttr = 'disabled';
                        } else if (isStockWarning) {
                            stockBadgeHtml = `<span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2 fs-8">Kritis</span>`;
                        }
                    } else if (globalStockPolicy === 2 && isStockOut) {
                        stockBadgeHtml = `<span class="badge bg-purple position-absolute top-0 start-0 m-2 fs-8 text-white" style="background-color: #6b21a8;">Minus OK</span>`;
                    }

                    let imgHtml = product.image 
                        ? `<img src="/product/${product.image}" class="card-img-top" style="height: 130px; object-fit: cover;">`
                        : `<div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 130px;"><i class="bi bi-box-seam fs-2"></i></div>`;
                    
                    let infoStokTeks = globalStockPolicy === 3 ? '-' : product.stock;
                    
                    // Gunakan priceType milik tab yang sedang aktif
                    let activePriceDisplay = product[getCurrentTab().priceType];

                    html += `
                        <div class="col-md-4 col-sm-6">
                            <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden position-relative product-card ${cardOpacity}">
                                ${stockBadgeHtml}
                                <span class="position-absolute top-0 end-0 badge m-2 ${badgeColor} text-white fs-8">${product.category ? product.category.name : 'Umum'}</span>
                                ${imgHtml}
                                <div class="card-body p-2 d-flex flex-column justify-content-between">
                                    <div>
                                        <h6 class="fw-bold text-dark text-truncate mb-0 fs-7">${product.name}</h6>
                                        <small class="text-muted fs-8 d-block mb-2">${product.sku}</small>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <div>
                                            <span class="text-primary fw-bold fs-6 label-product-price" 
                                                  data-common="${product.price_common}" 
                                                  data-member="${product.price_member}" 
                                                  data-grosir="${product.price_wholesale}">
                                                Rp ${formatNumber(activePriceDisplay)}
                                            </span>
                                            <small class="text-muted d-block fs-8">Stok: <span class="${isStockWarning && globalStockPolicy === 1 ? 'text-danger fw-bold' : ''}">${infoStokTeks}</span></small>
                                        </div>
                                        <button class="btn btn-primary btn-sm rounded-3 btn-add-to-cart px-2 py-1" 
                                                data-id="${product.id}" 
                                                data-name="${product.name}" 
                                                data-price-common="${product.price_common}" 
                                                data-price-member="${product.price_member}" 
                                                data-price-grosir="${product.price_wholesale}" 
                                                data-stock="${product.stock}"
                                                ${buttonDisabledAttr}>
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>`;
                });
                
                if (isAppend) { $('#product-grid').append(html); } else { $('#product-grid').html(html); }
            }
            isLoading = false;
        },
        error: function() { $('#load-more-spinner').remove(); isLoading = false; }
    });
}

function updateProductPriceLabels() {
    const activePriceType = getCurrentTab().priceType;
    $('.label-product-price').each(function() {
        let price = 0;
        if(activePriceType === 'price_common') price = $(this).data('common');
        if(activePriceType === 'price_member') price = $(this).data('member');
        if(activePriceType === 'price_wholesale') price = $(this).data('grosir');
        $(this).text(`Rp ${formatNumber(price)}`);
    });
}

function addToCart(product) {
    let currentTab = getCurrentTab();
    let existingItem = currentTab.cart.find(item => item.id === product.id);

    if (globalStockPolicy === 1) {
        if (existingItem && existingItem.qty >= product.stock) { return showAlert('Stok tidak mencukupi!'); }
        if (!existingItem && product.stock < 1) { return showAlert('Stok produk ini kosong!'); }
    }

    if (existingItem) {
        existingItem.qty++;
    } else {
        let priceActive = product[currentTab.priceType];
        currentTab.cart.push({ ...product, qty: 1, price_active: priceActive });
    }
    
    saveStateToStorage();
    renderTabsHeader(); // Render ulang header tab untuk memperbarui angka lencana (badge) item
    renderCart();
}

function renderCart() {
    let currentTab = getCurrentTab();
    let html = '';
    
    currentTab.cart.forEach((item, index) => {
        html += `
            <div class="d-flex align-items-center justify-content-between mb-3 bg-light p-2 rounded-3 border-start border-primary border-3">
                <div style="max-width: 60%;">
                    <span class="fw-bold text-dark d-block text-truncate small">${item.name}</span>
                    <small class="text-muted fs-8">Rp ${formatNumber(item.price_active)} x ${item.qty}</small>
                    <span class="d-block fw-bold text-primary small">Rp ${formatNumber(item.price_active * item.qty)}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-white border rounded shadow-sm py-0 px-2" onclick="updateQty(${index}, -1)">-</button>
                    <span class="fw-bold small">${item.qty}</span>
                    <button class="btn btn-sm btn-white border rounded shadow-sm py-0 px-2" onclick="updateQty(${index}, 1)">+</button>
                    <button class="btn btn-link text-danger p-0 ms-2" onclick="removeItem(${index})"><i class="bi bi-trash"></i></button>
                </div>
            </div>`;
    });
    
    $('#cart-items').html(html);
    $('#cart-count').text(`${currentTab.cart.reduce((sum, item) => sum + item.qty, 0)} Item`);
    calculateTotals();
}


function calculateChange() {
    let currentTab = getCurrentTab();
    let grandTotalText = $('#label-grandtotal').text().replace(/\D/g, '');
    let grandTotal = parseInt(grandTotalText) || 0;
    
    let userPay = currentTab.payAmount || 0;

    if (currentTab.transactionType === 'kredit') {
        // --- LOGIKA KREDIT / TEMPO ---
        let remainingDebt = grandTotal - userPay;

        if (remainingDebt <= 0) {
            // Jika kasir menginput nominal DP menyamai atau melebihi total bayar
            $('#label-change-amount').text('Rp 0 (lunas)').addClass('text-success').removeClass('text-danger');
        } else {
            // Sisa hutang yang harus ditagih kemudian hari (Beri warna merah penanda piutang toko)
            $('#label-change-amount').text(`Rp ${formatNumber(remainingDebt)}`).addClass('text-danger').removeClass('text-success');
        }
    } else {
        // --- LOGIKA TUNAI NORMAL ---
        let change = userPay - grandTotal;

        if (change < 0) {
            $('#label-change-amount').text(`- Rp ${formatNumber(Math.abs(change))}`).addClass('text-danger').removeClass('text-success');
        } else {
            $('#label-change-amount').text(`Rp ${formatNumber(change)}`).addClass('text-success').removeClass('text-danger');
        }
    }
}


function updateQty(index, val) {
    let currentTab = getCurrentTab();
    let item = currentTab.cart[index];
    let targetQty = item.qty + val;

    if (targetQty <= 0) {
        currentTab.cart.splice(index, 1);
    } else {
        if (globalStockPolicy === 1 && targetQty > item.stock) {
            showAlert('Batas maksimum stok terlampaui!');
            item.qty = item.stock;
        } else {
            item.qty = targetQty;
        }
    }
    saveStateToStorage();
    renderTabsHeader();
    renderCart();
}

function removeItem(index) {
    getCurrentTab().cart.splice(index, 1);
    saveStateToStorage();
    renderTabsHeader();
    renderCart();
}

function calculateTotals() {
    let currentTab = getCurrentTab();
    if (!currentTab || !currentTab.cart) return;

    // 1. Hitung subtotal kotor
    let subtotal = currentTab.cart.reduce((sum, item) => {
        let price = parseInt(item.price_active) || 0;
        let qty = parseInt(item.qty) || 0;
        return sum + (price * qty);
    }, 0);

    // 2. Amankan nilai input diskon (Pastikan selalu angka murni, default 0)
    let discountValue = parseInt(currentTab.discountValue) || 0;
    
    // 3. Hitung potongan diskonnya
    let discountAmount = currentTab.discountType === 'percentage' 
        ? (subtotal * discountValue / 100) 
        : discountValue;
    
    // 4. Kalkulasi Grand Total bersih
    let grandTotal = Math.max(0, subtotal - discountAmount);

    // 5. Render ke UI dengan format Rupiah
    $('#label-subtotal').text(`Rp ${formatNumber(subtotal)}`);
    $('#label-grandtotal').text(`Rp ${formatNumber(grandTotal)}`);
}

function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}


$('#btn-submit-pos').on('click', function() {

    // alert('dada');
    let csrfToken = $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val();

    let currentTab = getCurrentTab();
    if(currentTab.cart.length === 0) return showAlert('Keranjang masih kosong!');

    // 1. Ambil data pembayaran dan totalan terlebih dahulu
    let userPay = currentTab.payAmount || 0;
    let subtotalKotor = currentTab.cart.reduce((sum, item) => sum + (item.price_active * item.qty), 0);
    let grandTotal = parseInt($('#label-grandtotal').text().replace(/\D/g, '')) || 0;
    
    // Fungsi helper max agar tidak minus
    function max(val1, val2) {
        return val1 > val2 ? val1 : val2;
    }

    // KUNCI PERBAIKAN: Hitung selisih nominal Rupiah asli untuk diskonnya
    let nominalDiskonRupiah = max(0, subtotalKotor - grandTotal); 

    // 2. Validasi Jenis Transaksi Sebelum Kirim AJAX
    // Validasi jika jenisnya tunai (tidak boleh kurang)
    if (currentTab.transactionType === 'tunai' && userPay < grandTotal) {
        showAlert('Maaf, jumlah pembayaran tunai kurang dari total tagihan!');
        return;
    }

    // Validasi jika jenisnya kredit (DP tidak boleh melebihi total belanja)
    if (currentTab.transactionType === 'kredit' && userPay > grandTotal) {
        showAlert('Uang muka (DP) tidak boleh melebihi total nilai tagihan transaksi!');
        return;
    }
        let selectedMemberId = $('#select-member').val() || null;
    // 3. Susun Data Transaksi (Sekarang userPay sudah aman didefinisikan)


    


    
        let dataTransaksi = {
            cart: currentTab.cart.map(item => ({ 
                id: item.id, 
                qty: item.qty, 
                price: item.price_active,
                price_type: currentTab.priceType.replace('price_', ''),
                payment_status: currentTab.transactionType === 'tunai' ? 'lunas' : 'kredit', 
                payment_method: $('input[name="payment_method"]:checked').val(),
            })),
            
            discount_amount: nominalDiskonRupiah, 
            payment_status: currentTab.transactionType, // 'tunai' atau 'kredit'
            payment_method: $('input[name="payment_method"]:checked').val(), 
            pay_amount: userPay,
            member_id: selectedMemberId,
            _token: csrfToken
        };

    // console.log(dataTransaksi);

    // 4. Kirim Data via AJAX
    // 4. Kirim Data via AJAX
    const $btn = $(this); // Simpan konteks tombol

    // Ubah status jadi disabled dan ganti teks (tambahkan spinner biar lebih keren)
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...');
    $.ajax({
        url: '/admin/pos/store',
        method: 'POST',
        data: dataTransaksi,
        success: function(res) {
            if(res.success) {
                
                fetchProducts();
                $btn.prop('disabled', false).html('<i class="bi bi-check-circle-fill me-2"></i>Simpan Transaksi (F9)');
                showAlertSuccess(res.message);
                
                // Reset keranjang pada tab yang baru saja sukses dibayar
                currentTab.cart = [];
                currentTab.payAmount = 0;
                
                saveStateToStorage();
                renderTabsHeader();
                applyCurrentTabStateToUI();
                
                // Opsional: panggil fungsi cetak struk kamu di sini menggunakan res.invoice atau res.data.id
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
            }else {
            // Jika res.success bernilai false (gagal validasi backend dsb)
            $btn.prop('disabled', false).html('<i class="bi bi-check-circle-fill me-2"></i>Simpan Transaksi (F9)');
            showAlert(res.message); 
        }

       },
       error: function(xhr) {
        $btn.prop('disabled', false).html('<i class="bi bi-check-circle-fill me-2"></i>Simpan Transaksi (F9)');
            // MENAMPILKAN ERROR SECARA DETAIL DI CONSOLE LOG
            console.error("=== SERVER ERROR DETECTED ===");
            console.log("Status Code:", xhr.status);
            
            if (xhr.responseJSON) {
                console.log("Error Payload:", xhr.responseJSON);
                
                // Jika backend mengirimkan pesan custom, tampilkan ke alert
                showAlert('Gagal: ' + (xhr.responseJSON.message || 'Terjadi kesalahan sistem.'));
            } else {
                console.log("Raw Response:", xhr.responseText);
                showAlert('Terjadi kesalahan pada server (Error ' + xhr.status + ')');
            }
            console.error("=============================");
        }
    });
});


// 4. SUBMIT FORM: TAMBAH MEMBER BARU VIA AJAX ASYNC
$('#form-add-member').on('submit', function(e) {
    e.preventDefault(); 

    const $btnSave = $('#btn-save-member');
    $btnSave.prop('disabled', true).text('Menyimpan...');

    let memberData = {
        name: $('#member-name').val(),
        phone: $('#member-phone').val(),
        _token: csrfToken// Pastikan token CSRF ikut terkirim
    };

    // Kirim data ke backend Laravel
    $.post('/admin/pos/store-member', memberData, function(res) {
        // Cek secara ketat apakah res sukses dan datanya ada
        if (res && res.success && res.data) {
            
            // AMAN: Antisipasi jika code, name, atau phone bernilai null dari server
            let memberId = res.data.id;
            let memberName = res.data.name ?? 'Tanpa Nama';
            let memberPhone = res.data.phone ? res.data.phone : '-';
            let memberCode = res.data.member_code ?? '';

            // Format teks display disamakan dengan format dropdown utama POS
            let optionText = `${memberName} - ${memberPhone}`;
            if (memberCode) {
                optionText += ` (${memberCode})`;
            }

            // 1. Buat elemen objek option baru
            let newOption = new Option(optionText, memberId, true, true);
            
            // 2. Pasang atribut pendukung
            $(newOption).attr('data-points', 0);
            $(newOption).attr('data-phone', memberPhone);

            // 3. Masukkan ke DOM dan paksa Select2 melakukan re-render murni
            $('#select-member').append(newOption).trigger('change');
            $('#select-member').trigger('change.select2'); // Trigger khusus select2

            // 4. Reset Input form modal
            $('#form-add-member')[0].reset();
            
            // 5. PENUTUPAN MODAL SECARA AMAN (Mencoba 2 cara agar tidak freeze)
            try {
                const memberModalElement = document.getElementById('addMemberModal');
                if (memberModalElement) {
                    const memberModalInstance = bootstrap.Modal.getInstance(memberModalElement) 
                                             || new bootstrap.Modal(memberModalElement);
                    memberModalInstance.hide();
                }
            } catch (modalError) {
                // Alternatif jika object bootstrap mengalami konflik instance modal
                $('#addMemberModal').modal('hide');
            }

            // Kembalikan fokus kursor ke pencarian barang utama POS
            if (typeof $searchInput !== 'undefined' && $searchInput.length) {
                $searchInput.focus();
            } else {
                $('#search-product').focus(); // Fallback ke id input barangmu jika variabel global tidak terbaca
            }

            showAlert('Member baru berhasil ditambahkan!');
        } else {
            showAlert('Gagal: Struktur data dari server tidak sesuai.');
        }
        $btnSave.prop('disabled', false).text('Simpan');
    }).fail(function(xhr) {
        let errMsg = 'Terjadi kesalahan sistem.';
        if (xhr.responseJSON && xhr.responseJSON.message) {
            errMsg = xhr.responseJSON.message;
        }
        
        if (typeof showAlert === 'function') { showAlert(errMsg); } else { showAlert(errMsg); }
        $btnSave.prop('disabled', false).text('Simpan');
    });
});


// SAAT PROSES AJAX POST SIMPAN TRANSAKSI BERHASIL:
// Pastikan kamu membersihkan isi keranjang HANYA PADA TAB YANG AKTIF SAJA
// Lalu panggil saveStateToStorage() dan applyCurrentTabStateToUI() kembali.
</script>
@endsection