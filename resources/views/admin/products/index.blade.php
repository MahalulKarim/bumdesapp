@extends('admin.layouts.app')
@php
    $title='Produk'
@endphp
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex flex-column gap-3 py-3">
            <!-- Baris Atas: Judul Utama & Sisi Kontrol Utama -->
            <div class="d-flex justify-content-between align-items-center w-100">
                
                <div class="col-md-3">
                    <form action="" method="GET" id="form-filter-type">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('category_id'))
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                        @endif

                        <select name="product_type" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Semua Tipe Produk --</option>
                            <option value="produk_jual" {{ request('product_type') == 'produk_jual' ? 'selected' : '' }}>
                                🛒 Produk Jual (POS)
                            </option>
                            <option value="bahan_baku" {{ request('product_type') == 'bahan_baku' ? 'selected' : '' }}>
                                🛠️ Bahan Baku
                            </option>
                        </select>
                    </form>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-primary text-nowrap" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="bi bi-plus-lg"></i> Produk
                    </button>
                    
                    <button type="button" class="btn btn-sm btn-success text-nowrap" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="bi bi-file-earmark-arrow-up"></i> Import
                    </button>

                    <a href="{{ route('admin.products.export', request()->all()) }}" class="btn btn-sm btn-outline-success text-nowrap">
                        <i class="bi bi-file-earmark-arrow-down"></i> Export Excel
                    </a>
                </div>
            </div>

            <!-- Baris Bawah: Filter Kategori & Form Pencarian -->
            <div class="row g-3 align-items-center w-100 m-0 pt-2 border-top">
                <!-- Filter Kategori dengan Scroll Samping -->
                <div class="col-md-7 p-0">
                    <div class="d-flex align-items-center">
                        {{-- <span class="text-muted small fw-bold text-uppercase me-2" style="white-space: nowrap;">Kategori:</span> --}}
                        
                        <div class="d-flex flex-nowrap gap-2 overflow-x-auto pb-1" style="scrollbar-width: thin; -webkit-overflow-scrolling: touch; width: 100%;">
                            <!-- Tombol "Semua" -->
                            <a href="{{ route('admin.products.index', array_merge(request()->except('page'), ['category_id' => ''])) }}" 
                            class="btn btn-sm {{ request('category_id') == '' ? 'btn-primary' : 'btn-outline-primary' }} px-3 rounded text-nowrap">
                                Semua Produk
                            </a>

                            <!-- Perulangan Kategori -->
                            @foreach($categories as $category)
                                <a href="{{ route('admin.products.index', array_merge(request()->except('page'), ['category_id' => $category->id])) }}" 
                                class="btn btn-sm {{ request('category_id') == $category->id ? 'btn-primary' : 'btn-outline-primary' }} px-3 rounded text-nowrap">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Form Pencarian (Sisi Kanan Bawah) -->
                <div class="col-md-5 p-0 d-flex justify-content-md-end">
                    <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex w-100" style="max-width: 350px;">
                        @if(request('category_id'))
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                        @endif
                        
                        <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Cari Nama/SKU..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-sm btn-secondary px-3">Cari</button>
                        
                        @if(request('search') || request('category_id'))
                            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-link text-muted ms-1 text-nowrap align-self-center">Reset</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
 
            <div class="table-responsive">
               <table class="table table-hover table-bordered align-middle"> 
                    <thead class="table-light">
                        <tr>
                            <th width="40" class="text-center">
                                <input type="checkbox" id="check-all-products" class="form-check-input">
                            </th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Harga Modal</th>
                            <th>Harga Umum</th>
                            <th>Harga Member</th>
                            <th>Harga Grosir</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input product-checkbox" 
                                    value="{{ $product->id }}" 
                                    data-sku="{{ $product->sku }}" 
                                    data-name="{{ $product->name }}">
                            </td>
                            <td>
                                <code>{{ $product->sku }}</code>
                                <small>({{ $product->product_type }})</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded border" style="width: 40px; height: 40px; object-fit: cover; background-color: #f8f9fa;">
                                    @else
                                        <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px; min-width: 40px;">
                                            <i class="bi bi-box-seam fs-5"></i>
                                        </div>
                                    @endif
                                    <span class="fw-semibold text-dark">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td>
                                <span class="badge {{ $product->stock <= $product->min_stock ? 'bg-danger' : 'bg-success' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>{{ $product->unit }}</td>
                            <td>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($product->price_common, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($product->price_member, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($product->price_wholesale, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <button class="m-1 btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $product->id }}">Edit</button>
                                <button class="m-1 btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $product->id }}">Hapus</button>
                            </td>
                        </tr>
                        @include('admin.products.modals') 
                        @endforeach
                    </tbody>
                </table>

                    <div id="bulk-action-bar" class="d-none my-3 p-2 bg-light border rounded d-flex justify-content-between align-items-center">
                        <span class="small text-dark fw-bold ms-2" id="checked-count">0 Produk terpilih</span>
                        <button type="button" class="btn btn-sm btn-dark" id="btn-trigger-barcode">
                            🖨️ Cetak Barcode Label (<span id="btn-count">0</span>)
                        </button>
                    </div>
            </div>
            {{ $products->appends(request()->query())->links() }} 

        </div>
    </div>
</div>
<div class="modal fade" id="barcodePrintModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form action="{{ route('admin.products.print_barcode') }}" method="POST" target="_blank">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-dark text-white py-2">
                    <h6 class="modal-title fw-bold">⚙️ Pengaturan Cetak Label Barcode</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-secondary">Tentukan berapa banyak label sticker yang ingin dicetak untuk masing-masing barang terpilih:</p>
                    
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>SKU</th>
                                    <th>Nama Produk</th>
                                    <th width="150" class="text-center">Jumlah Rangkap (Pcs)</th>
                                </tr>
                            </thead>
                            <tbody id="barcode-modal-list">
                                </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold">Mulai Cetak / Print</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tambah --}}
@include('admin.products.modal_add')
@include('admin.products.modal_import')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
    $(document).ready(function() {
    // 1. Aksi Check All / Centang Semua
    $('#check-all-products').on('change', function() {
        $('.product-checkbox').prop('checked', this.checked);
        toggleActionBar();
    });

    // 2. Aksi Centang Satuan
    $('.product-checkbox').on('change', function() {
        if ($('.product-checkbox:checked').length === $('.product-checkbox').length) {
            $('#check-all-products').prop('checked', true);
        } else {
            // Jika ada satu saja yang tidak dicentang, matikan check-all
            $('#check-all-products').prop('checked', false);
        }
        toggleActionBar();
    });

    // Fungsi menampilkan/menyembunyikan Action Bar Cetak
    function toggleActionBar() {
        let count = $('.product-checkbox:checked').length;
        if (count > 0) {
            $('#bulk-action-bar').removeClass('d-none');
            $('#checked-count').text(count + ' Produk terpilih untuk dicetak');
            $('#btn-count').text(count);
        } else {
            $('#bulk-action-bar').addClass('d-none');
        }
    }

    // 3. Render Form di dalam Modal saat tombol Cetak diklik
    $('#btn-trigger-barcode').on('click', function() {
        let htmlRows = '';
        
        $('.product-checkbox:checked').each(function() {
            let id = $(this).val();
            let sku = $(this).data('sku');
            let name = $(this).data('name');
            
            htmlRows += `
                <tr>
                    <td><code>${sku}</code><input type="hidden" name="products[${id}][id]" value="${id}"></td>
                    <td class="fw-semibold small text-dark">${name}</td>
                    <td>
                        <input type="number" name="products[${id}][qty]" class="form-control form-control-sm text-center" min="1" value="1" required>
                    </td>
                </tr>
            `;
        });
        
        $('#barcode-modal-list').html(htmlRows);
        $('#barcodePrintModal').modal('show');
    });
});
</script>

@endsection