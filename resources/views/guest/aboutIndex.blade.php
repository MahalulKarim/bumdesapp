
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
        <h1>Tentang Kami</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ route('guest.index') }}">Home</a></li>
            <li class="current">Tentang Kami</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->


      <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row p-2 justify-content-center">

          <div class="col-lg-8">
           
            {!! $profile->description !!}

          </div>

          

        </div>

      </div>

    </section><!-- /Pricing Section -->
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