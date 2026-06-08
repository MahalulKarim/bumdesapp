<!-- Modal Tambah Produk -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addModalLabel">Tambah Produk Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Baris 1: Nama & Kategori -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Beras" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Baris 2: SKU & Satuan -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">SKU / Barcode</label>
                            <input type="text" name="sku" class="form-control" placeholder="Scan atau ketik kode unik" required>
                        </div>
                       <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Type Produk</label>
                            <select name="product_type" id="" class="form-select">
                                <option value="produk_jual">Produk Jual (Muncul di Kasir POS)</option>
                                <option value="bahan_baku">Bahan Baku (Internal Produksi)</option>
                            </select>
                        </div>
                       <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Satuan Barang</label>
                            <input type="text" class="form-control" list="unitOptions" name="unit" placeholder="Pilih atau ketik satuan baru..." required>
                            <datalist id="unitOptions">
                                <option value="Pcs">
                                <option value="Kg">
                                <option value="Liter">
                                <option value="Box">
                                <option value="Bungkus">
                                <option value="Karung">
                                <option value="Ikat">
                                <option value="Lusin">
                                <option value="Lembar">
                                <option value="Batang">
                            </datalist>
                            <small class="text-muted">Contoh: Pcs, Kg, atau ketik satuan unik lainnya.</small>
                        </div>

                        <!-- Baris 3: Stok -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Stok Awal</label>
                            <input type="number" name="stock" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Peringatan Stok Minimum</label>
                            <input type="number" name="min_stock" class="form-control" value="5" min="1" required>
                            <small class="text-muted">Sistem akan memberi warna merah jika stok di bawah angka ini.</small>
                        </div>

                        <div class="col-12"><hr></div>

                        <!-- Baris 4: Harga Modal & Umum -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-danger">Harga Beli (Modal)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="purchase_price" class="form-control" placeholder="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-success">Harga Jual Umum</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="price_common" class="form-control" placeholder="0" required>
                            </div>
                        </div>

                        <!-- Baris 5: Harga Member & Grosir -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Harga Khusus Member</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="price_member" class="form-control" placeholder="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-warning">Harga Grosir / Warung</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="price_wholesale" class="form-control" placeholder="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Gambar Produk (Opsional)</label>
                                
                                <!-- INPUT FILE ASLI DISEMBUNYIKAN -->
                                <input type="file" class="d-none @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">

                                <!-- KOTAK PREVIEW YANG BISA DIKLIK -->
                                <label for="image" id="preview-container" class="mt-1 d-flex align-items-center justify-content-center bg-light rounded" 
                                    style="width: 100%; max-width: 220px; height: 220px; border: 2px dashed #cbd5e1; border-radius: 12px; cursor: pointer; overflow: hidden; position: relative; transition: all 0.2s ease-in-out;">
                                    
                                    <!-- Tampilan Default Sebelum Ada Gambar -->
                                    <div id="preview-placeholder" class="text-center p-3">
                                        <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-2" style="width: 50px; height: 50px;">
                                            <i class="bi bi-cloud-arrow-up text-primary" style="font-size:30px;margin-left:-13px;margin-top:-30px"></i>
                                        </div>
                                        <small class="fw-semibold d-block text-dark">Pilih Gambar Produk</small>
                                        <span class="text-muted d-block" style="font-size: 11px;">Klik area ini untuk mencari file</span>
                                    </div>

                                    <!-- Tag Gambar Pratinjau (Akan Terisi Otomatis Berkat JS) -->
                                    <img id="image-preview" src="#" alt="Pratinjau Gambar" class="d-none" 
                                        style="width: 100%; height: 100%; object-fit: contain; padding: 10px; background-color: #f8f9fa;">
                                    
                                    <!-- Efek Overlay Hover Saat Gambar Sudah Ada -->
                                    <div id="hover-overlay" class="d-none position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-white text-center" 
                                        style="background: rgba(0, 0, 0, 0.4); font-size: 12px; font-weight: 500;">
                                        Ganti Gambar
                                    </div>
                                </label>

                                <div class="form-text mt-2">Format: JPG, JPEG, PNG. Maksimal 2MB.</div>
                                
                                <!-- PENTING: Karena input disembunyikan, pesan error validasi ditaruh manual di bawah kotak -->
                                @error('image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('image').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('preview-placeholder');
    const overlay = document.getElementById('hover-overlay');
    const container = document.getElementById('preview-container');

    if (file) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('d-none'); // Tampilkan gambar
            placeholder.classList.add('d-none'); // Sembunyikan teks petunjuk
            
            // Mengubah border menjadi solid hijau/biru tipis menandakan file siap diunggah
            container.style.border = '2px solid #3b82f6';
            
            // Aktifkan logika hover overlay
            container.addEventListener('mouseenter', () => overlay.classList.remove('d-none'));
            container.addEventListener('mouseleave', () => overlay.classList.add('d-none'));
        }

        reader.readAsDataURL(file);
    } else {
        // Balikkan ke kondisi awal jika batal memilih gambar
        preview.src = '#';
        preview.classList.add('d-none');
        placeholder.classList.remove('d-none');
        overlay.classList.add('d-none');
        container.style.border = '2px dashed #cbd5e1';
    }
});
</script>