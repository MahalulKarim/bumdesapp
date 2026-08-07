<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('kasir.products.import') }}" method="POST" enctype="multipart/form-data">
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