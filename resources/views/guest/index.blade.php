
@extends('guest.layouts.app')
@section('content')
    

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
              {{-- <div class="company-badge mb-4">
                <i class="bi bi-gear-fill me-2"></i>
                Sukses Bersama
              </div> --}}

              <h1 class="mb-4">
                Selamat Datang<br>
                <span class="accent-text">{{ $globalProfile->instansi_name }}</span>
              </h1>

              <p class="mb-4 mb-md-5">
                {{ $globalProfile->descriptions }}
              </p>

              <div class="hero-buttons">
                <a href="{{ route('guest.product.index') }}" class="btn btn-primary me-0 me-sm-2 mx-1">Produk Kami</a>
                <a href="https://youtu.be/o4X7QiSB5W4?si=MbxEkMMVzqKWDS4x" class="btn btn-link mt-2 mt-sm-0 glightbox">
                  <i class="bi bi-play-circle me-1"></i>
                  Putar Video
                </a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-image" data-aos="zoom-out" data-aos-delay="300">
              <img src="{{ asset('asset/assetguest/img/3.png')}}" alt="Hero Image" class="img-fluid">

              <div class="customers-badge">
                <div class="customer-avatars">
                  @foreach ($product as $item)
                    @if($item->image)
                         <img src="{{ asset('product/' . $item->image) }}" alt="Customer 1" class="product rounded" style="width: 35px; height: 35px; object-fit: cover; background-color: #f8f9fa;">
                    @else
                     <span class="avatar more"> <i class="bi bi-box-seam "></i></span>
                    @endif
                 
                 
                      
                  @endforeach
                 
                  <span class="avatar more">{{ $totalProduct }}</span>
                </div>
                <p class="mb-0 mt-2">{{ $totalProduct }} Total hasil produk </p>
              </div>
            </div>
          </div>
        </div>

        <div class="row stats-row gy-4 mt-5" data-aos="fade-up" data-aos-delay="500">
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-shield-check"></i>
              </div>
              <div class="stat-content">
                <h4>Kualitas terjamin</h4>
                {{-- <p class="mb-0">Vestibulum ante ipsum</p> --}}
              </div>
            </div>
          </div>
          
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-shop"></i>
              </div>
              <div class="stat-content">
                <h4>Tersedia di toko terdekat</h4>
                {{-- <p class="mb-0">Etiam sit amet orci</p> --}}
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-cart-check"></i> 
              </div>
              <div class="stat-content">
                <h4>Bisa pesan online</h4>
               
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-lightning-charge"></i>
              </div>
              <div class="stat-content">
                <h4>Respon cepat</h4>
                {{-- <p class="mb-0">Nullam quis ante</p> --}}
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Hero Section -->

      <!-- Pricing Section -->
    <section id="pricing" class="pricing section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Produk </h2>
        <p>Produk segar dan berkualitas dari kami</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4 justify-content-center">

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
            <div class="pricing-card">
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

          <div class="col-lg-6">
            <div class="d-grid gap-2">
              <a href="{{ route('guest.product.index') }}" class="btn btn-primary" >Produk Lainnya <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>


        </div>

      </div>

    </section><!-- /Pricing Section -->

      <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Berita</h2>
        <p>Berita terbaru seputar {{ $globalProfile->instansi_name }}</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row g-5 d-flex justify-content-center">

          @foreach ($post as $p)
          <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="100"> <div class="testimonial-item d-flex flex-column h-100" style="border-radius: 10px">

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
                <h4><i class="bi bi-person-circle"></i> : {{ $p->user->name }}</h4>
                <h4><i class="bi bi-clock"></i> : {{ $p->created_at->locale('id')->diffForHumans() }}</h4>
                
                <p>
                  {!! \Illuminate\Support\Str::limit($p->content, 100, '...') !!}
                </p>
                
                <div class="d-grid gap-2 mt-auto">
                  <a href="{{ route('guest.post.show', $p->slug) }}" class="btn btn-primary">
                    Baca <i class="bi bi-arrow-right"></i>
                  </a>
                </div>

            </div>
          </div>
          @endforeach

          <div class="col-lg-8">
            <div class="d-grid gap-2">
                <a href="{{ route('guest.post.index') }}" class="btn btn-primary" >Berita Lainnya <i class="bi bi-arrow-right"></i></a>
              </div>
          </div>

          {{-- <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
            <div class="testimonial-item">
              <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
              <h3>Sara Wilsson</h3>
              <h4>Designer</h4>
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>
                <i class="bi bi-quote quote-icon-left"></i>
                <span>Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.</span>
                <i class="bi bi-quote quote-icon-right"></i>
              </p>
            </div>
          </div><!-- End testimonial item -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
            <div class="testimonial-item">
              <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
              <h3>Jena Karlis</h3>
              <h4>Store Owner</h4>
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>
                <i class="bi bi-quote quote-icon-left"></i>
                <span>Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.</span>
                <i class="bi bi-quote quote-icon-right"></i>
              </p>
            </div>
          </div><!-- End testimonial item -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
            <div class="testimonial-item">
              <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
              <h3>Matt Brandon</h3>
              <h4>Freelancer</h4>
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>
                <i class="bi bi-quote quote-icon-left"></i>
                <span>Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore labore illum veniam.</span>
                <i class="bi bi-quote quote-icon-right"></i>
              </p>
            </div>
          </div><!-- End testimonial item --> --}}

        </div>

      </div>

    </section><!-- /Testimonials Section -->



    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 align-items-center justify-content-between">

          <div class="col-xl-5" data-aos="fade-up" data-aos-delay="200">
            <span class="about-meta"></span>
            <h2 class="about-title">Lokasi {{ $globalProfile->instansi_name }}</h2>
            {{-- <p class="about-description">
              {!! $globalProfile->description !!}
              {!! \Illuminate\Support\Str::limit($globalProfile->description, 10000, '...') !!}
            </p> --}}

          
            {{-- <div class="info-wrapper">
              <div class="row gy-4">
                
                <div class="col-lg-6">
                  <div class="contact-info d-flex align-items-center gap-2">
                    <i class="bi bi-geo-fill"></i>
                    <div>
                      <p class="contact-label">Alamat</p>
                      <p class="contact-number">{{ $globalProfile->address }}</p>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="contact-info d-flex align-items-center gap-2">
                    <i class="bi bi-telephone-fill"></i>
                    <div>
                      <p class="contact-label">Telepon</p>
                      <p class="contact-number">{{ $globalProfile->phone }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div> --}}
          </div>

          <div class="col-xl-12" data-aos="fade-up" data-aos-delay="300">
            {!! $globalProfile->gmap_embed !!}
            {{-- <div class="image-wrapper">
              <div class="images position-relative" data-aos="zoom-out" data-aos-delay="400">
                <img src="{{ asset('asset/assetguest/img/about-5.webp')}}" alt="Business Meeting" class="img-fluid main-image rounded-4">
                <img src="{{ asset('asset/assetguest/img/about-2.webp')}}" alt="Team Discussion" class="img-fluid small-image rounded-4">
              </div>
              <div class="experience-badge floating">
                <h3>15+ <span>Years</span></h3>
                <p>Of experience in business service</p>
              </div>
            </div> --}}
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kontak Kami</h2>
        {{-- <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p> --}}
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4 g-lg-5">
          <div class="col-lg-5">
            <div class="info-box" data-aos="fade-up" data-aos-delay="200">
              <h3>Info Kontak</h3>
              {{-- <p>Praesent sapien massa, convallis a pellentesque nec, egestas non nisi. Vestibulum ante ipsum primis.</p> --}}

              <div class="info-item" data-aos="fade-up" data-aos-delay="300">
                <div class="icon-box">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div class="content">
                  <h4>Alamat Kami</h4>
                  <p>{{ $globalProfile->address }}</p>
                </div>
              </div>

              <div class="info-item" data-aos="fade-up" data-aos-delay="400">
                <div class="icon-box">
                  <i class="bi bi-telephone"></i>
                </div>
                <div class="content">
                  <h4>Nomor Telepon</h4>
                  <p>{{ $globalProfile->phone }}</p>
                  {{-- <p>+1 6678 254445 41</p> --}}
                </div>
              </div>

              {{-- <div class="info-item" data-aos="fade-up" data-aos-delay="500">
                <div class="icon-box">
                  <i class="bi bi-envelope"></i>
                </div>
                <div class="content">
                  <h4>Email Address</h4>
                  <p>info@example.com</p>
                  <p>contact@example.com</p>
                </div>
              </div> --}}
            </div>
          </div>

          <div class="col-lg-7">
            <div class="contact-form" data-aos="fade-up" data-aos-delay="300">
              <h3>Ada Pertanyaan?</h3>
              <p>Jangan ragu untuk menghubungi kami</p>

              <form id="whatsappForm" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                <div class="row gy-4">

                  <div class="col-md-6">
                    <input type="text" id="name" name="name" class="form-control" placeholder="Nama Kamu" required="">
                  </div>

                  <div class="col-md-6">
                    <input type="number" id="no_telp" class="form-control" name="no_telp" placeholder="No Hp/WA Kamu" required="">
                  </div>

                  <div class="col-12">
                    <textarea class="form-control" id="message" name="message" rows="6" placeholder="Pesan" required=""></textarea>
                  </div>

                  <div class="col-12 text-center">
                    <button type="submit" class="btn btn-primary text-center">Kirim via WhatsApp <i class="bi bi-whatsapp"></i></button>
                  </div>

                </div>
              </form>

              <script>
              document.getElementById('whatsappForm').addEventListener('submit', function(e) {
                  e.preventDefault(); // Mencegah form submit default (reload halaman)

                  // Ambil data inputan user
                  const name = document.getElementById('name').value;
                  const noTelp = document.getElementById('no_telp').value;
                  const userMessage = document.getElementById('message').value;

                  // Ambil nomor WA tujuan dari Laravel Blade
                  let targetPhone = "{{ $globalProfile->phone }}";

                  // Bersihkan karakter non-angka (seperti spasi, dash, dll jika ada)
                  targetPhone = targetPhone.replace(/\D/g, '');

                  // Logika mengubah angka '0' di awal menjadi '62'
                  if (targetPhone.startsWith('0')) {
                      targetPhone = '62' + targetPhone.slice(1);
                  } else if (targetPhone.startsWith('+62')) {
                      targetPhone = targetPhone.replace('+', '');
                  } else if (!targetPhone.startsWith('62')) {
                      // Jika belum ada kode negara sama sekali, tambahkan 62
                      targetPhone = '62' + targetPhone;
                  }

                  // Susun format text pesan WhatsApp (menggunakan %0A untuk baris baru / enter)
                  const textMessage = `Halo, saya ingin bertanya.%0A%0A` +
                                      `*Nama:* ${name}%0A` +
                                      `*No. HP/WA:* ${noTelp}%0A` +
                                      `*Pesan:* ${userMessage}`;

                  // Buat URL WhatsApp
                  const whatsappUrl = `https://wa.me/${targetPhone}?text=${encodeURIComponent(textMessage.replace(/%0A/g, '\n'))}`;

                  // Redirect langsung ke WhatsApp (membuka tab baru agar user tidak kehilangan webmu)
                  window.open(whatsappUrl, '_blank');
              });
              </script>

            </div>
          </div>

        </div>

      </div>

    </section><!-- /Contact Section -->
@endsection