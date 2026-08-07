
@extends('guest.layouts.app')
@section('content')
<style>
/* Menyembunyikan scrollbar bawaan tapi fungsi scroll tetap aktif di HP */
.scroll-container {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}
.scroll-container::-webkit-scrollbar {
    display: none; /* Chrome, Safari and Opera */
}
.btn-check:checked + .btn-outline-primary {
    background-color: #122541 !important; /* Warna dasar tombol saat aktif */
    color: #ffffff !important;            /* Warna teks */
    border-color: #132f58 !important;
    font-weight: 500;                    /* Efek sedikit membesar agar interaktif */
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25) !important; /* Efek bayangan glow */
}
</style>
    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container">
        <h1>Produk</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ route('guest.index') }}">Home</a></li>
            <li class="current">Produk</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->


      <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4 justify-content-center">

          <div class="col-lg-12">
            <form action="{{ route('guest.product.index') }}" method="GET" id="filterForm" class="mb-4">
    
            <div class="row g-2 mb-3">
                <div class="col-md-10 col-9">
                    <input type="text" name="search" class="form-control py-2 shadow-sm" style="border-radius:20px!important" placeholder="Cari nama produk..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 col-3">
                    <button type="submit" class="btn btn-primary w-100 py-2 shadow-sm">
                        <i class="bi bi-search"></i> <span class="d-none d-md-inline">Cari</span>
                    </button>
                </div>
            </div>

            <div class="d-flex flex-nowrap overflow-auto pb-2 gap-2 text-nowrap scroll-container">
                
                <input type="radio" class="btn-check" name="category_id" id="cat_all" value="" 
                    {{ !request('category_id') ? 'checked' : '' }} onchange="this.form.submit()">
                <label class="btn btn-outline-primary px-4 py-2 rounded-pill shadow-sm" for="cat_all">
                    Semua
                </label>

                @foreach($categories as $cat)
                    <input type="radio" class="btn-check" name="category_id" id="cat_{{ $cat->id }}" value="{{ $cat->id }}" 
                        {{ request('category_id') == $cat->id ? 'checked' : '' }} onchange="this.form.submit()">
                    <label class="btn btn-outline-primary px-4 py-2 rounded-pill shadow-sm" for="cat_{{ $cat->id }}">
                        {{ $cat->name }}
                    </label>
                @endforeach

            </div>

        </form>

          </div>

          @foreach ($product as $item)

            @if ($product->onFirstPage() && $loop->first && $item->transaction_details_count > 0)
                
              <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="pricing-card popular">
                  <div class="popular-badge">Produk Terlaris</div>
                  <h3>{{ $item->name }}</h3>

                  @if($item->image)
                      <img src="{{ asset('product/' . $item->image) }}" 
                          alt="{{ $item->name }}" 
                          class="w-100 rounded" 
                          style="aspect-ratio: 1/1; object-fit: cover; background-color: #f8f9fa;">
                  @else
                      <div class="bg-light d-flex align-items-center justify-content-center text-muted w-100" 
                          style="aspect-ratio: 1/1;">
                          <i class="bi bi-box-seam fs-1"></i> </div>
                  @endif


                  <div class="price pt-2">
                    <span class="currency">Rp</span>
                    <span class="amount">
                      {{ number_format($item->purchase_price, 0, ',', '.') }}
                    </span>
                    <span class="period">/ {{ $item->unit }}</span>
                  </div>
                  
                  <a href="{{ route('guest.product.detail',$item->id) }}" class="btn btn-light">
                    Detail / Pesan
                    <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>


            @endif

           <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="pricing-card shadow-sm">
              <h3>{{ $item->name }}</h3>
               @if($item->image)
                      <img src="{{ asset('product/' . $item->image) }}" 
                          alt="{{ $item->name }}" 
                          class="w-100 rounded" 
                          style="aspect-ratio: 1/1; object-fit: cover; background-color: #f8f9fa;">
                  @else
                      <div class="bg-light d-flex align-items-center justify-content-center text-muted w-100" 
                          style="aspect-ratio: 1/1;">
                          <i class="bi bi-box-seam fs-1"></i> </div>
                  @endif

              <div class="price pt-2">
                    <span class="currency">Rp</span>
                    <span class="amount">
                      {{ number_format($item->purchase_price, 0, ',', '.') }}
                    </span>
                    <span class="period">/ {{ $item->unit }}</span>
                  </div>
                  
                  <a href="{{ route('guest.product.detail',$item->id) }}" class="btn btn-primary">
                    Detail / Pesan
                    <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
          </div>              
          @endforeach

          <div class="col-lg-12">
           <div class="mt-5">
              {{ $product->links() }}
          </div>
          </div>


        </div>

      </div>

    </section><!-- /Pricing Section -->


@endsection