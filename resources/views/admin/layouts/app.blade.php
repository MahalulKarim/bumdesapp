<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin {{$title}}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
     @if($globalProfile && $globalProfile->logo)
     <!-- Favicons -->
        <link href="{{ asset('logo/' . $globalProfile->logo)??'-' }}" rel="icon">
        <link href="{{ asset('logo/' . $globalProfile->logo)?? '-' }}" rel="apple-touch-icon">
                        
    @else
                       
    @endif
    
   
   


  <link rel="stylesheet" href="{{asset('asset/assetadmin/compiled/css/app.css')}}">
  <link rel="stylesheet" href="{{asset('asset/assetadmin/compiled/css/app-dark.css')}}">
  <link rel="stylesheet" href="{{asset('asset/assetadmin/compiled/css/iconly.css')}}">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <link rel="manifest" href="/manifest-admin.json">
</head>

<body>
    <script src="{{ asset('asset/assetadmin/static/js/initTheme.js')}}"></script>
    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper active">
    <div class="sidebar-header position-relative">
        <div class="d-flex justify-content-between align-items-center">
            <div class="logo">
                <a href="{{ route('admin.dashboard') }}">
                   @if($globalProfile && $globalProfile->logo)
                        <img src="{{ asset('logo/' . $globalProfile->logo) }}" alt="Logo" style="height: 50px;">
                    @else
                        <span class="fw-bold">Admin</span>
                    @endif
                </a>
            </div>
            <div class="theme-toggle d-flex gap-2  align-items-center mt-2">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                    role="img" class="iconify iconify--system-uicons" width="20" height="20"
                    preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21">
                    <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                            opacity=".3"></path>
                        <g transform="translate(-210 -1)">
                            <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                            <circle cx="220.5" cy="11.5" r="4"></circle>
                            <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path>
                        </g>
                    </g>
                </svg>
                <div class="form-check form-switch fs-6">
                    <input class="form-check-input  me-0" type="checkbox" id="toggle-dark" style="cursor: pointer">
                    <label class="form-check-label"></label>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                    role="img" class="iconify iconify--mdi" width="20" height="20" preserveAspectRatio="xMidYMid meet"
                    viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z">
                    </path>
                </svg>
            </div>
            <div class="sidebar-toggler  x">
                <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
            </div>
        </div>
    </div>
    <div class="sidebar-menu">
        <ul class="menu">
            {{-- <li class="sidebar-title">Menu</li> --}}
            
            <li
                class="sidebar-item {{($title=='Dashboard')? 'active':''}}">
                <a href="{{ route('admin.dashboard') }}" class='sidebar-link'>
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li
                class="sidebar-item  has-sub {{ in_array($title, ['POS', 'Penjualan']) ? 'active' : '' }}">
                <a href="#" class='sidebar-link'>
                    
                    <i class="bi bi-pc-display-horizontal"></i>
                    <span>Penjualan</span>
                </a>                
                <ul class="submenu ">
                    <li class="submenu-item {{($title=='POS')? 'active':''}}">
                        <a href="{{ route('admin.pos.index') }}" class="submenu-link ">POS</a>
                    </li>                    
                    <li class="submenu-item {{($title=='Penjualan')? 'active':''}}">
                        <a href="{{ route('admin.pos.penjualan') }}" class="submenu-link ">Penjualan</a>
                    </li>                                
                </ul>
            </li>
             {{-- <li
                class="sidebar-item {{($title=='POS')? 'active':''}}" >
                <a href="{{ route('admin.pos.index') }}" class='sidebar-link' target='_blank'>
                    <i class="bi bi-pc-display-horizontal"></i>
                    <span>Penjualan</span>
                </a>
            </li> --}}
            <li
                class="sidebar-item {{($title=='Pembelian')? 'active':''}}" >
                <a href="{{ route('admin.purchase.index') }}" class='sidebar-link'>
                    <i class="bi bi-cash-stack"></i>
                    <span>Pembelian</span>
                </a>
            </li>
            {{-- <li
                class="sidebar-item {{($title=='Pengembalian Transaksi')? 'active':''}}" >
                <a href="{{ route('admin.returnstock.index') }}" class='sidebar-link'>
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Retur Transaksi</span>
                </a>
            </li> --}}
            <li
                class="sidebar-item  has-sub {{ in_array($title, ['Produk', 'Kategori', 'Kartu Stok']) ? 'active' : '' }}">
                <a href="#" class='sidebar-link'>
                    
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Produk</span>
                </a>                
                <ul class="submenu ">
                    <li class="submenu-item {{($title=='Kategori')? 'active':''}}">
                        <a href="{{ route('admin.categories.index') }}" class="submenu-link ">Kategori</a>
                    </li>                    
                    <li class="submenu-item {{($title=='Produk')? 'active':''}}">
                        <a href="{{ route('admin.products.index') }}" class="submenu-link ">Produk</a>
                    </li>                 
                    <li class="submenu-item {{($title=='Kartu Stok')? 'active':''}}">
                        <a href="{{ route('admin.reports.stock_mutations') }}" class="submenu-link ">Mutasi Stok</a>
                    </li>                 
                </ul>
            </li>
            <li
                class="sidebar-item  has-sub {{ in_array($title, ['Hasil Produksi', 'Pemakaian Untuk Produksi']) ? 'active' : '' }}">
                <a href="#" class='sidebar-link'>
                    <i class="bi bi-inboxes-fill"></i>
                    <span>Produksi</span>
                </a>
                <ul class="submenu ">
                    <li
                        class="submenu-item {{($title=='Hasil Produksi')? 'active':''}}" >
                        <a href="{{ route('admin.harvest.index') }}" class='submenu-link'>
                            
                            <span>Hasil Produksi</span>
                        </a>
                    </li>
                    <li
                        class="submenu-item {{($title=='Pemakaian Untuk Produksi')? 'active':''}}" >
                        <a href="{{ route('admin.harvest.pemakaian') }}" class='submenu-link'>
                            <span>Pem Bahan Baku</span>
                           
                        </a>
                    </li>
                
                </ul>
            </li>
          
           
      
            {{-- <li
                class="sidebar-item {{($title=='Kartu Stok')? 'active':''}}" >
                <a href="{{ route('admin.reports.stock_mutations') }}" class='sidebar-link'>
                    <i class="bi bi-card-heading"></i>
                    <span>Kartu Stok</span>
                </a>
            </li> --}}

            <li
                class="sidebar-item  has-sub {{ in_array($title, ['Hutang', 'Piutang', 'Hutang Pihak Ketiga']) ? 'active' : '' }}">
                <a href="#" class='sidebar-link'>
                    <i class="bi bi-collection-fill"></i>
                    <span>Hutang & Piutang</span>
                </a>
                
                <ul class="submenu ">                    
                    <li class="submenu-item  {{($title=='Piutang')? 'active':''}}">
                        <a href="{{ route('admin.receivables.index') }}" class="submenu-link">Piutang</a>
                        
                    </li>                      
                    <li class="submenu-item  {{($title=='Hutang')? 'active':''}}">
                        <a href="{{ route('admin.payables.index') }}" class="submenu-link">Hutang</a>
                        
                    </li> 
                    <li class="submenu-item  {{($title=='Hutang Pihak Ketiga')? 'active':''}}">
                        <a href="{{ route('admin.third-party-debts.index') }}" class="submenu-link">Hutang Pihak Ketiga</a>
                        
                    </li> 
                </ul>
            </li>
            <li
                class="sidebar-item  has-sub {{ in_array($title, ['Laporan Penjualan', 'Laporan Pembelian','Laporan Produksi','Laporan Pemakaian Bahan Baku','Laporan Buku Besar','Laporan Neraca','Laporan Laba Rugi']) ? 'active' : '' }}">
                <a href="#" class='sidebar-link'>
                    <i class="bi bi-file"></i>
                    <span>Laporan</span>
                </a>
                
                <ul class="submenu ">                    
                    <li class="submenu-item  {{($title=='Laporan Penjualan')? 'active':''}}">
                        <a href="{{ route('admin.reports.sales.index') }}" class="submenu-link">Laporan Penjualan</a>
                        
                    </li>                                       
                    <li class="submenu-item  {{($title=='Laporan Pembelian')? 'active':''}}">
                        <a href="{{ route('admin.reports.purchases.index') }}" class="submenu-link">Laporan Pembelian</a>
                        
                    </li>                      
                    <li class="submenu-item  {{($title=='Laporan Produksi')? 'active':''}}">
                        <a href="{{ route('admin.reports.harvest.index') }}" class="submenu-link">Laporan Hasil Produksi</a>
                        
                    </li>                      
                    <li class="submenu-item  {{($title=='Laporan Pemakaian Bahan Baku')? 'active':''}}">
                        <a href="{{ route('admin.reports.harvestPemakaian.index') }}" class="submenu-link">Laporan Pem. Bahan Baku</a>
                    </li>       
                    <li class="submenu-item  {{($title=='Laporan Neraca')? 'active':''}}">
                        <a href="{{ route('admin.neraca.index') }}" class="submenu-link">Laporan Neraca</a>
                        
                    </li>                
                    <li class="submenu-item  {{($title=='Laba Rugi')? 'active':''}}">
                        <a href="{{ route('admin.labarugi.index') }}" class="submenu-link">Laporan Laba Rugi</a>
                        
                    </li>                
                    {{-- <li class="submenu-item  {{($title=='Laporan Buku Besar')? 'active':''}}">
                        <a href="{{ route('admin.ledger.cash') }}" class="submenu-link">Laporan Buku Besar</a>
                        
                    </li>                       --}}
                    
                </ul>
            </li>
            <li
                class="sidebar-item  has-sub {{ in_array($title, ['Modal Awal', 'Penarikan Modal (Prive)','Laporan Posisi Modal']) ? 'active' : '' }}">
                <a href="#" class='sidebar-link'>
                    <i class="bi bi-cash-stack"></i>
                    <span>Modal</span>
                </a>
                
                <ul class="submenu ">                    
                    <li class="submenu-item  {{($title=='Modal Awal')? 'active':''}}">
                        <a href="{{ route('admin.capitals.index') }}" class="submenu-link">Modal Awal</a>
                        
                    </li>                                       
                    <li class="submenu-item  {{($title=='Penarikan Modal (Prive)')? 'active':''}}">
                        <a href="{{ route('admin.prives.index') }}" class="submenu-link">Penarikan Modal (Prive)</a>
                        
                    </li>                      
                    <li class="submenu-item  {{($title=='Laporan Posisi Modal')? 'active':''}}">
                        <a href="{{ route('admin.reports.equity.index') }}" class="submenu-link">Laporan Posisi Modal</a>
                        
                    </li>                      
                                         
                    
                </ul>
            </li>
            <li
                class="sidebar-item  has-sub {{ in_array($title, ['Pemasukan Lain', 'Pengeluaran Lain']) ? 'active' : '' }}">
                <a href="#" class='sidebar-link'>
                    <i class="bi bi-currency-exchange"></i>
                    <span>Transaksi Lain</span>
                </a>
                
                <ul class="submenu ">                    
                    <li class="submenu-item  {{($title=='Pemasukan Lain')? 'active':''}}">
                        <a href="{{ route('admin.other-incomes.index') }}" class="submenu-link">Pemasukan Lain</a>
                        
                    </li>                                       
                    <li class="submenu-item  {{($title=='Pengeluaran Lain')? 'active':''}}">
                        <a href="{{ route('admin.other-expenses.index') }}" class="submenu-link">Pengeluaran Lain</a>
                        
                    </li>                      
                                      
                    
                </ul>
            </li>
            <li
                class="sidebar-item  has-sub {{ in_array($title, ['Aset Tetap', 'Aset Berjalan','Aset Biologis']) ? 'active' : '' }}">
                <a href="#" class='sidebar-link'>
                    <i class="bi bi-archive-fill"></i>
                    <span>Aset</span>
                </a>
                
                <ul class="submenu ">                    
                    <li class="submenu-item  {{($title=='Aset Tetap')? 'active':''}}">
                        <a href="{{ route('admin.fixed-assets.index') }}" class="submenu-link">Aset Tetap</a>
                        
                    </li>                                       
                    <li class="submenu-item  {{($title=='Aset Berjalan')? 'active':''}}">
                        <a href="{{ route('admin.current-assets.index') }}" class="submenu-link">Aset Berjalan</a>
                        
                    </li>                      
                    <li class="submenu-item  {{($title=='Aset Biologis')? 'active':''}}">
                        <a href="{{ route('admin.biological-assets.index') }}" class="submenu-link">Aset Biologis</a>
                        
                    </li>                      
                                      
                    
                </ul>
            </li>
            
            <li
                class="sidebar-item {{($title=='Kasir')? 'active':''}}" >
                <a href="{{ route('admin.cashiers.index') }}" class='sidebar-link'>
                    <i class="bi bi-people-fill"></i>
                    <span>Kasir</span>
                </a>
            </li>
            <li
                class="sidebar-item {{($title=='Member')? 'active':''}}" >
                <a href="{{ route('admin.members.index') }}" class='sidebar-link'>
                    <i class="bi bi-person-vcard-fill"></i>
                    <span>Member</span>
                </a>
            </li>
            <li
                class="sidebar-item {{($title=='Profil')? 'active':''}}" >
                <a href="{{ route('admin.profiles.index') }}" class='sidebar-link'>
                    <i class="bi bi-gear"></i>
                    <span>Profil & Pengaturan</span>
                </a>
            </li>
            <li
                class="sidebar-item {{($title=='Arsip')? 'active':''}}" >
                <a href="{{ route('admin.arsips.index') }}" class='sidebar-link'>
                   <i class="bi bi-archive-fill"></i>
                    <span>Arsip</span>
                </a>
            </li>
            <li
                class="sidebar-item {{($title=='Berita')? 'active':''}}" >
                <a href="{{ route('admin.posts.index') }}" class='sidebar-link'>
                    <i class="bi bi-newspaper"></i>
                    <span>Berita</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="#" class='sidebar-link' data-bs-toggle="modal" data-bs-target="#modalLogout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </li>


            
        </ul>
    </div>
</div>

<div class="modal fade" id="modalLogout" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi</h5>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin keluar?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('logout-form').submit()">Ya, Logout</button>
            </div>
        </div>
    </div>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>


        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            @if ($title=='POS')
            @else
            <div class="page-heading">
                <h3>{{ $title }}</h3>
                    @if(session('success'))
    
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

            </div> 
            @endif
      
            @yield('content')
          
    </section>
</div>

<footer>
    <div class="footer clearfix mb-0 text-muted">
        <div class="float-start">
            <p>2026 &copy; MKDev</p>
        </div>
        <div class="float-end">
            <p>Crafted with <span class="text-danger"><i class="bi bi-heart-fill icon-mid"></i></span>
                by <a href="https://mkdevwebapps.my.id" target="_blank">MKDev</a></p>
        </div>
    </div>
</footer>

<div class="modal fade" id="globalLoading" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 bg-transparent text-center shadow-none">
            <div class="d-flex flex-column align-items-center">
                <div class="spinner-border text-primary" style="width:3rem;height:3rem;" role="status"></div>
                <div class="mt-3 text-white fw-bold">Memproses...</div>
            </div>
        </div>
    </div>
</div>


        </div>
    </div>
    <script src="{{ asset('asset/assetadmin/static/js/components/dark.js')}}"></script>
    <script src="{{ asset('asset/assetadmin/extensions/perfect-scrollbar/perfect-scrollbar.min.js')}}"></script>
    
    
    <script src="{{ asset('asset/assetadmin/compiled/js/app.js')}}"></script>
    

    
<!-- Need: Apexcharts -->
{{-- <script src="{{ asset('asset/assetadmin/extensions/apexcharts/apexcharts.min.js')}}"></script> --}}
{{-- <script src="{{ asset('asset/assetadmin/static/js/pages/dashboard.js')}}"></script> --}}

<!-- Modal Hapus (Sama seperti Kategori) -->
{{-- <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                <p class="mt-3">Apakah Anda yakin ingin menghapus produk <strong>{{ $product->name }}</strong>?</p>
                <small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                
                <!-- Form Hapus yang Sesungguhnya -->
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
    
</div> --}}
<div class="modal fade" id="globalDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold small">⚠️ Konfirmasi Hapus Data</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center small py-3">
                <div class="text-danger mb-2" style="font-size: 2rem;">⚠️</div>
                <p class="mb-1 text-dark fw-semibold">Hapus data <code id="global-modal-item-name"></code>?</p>
                <p class="text-muted mb-0" style="font-size: 11px;">Tindakan ini bersifat permanen dan akan mempengaruhi pencatatan sistem terkait.</p>
            </div>
            <div class="modal-footer bg-light py-2 d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                
                <form id="globalFormDelete" action="" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger px-3 fw-bold">Ya, Hapus!</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>

<script>
    function showLoading() {
    let modal = new bootstrap.Modal(document.getElementById('globalLoading'));
    modal.show();
}

function hideLoading() {
    let modalEl = document.getElementById('globalLoading');
    let modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) modal.hide();
}
document.addEventListener("DOMContentLoaded", function() {
    // 1. Inisialisasi Modal Global Sekali Saja
    const deleteModalEl = document.getElementById('globalDeleteModal');
    if (deleteModalEl) {
        const bootstrapGlobalDeleteModal = new bootstrap.Modal(deleteModalEl);
        const formDelete = document.getElementById('globalFormDelete');
        const itemNameText = document.getElementById('global-modal-item-name');

        // 2. Gunakan Event Delegation agar menangkap semua tombol hapus secara global
        document.addEventListener('click', function(event) {
            // Cari apakah elemen yang diklik atau parent-nya memiliki class .btn-trigger-delete
            const button = event.target.closest('.btn-trigger-delete');
            
            if (button) {
                event.preventDefault();
                
                // Ambil data dari tombol
                let route = button.getAttribute('data-route');
                let name = button.getAttribute('data-name');

                // Suntikkan data ke dalam komponen modal global
                itemNameText.textContent = name;
                formDelete.setAttribute('action', route);

                // Tampilkan modal
                bootstrapGlobalDeleteModal.show();
            }
        });
    }
});
</script>
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register("{{ asset('sw.js') }}")
                .then(reg => console.log('PWA Registered Successfully!'))
                .catch(err => console.error('PWA Registration Failed:', err));
        });
    }
</script>
</html>