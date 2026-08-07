<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Website Resmi {{ $globalProfile->instansi_name }}</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
    @if($globalProfile && $globalProfile->logo)
     <!-- Favicons -->
        <link href="{{ asset('logo/' . $globalProfile->logo)??'-' }}" rel="icon">
        <link href="{{ asset('logo/' . $globalProfile->logo)?? '-' }}" rel="apple-touch-icon">
                        
    @else
                       
    @endif
    

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('asset/assetguest/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{ asset('asset/assetguest/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{ asset('asset/assetguest/vendor/aos/aos.css')}}" rel="stylesheet">
  <link href="{{ asset('asset/assetguest/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
  <link href="{{ asset('asset/assetguest/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('asset/assetguest/css/main.css')}}" rel="stylesheet">


</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="{{ route('guest.index') }}" class="logo d-flex align-items-center me-auto me-xl-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!--  -->

         @if($globalProfile && $globalProfile->logo)
            <img src="{{ asset('logo/' . $globalProfile->logo) }}" alt="logo">
        @else
        @endif
        <h1 class="sitename">{{ $globalProfile->instansi_name }}</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('guest.index') }}" class="active">Home</a></li>
          <li><a href="{{ route('guest.product.index') }}">Produk</a></li>
          <li><a href="{{ route('guest.post.index') }}">Berita</a></li>
          <li><a href="{{ route('guest.about.index') }}">Tentang</a></li>
          {{-- <li class="dropdown"><a href="#"><span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Dropdown 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Deep Dropdown 1</a></li>
                  <li><a href="#">Deep Dropdown 2</a></li>
                  <li><a href="#">Deep Dropdown 3</a></li>
                  <li><a href="#">Deep Dropdown 4</a></li>
                  <li><a href="#">Deep Dropdown 5</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li>
            </ul>
          </li>
          <li><a href="#contact">Contact</a></li> --}}
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      {{-- <a class="btn-getstarted" href="index.html#about">Get Started</a> --}}

    </div>
  </header>

  <main class="main">
     @yield('content')
  </main>

  <footer id="footer" class="footer">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="{{ route('guest.index') }}" class="logo d-flex align-items-center">
            
            <span class="sitename">{{ $globalProfile->instansi_name }}</span>
          </a>
          <div class="footer-contact pt-3">
            <p>{{ $globalProfile->address }}</p>
          
            <p class="mt-3"><span>{{ $globalProfile->phone }}</span></p>
          </div>
         
        </div>

        <div class="col-lg-4 col-md-3 footer-links">
          <h4>Menu</h4>
          <ul>
            <li><a href="{{ route('guest.index') }}" class="active">Home</a></li>
            <li><a href="{{ route('guest.product.index') }}">Produk</a></li>
            <li><a href="{{ route('guest.post.index') }}">Berita</a></li>
            <li><a href="{{ route('guest.about.index') }}">Tentang</a></li>
            {{-- <li><a href="#">Privacy policy</a></li> --}}
          </ul>
        </div>
        <div class="col-lg-4">
          <h4>Sosial Media</h4>
           <div class="social-links d-flex">
            <a href="{{ $globalProfile->facebook }}" target="_blank"><i class="bi bi-facebook"></i></a>
            <a href="{{ $globalProfile->instagram }}" target="_blank"><i class="bi bi-instagram"></i></a>
           
          </div>
        </div>

        {{-- <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Web Design</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">Product Management</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Hic solutasetp</h4>
          <ul>
            <li><a href="#">Molestiae accusamus iure</a></li>
            <li><a href="#">Excepturi dignissimos</a></li>
            <li><a href="#">Suscipit distinctio</a></li>
            <li><a href="#">Dilecta</a></li>
            <li><a href="#">Sit quas consectetur</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nobis illum</h4>
          <ul>
            <li><a href="#">Ipsam</a></li>
            <li><a href="#">Laudantium dolorum</a></li>
            <li><a href="#">Dinera</a></li>
            <li><a href="#">Trodelas</a></li>
            <li><a href="#">Flexo</a></li>
          </ul>
        </div> --}}

      </div>
    </div>

   

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">{{ $globalProfile->instansi_name }}</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
       
        Developed by <a href="https://mkdevwebapps.my.id/" target="_black">MKDev</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('asset/assetguest/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{ asset('asset/assetguest/vendor/php-email-form/validate.js')}}"></script>
  <script src="{{ asset('asset/assetguest/vendor/aos/aos.js')}}"></script>
  <script src="{{ asset('asset/assetguest/vendor/glightbox/js/glightbox.min.js')}}"></script>
  <script src="{{ asset('asset/assetguest/vendor/swiper/swiper-bundle.min.js')}}"></script>
  <script src="{{ asset('asset/assetguest/vendor/purecounter/purecounter_vanilla.js')}}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('asset/assetguest/js/main.js')}}"></script>

</body>

</html>