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
                <h5 class="mb-0 fw-bold text-dark">Manajemen Produk</h5>
                
                <!-- Blok Tombol Manajemen Produk (Sisi Kanan Atas) -->
                <div class="d-flex align-items-center gap-2">
                    <!-- Tombol Tambah Produk -->
                    <button class="btn btn-sm btn-primary text-nowrap" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="bi bi-plus-lg"></i> Produk
                    </button>
                    
                    <!-- Tombol Import -->
                    <button type="button" class="btn btn-sm btn-success text-nowrap" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="bi bi-file-earmark-arrow-up"></i> Import
                    </button>

                    <!-- Tombol Export Excel -->
                    <a href="{{ route('admin.products.export') }}" class="btn btn-sm btn-outline-success text-nowrap">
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
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle"> <!-- Tambahkan align-middle agar semua teks sejajar vertikal di tengah -->
                    <thead class="table-light">
                        <tr>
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
                            <td><code>{{ $product->sku }}</code></td>
                            <td>
                                <!-- KOMPONEN GAMBAR + NAMA PRODUK -->
                                <div class="d-flex align-items-center gap-2">
                                    @if($product->image)
                                        <!-- Tampilkan Gambar Jika Ada -->
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="rounded border" 
                                             style="width: 40px; height: 40px; object-fit: cover; background-color: #f8f9fa;">
                                    @else
                                        <!-- Tampilkan Ikon Bawaan Jika Gambar Kosong -->
                                        <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted" 
                                             style="width: 40px; height: 40px; min-width: 40px;">
                                            <i class="bi bi-box-seam fs-5"></i>
                                        </div>
                                    @endif
                                    
                                    <!-- Nama Produk asli -->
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
            </div>
            {{ $products->appends(request()->query())->links() }} 

        </div>
    </div>
</div>

{{-- Modal Tambah --}}
@include('admin.products.modal_add')

@endsection