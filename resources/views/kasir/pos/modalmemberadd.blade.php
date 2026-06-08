<!-- Modal Bootstrap 5: Tambah Member Baru -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            
            <!-- Header Modal -->
            <div class="modal-header bg-success text-white border-0 py-3">
                <h6 class="modal-title fw-bold id="addMemberModalLabel">
                    <i class="bi bi-person-plus-fill me-2"></i> Pendaftaran Member Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Form Input -->
            <form id="form-add-member">
                <div class="modal-body p-4">
                    <!-- Input Nama -->
                    <div class="mb-3">
                        <label for="member-name" class="form-label fw-bold small text-secondary mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" id="member-name" class="form-control text-capitalize" placeholder="Contoh: Ahmad" required autocomplete="off">
                        </div>
                    </div>
                    
                    <!-- Input No HP -->
                    <div class="mb-0">
                        <label for="member-phone" class="form-label fw-bold small text-secondary mb-1">No. WhatsApp / HP</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-whatsapp"></i></span>
                            <input type="tel" name="phone" id="member-phone" class="form-control" placeholder="08xxxxxxxxxx" oninput="this.value = this.value.replace(/[^0-9]/g, '');" autocomplete="off">
                        </div>
                        <div class="form-text text-muted xsmall mt-1">Gunakan angka saja tanpa spasi atau strip.</div>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light w-50 fw-bold border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success w-50 fw-bold" id="btn-save-member">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan
                    </button>
                </div>
            </form>
            
        </div>
    </div>
</div>