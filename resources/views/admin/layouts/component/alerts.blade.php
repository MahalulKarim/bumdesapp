        <style>
#posAlertModal {
    z-index: 99999 !important;
}


</style>
        <!-- Modal Alert Bootstrap DInamis -->
            <div class="modal fade" id="posAlertModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <!-- Icon Peringatan -->
                            <div class="text-warning mb-3">
                                <i class="bi bi-exclamation-triangle-fill" style="font-size: 3rem;"></i>
                            </div>
                            <!-- Pesan Error -->
                            <h5 class="modal-title fw-bold text-dark mb-2">Perhatian!</h5>
                            <p id="posAlertMessage" class="text-muted mb-4">Pesan peringatan akan muncul di sini.</p>
                            <!-- Tombol Tutup -->
                            <button type="button" class="btn btn-warning w-100 fw-bold text-white" data-bs-dismiss="modal">Mengerti</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Alert succes Bootstrap DInamis -->
            <div class="modal fade" id="posAlertSuccesModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <!-- Icon Peringatan -->
                            <div class="text-success mb-3">
                                <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                                
                            </div>
                            <!-- Pesan Error -->
                            <h5 class="modal-title fw-bold text-dark mb-2">Perhatian!</h5>
                            <p id="posAlertSuccessMessage" class="text-success mb-4">Pesan peringatan akan muncul di sini.</p>
                            <!-- Tombol Tutup -->
                            <button type="button" class="btn btn-success w-100 fw-bold text-white" data-bs-dismiss="modal">Mengerti</button>
                        </div>
                    </div>
                </div>
            </div>

               <!-- Modal Konfirmasi Hapus Tab Bootstrap -->
            <div class="modal fade" id="posConfirmModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <!-- Icon Bahaya -->
                            <div class="text-danger mb-3">
                                <i class="bi bi-exclamation-octagon-fill" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="modal-title fw-bold text-dark mb-2">Hapus Antrean?</h5>
                            <p class="text-muted mb-4">Apakah Anda yakin ingin menghapus seluruh isi <span id="confirmTargetName" class="fw-bold text-danger"></span>?</p>
                            
                            <!-- Pilihan Tombol -->
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-light w-50 fw-bold" data-bs-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-danger w-50 fw-bold" id="btn-confirm">Ya, Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                    function showAlert(message) {
                            $('#posAlertMessage').text(message);
                            const myModal = new bootstrap.Modal(document.getElementById('posAlertModal'));
                            myModal.show();
                        }
                        function showAlertSuccess(message) {
                            $('#posAlertSuccessMessage').text(message);
                            const myModal = new bootstrap.Modal(document.getElementById('posAlertSuccesModal'));
                            myModal.show();
                        }
            </script>