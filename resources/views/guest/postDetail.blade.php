
@extends('guest.layouts.app')
@section('content')
<style>
/* Menghilangkan panah spinner default pada input type number */
.qty-input::-webkit-outer-spin-button,
.qty-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.qty-input {
    -moz-appearance: textfield;
}
</style>
    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container">
        <h1>Berita</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ route('guest.index') }}">Home</a></li>
            <li><a href="{{ route('guest.post.index') }}">Berita</a></li>
            <li class="current">Detail Berita</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->


      <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">

          <div class="col-lg-8">
            <div class="row">
                <div class="col-lg-12">
                    <h3>
                        {{ $post->title }}
                    </h3>
                    <small><i class="bi bi-person-circle"></i> : {{ $post->user->name }}</small>
                    <small><i class="bi bi-clock"></i> : {{ $post->created_at->locale('id')->diffForHumans() }}</small>
                </div>
                <div class="col-lg-12">
                    @if($post->image)
                        <img src="{{ asset('post/' . $post->image) }}" 
                            alt="{{ $post->title }}" 
                            class="w-100" 
                            style="aspect-ratio: 16/9; object-fit: cover; background-color: #2d3a47; border-radius: 10px!important">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" 
                            style="aspect-ratio: 16/9; border-radius: 10px!important">
                            <i class="bi bi-newspaper fs-1"></i> 
                        </div>
                    @endif
                </div>
                <div class="col-lg-12 p-3">
                    {!! $post->content !!}
                </div>
            </div>
          </div>
          <div class="col-lg-4 pt-5">
            <h5 class="">
                
                Berita Lainnya
            </h5>
            <hr>
            <div class="row">
                @foreach ($otherPost as $p)
                <div class="col-lg-12 mb-3">
                    <div class="row">
                        <div class="col-lg-4">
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
                        </div>
                        <div class="col-lg-4">
                            <h6>
                                <a href="{{ route('guest.post.show', $p->slug) }}">
                                    {{ \Illuminate\Support\Str::limit($p->title, 20, '... (Baca)') }}
    
                                </a>

                            </h6>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
          </div>
      
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              {{-- <div class="pricing-card shadow-sm">
                  <h3>{{ $product->name }}</h3>
                  <div class="stars" style="color:yellow;font-size:20px">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                  </div>

                  <div class="price pt-2">
                      <span class="currency">Rp</span>
                      <span class="amount">
                          {{ number_format($product->purchase_price, 0, ',', '.') }}
                      </span>
                      <span class="period">/ {{ $product->unit }}</span>
                  </div>
                  
                  <div class="price pt-2 mb-3">
                      <span class="currency">Stok :</span>
                      <span class="currency" id="stock-val-{{ $product->id }}">{{ $product->stock }}</span>
                      <span class="period">{{ $product->unit }}</span>
                  </div>

                    <form class="whatsapp-order-form" data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-price="{{ $product->purchase_price }}" data-max-stock="{{ $product->stock }}">
                        
                        <div class="d-flex align-items-center">
                            
                            <div class="input-group d-flex flex-row flex-nowrap me-2" style="width: 140px; min-width: 140px;">
                                <button class="btn btn-outline-secondary px-2 d-flex align-items-center justify-content-center" type="button" onclick="changeQty('{{ $product->id }}', -1)" style="width: 35px; min-width: 35px;">
                                    <i class="bi bi-dash-lg"></i>
                                </button>
                                
                                <input type="number" id="qty-{{ $product->id }}" class="form-control form-control-sm text-center fw-bold qty-input px-1" value="1" min="1" max="{{ $product->stock }}" onchange="validateQty('{{ $product->id }}')" style="flex-grow: 1; min-width: 0;">
                                
                                <button class="btn btn-outline-secondary px-2 d-flex align-items-center justify-content-center" type="button" onclick="changeQty('{{ $product->id }}', 1)" style="width: 35px; min-width: 35px;">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 text-nowrap">
                                Pesan <i class="bi bi-whatsapp"></i>
                            </button>

                        </div>

                        <div id="error-{{ $product->id }}" class="text-danger small text-center d-none"></div>
                    </form>

              </div> --}}
          </div>


        </div>

      </div>

    </section><!-- /Pricing Section -->
<script>
// Fungsi untuk tombol plus minus
function changeQty(productId, amount) {
    const input = document.getElementById(`qty-${productId}`);
    let currentVal = parseInt(input.value) || 1;
    
    input.value = currentVal + amount;
    validateQty(productId); // Jalankan validasi setelah nilai diubah
}

// Fungsi validasi input agar tidak kurang dari 1 atau melebihi stok
function validateQty(productId) {
    const input = document.getElementById(`qty-${productId}`);
    const errorDiv = document.getElementById(`error-${productId}`);
    const maxStock = parseInt(input.getAttribute('max'));
    let currentVal = parseInt(input.value);

    // Reset state error
    errorDiv.classList.add('d-none');
    errorDiv.innerText = '';

    if (isNaN(currentVal) || currentVal < 1) {
        input.value = 1;
        errorDiv.innerText = 'Minimal pemesanan adalah 1 barang.';
        errorDiv.classList.remove('d-none');
    } else if (currentVal > maxStock) {
        input.value = maxStock;
        errorDiv.innerText = `Stok tidak mencukupi! Maksimal ${maxStock} ${input.getAttribute('unit') || 'item'}.`;
        errorDiv.classList.remove('d-none');
    }
}

// Event handler saat form di-submit untuk redirect WA
document.querySelectorAll('.whatsapp-order-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const productId = this.getAttribute('data-product-id');
        const productName = this.getAttribute('data-product-name');
        const productPrice = parseFloat(this.getAttribute('data-product-price'));
        const maxStock = parseInt(this.getAttribute('data-max-stock'));
        
        const qty = parseInt(document.getElementById(`qty-${productId}`).value) || 1;
        
        // Cek darurat sebelum redirect
        if(qty > maxStock) {
            validateQty(productId);
            return;
        }

        const totalHarga = productPrice * qty;
        
        // Format Rupiah untuk teks WA
        const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

        // Ambil nomor tujuan dari variabel global profile Laravel
        let targetPhone = "{{ $globalProfile->phone }}".replace(/\D/g, '');
        if (targetPhone.startsWith('0')) {
            targetPhone = '62' + targetPhone.slice(1);
        }

        // Susun teks pesan WhatsApp
        const textMessage = `Halo, saya ingin memesan produk berikut:%0A%0A` +
                            `*Produk:* ${productName}%0A` +
                            `*Jumlah:* ${qty}%0A` +
                            `*Total Harga:* ${formatter.format(totalHarga)}%0A%0A` +
                            `Mohon informasi untuk ketersediaan dan pembayarannya. Terima kasih!`;

        const whatsappUrl = `https://wa.me/${targetPhone}?text=${encodeURIComponent(textMessage.replace(/%0A/g, '\n'))}`;
        
        window.open(whatsappUrl, '_blank');
    });
});
</script>

@endsection