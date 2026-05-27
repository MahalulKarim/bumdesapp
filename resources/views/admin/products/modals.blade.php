<!-- Modal Edit -->
<div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST"enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">Edit Produk: {{ $product->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">SKU</label>
                            <input type="text" name="sku" class="form-control" value="{{ $product->sku }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Satuan</label>
                            <input type="text" name="unit" class="form-control" list="unitOptionsEdit" value="{{ $product->unit }}" required>
                            <datalist id="unitOptionsEdit">
                                <option value="Pcs">
                                <option value="Kg">
                                <option value="Liter">
                                <option value="Box">
                                <option value="Bungkus">
                                <option value="Karung">
                            </datalist>
                        </div>
                                                
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Stok</label>
                            <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Min. Stok</label>
                            <input type="number" name="min_stock" class="form-control" value="{{ $product->min_stock }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-danger">Harga Modal</label>
                            <input type="number" name="purchase_price" class="form-control" value="{{ intval($product->purchase_price) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-success">Harga Umum</label>
                            <input type="number" name="price_common" class="form-control" value="{{ intval($product->price_common) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Harga Member</label>
                            <input type="number" name="price_member" class="form-control" value="{{ intval($product->price_member) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-warning">Harga Grosir</label>
                            <input type="number" name="price_wholesale" class="form-control" value="{{ intval($product->price_wholesale) }}" required>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ubah Gambar Produk (Opsional)</label>
                                
                                <!-- INPUT FILE ASLI DISEMBUNYIKAN (Menggunakan ID Dinamis) -->
                                <input type="file" 
                                    class="d-none edit-image-input" 
                                    id="edit_image_{{ $product->id }}" 
                                    name="image" 
                                    accept="image/*" 
                                    data-product-id="{{ $product->id }}">

                                <!-- KOTAK PREVIEW EDITABLE (Menggunakan ID Dinamis) -->
                                <label for="edit_image_{{ $product->id }}" 
                                    id="edit-preview-container-{{ $product->id }}" 
                                    class="mt-1 d-flex align-items-center justify-content-center bg-light rounded" 
                                    style="width: 100%; max-width: 220px; height: 220px; border: 2px dashed #cbd5e1; border-radius: 12px; cursor: pointer; overflow: hidden; position: relative; transition: all 0.2s ease-in-out;">
                                    
                                    <!-- KEADAAN 1: JIKA SUDAH ADA GAMBAR LAMA DI DATABASE -->
                                    @if($product->image)
                                        <img id="edit-image-preview-{{ $product->id }}" 
                                            src="{{ asset('storage/' . $product->image) }}" 
                                            alt="Pratinjau Gambar" 
                                            style="width: 100%; height: 100%; object-fit: contain; padding: 10px; background-color: #f8f9fa;">
                                        
                                        <div id="edit-placeholder-{{ $product->id }}" class="text-center p-3 d-none">
                                            <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-2" style="width: 50px; height: 50px;">
                                                <i class="bi bi-cloud-arrow-up fs-3 text-warning"></i>
                                            </div>
                                            <small class="fw-semibold d-block text-dark">Pilih Gambar Baru</small>
                                        </div>

                                    <!-- KEADAAN 2: JIKA GAMBAR SEBELUMNYA MASIH KOSONG -->
                                    @else
                                        <img id="edit-image-preview-{{ $product->id }}" 
                                            src="#" 
                                            alt="Pratinjau Gambar" 
                                            class="d-none" 
                                            style="width: 100%; height: 100%; object-fit: contain; padding: 10px; background-color: #f8f9fa;">
                                        
                                        <div id="edit-placeholder-{{ $product->id }}" class="text-center p-3">
                                            <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-2" style="width: 50px; height: 50px;">
                                                <i class="bi bi-cloud-arrow-up fs-3 text-warning" style="font-size:30px;margin-left:-13px;margin-top:-30px"></i>
                                            </div>
                                            <small class="fw-semibold d-block text-dark">Unggah Gambar</small>
                                            <span class="text-muted d-block" style="font-size: 11px;">Klik untuk tambah gambar</span>
                                        </div>
                                    @endif
                                    
                                    <!-- Efek Overlay Hover Universal saat Kursor Masuk -->
                                    <div id="edit-hover-overlay-{{ $product->id }}" 
                                        class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-white text-center class-overlay-trigger" 
                                        style="background: rgba(0, 0, 0, 0.4); font-size: 12px; font-weight: 500; opacity: 0; transition: opacity 0.2s ease-in-out;">
                                        Ganti Gambar
                                    </div>
                                </label>

                                <div class="form-text mt-2">Format: JPG, JPEG, PNG. Maksimal 2MB.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Import Data Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <h6><i class="bi bi-info-circle"></i> Aturan Penting:</h6>
                        <ul class="small mb-0">
                            <li>Gunakan format file <strong>.xlsx</strong></li>
                            <li>Kolom kategori akan dibuat otomatis jika belum ada di sistem.</li>
                            <li>Jika SKU sudah ada, data produk akan diperbarui (Update).</li>
                            <li>Untuk fomat importnya silahkan download <a href="{{ asset('asset/formatimport/formatimportproduk.xlsx') }}" target="_blank">Disini</a></li>
                        </ul>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih File Excel</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Mulai Proses Import</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal Hapus (Sama seperti Kategori) -->
<div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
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
    
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    // 1. Logika untuk Menangani Perubahan File Gambar Baru
    document.querySelectorAll('.edit-image-input').forEach(function (input) {
        input.addEventListener('change', function (event) {
            const productId = this.getAttribute('data-product-id');
            const file = event.target.files[0];
            
            const preview = document.getElementById(`edit-image-preview-${productId}`);
            const placeholder = document.getElementById(`edit-placeholder-${productId}`);
            const container = document.getElementById(`edit-preview-container-${productId}`);

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none'); // Pastikan tag img tampil
                    if (placeholder) placeholder.classList.add('d-none'); // Sembunyikan ikon teks jika ada
                    container.style.border = '2px solid #f59e0b'; // Ubah warna border jadi oranye/kuning penanda edit
                }
                reader.readAsDataURL(file);
            }
        });
    });

    // 2. Logika Efek Hover Overlay "Ganti Gambar" untuk Seluruh Modal Edit
    document.querySelectorAll('[id^="edit-preview-container-"]').forEach(function (container) {
        const productId = container.id.replace('edit-preview-container-', '');
        const overlay = document.getElementById(`edit-hover-overlay-${productId}`);
        const preview = document.getElementById(`edit-image-preview-${productId}`);

        container.addEventListener('mouseenter', function () {
            // Overlay hanya muncul jika kotak tersebut sudah berisi gambar (baik gambar lama atau preview baru)
            if (preview && !preview.classList.contains('d-none') && preview.getAttribute('src') !== '#') {
                overlay.style.opacity = '1';
            }
        });

        container.addEventListener('mouseleave', function () {
            if (overlay) {
                overlay.style.opacity = '0';
            }
        });
    });
});
</script>