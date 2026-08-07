
@extends('guest.layouts.app')
@section('content')
{{-- <style>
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
</style> --}}
    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container">
        <h1>Berita</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ route('guest.index') }}">Home</a></li>
            <li class="current">Berita</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->


      <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row p-2 justify-content-center">

          <div class="col-lg-12">
            <form action="{{ route('guest.post.index') }}" method="GET" id="filterForm" class="mb-4">
    
              <div class="row g-2 mb-3">
                  <div class="col-md-10 col-9">
                      <input type="text" name="search" class="form-control py-2 shadow-sm" style="border-radius:20px!important" placeholder="Cari berita..." value="{{ request('search') }}">
                  </div>
                  <div class="col-md-2 col-3">
                      <button type="submit" class="btn btn-primary w-100 py-2 shadow-sm">
                          <i class="bi bi-search"></i> <span class="d-none d-md-inline">Cari</span>
                      </button>
                  </div>
              </div>


            </form>

          </div>

          @foreach ($post as $p)
          <div class="col-lg-6 mb-4 " data-aos="fade-up" data-aos-delay="100"> <div class="testimonial-item d-flex flex-column h-100 p-2 shadow" style="border-radius: 20px!important">

                @if($p->image)
                    <img src="{{ asset('post/' . $p->image) }}" 
                        alt="{{ $p->title }}" 
                        class="w-100" 
                        style="aspect-ratio: 16/9; object-fit: cover; background-color: #2d3a47; border-radius: 10px!important">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" 
                        style="aspect-ratio: 16/9; border-radius: 10px!important">
                        <i class="bi bi-newspaper fs-1"></i> 
                    </div>
                @endif

                <h3 class="mt-3">{{ $p->title }}</h3>
                <small><i class="bi bi-person-circle"></i> : {{ $p->user->name }}</small>
                <small><i class="bi bi-clock"></i> : {{ $p->created_at->locale('id')->diffForHumans() }}</small>
                
                <p>
                  {!! \Illuminate\Support\Str::limit($p->content, 100, '...') !!}
                </p>
                
                <div class="d-grid gap-2 mt-auto mb-2">
                  <a href="{{ route('guest.post.show', $p->slug) }}" class="btn btn-primary">
                    Baca <i class="bi bi-arrow-right"></i>
                  </a>
                </div>

            </div>
          </div>
          @endforeach

          <div class="col-lg-12">
           <div class="mt-5">
              {{ $post->links() }}
          </div>
          </div>


        </div>

      </div>

    </section><!-- /Pricing Section -->


@endsection