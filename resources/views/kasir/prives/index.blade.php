@extends('kasir.layouts.app')
@php
    $title='Penarikan Modal (Prive)';
@endphp
@section('content')
@include('kasir.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white py-2">
                    <h6 class="card-title mb-0 fw-bold small">💸 Catat Penarikan Prive</h6>
                </div>
                <form action="{{ route('kasir.prives.store') }}" method="POST">
                    @csrf
                    <div class="card-body bg-light small">
                        <div class="mb-2">
                            <label class="fw-bold text-secondary mb-1">Keperluan / Nama Anggota</label>
                            <input type="text" name="destination" class="form-control form-control-sm" placeholder="Contoh: (Direktur)" required>
                        </div>
                        <div class="mb-2">
                            <label class="fw-bold text-secondary mb-1">Nominal Dana (Rp)</label>
                            <input type="text" name="amount" class="form-control form-control-sm input-rupiah" placeholder="Masukkan jumlah uang" required>
                        </div>
                       <div class="mb-2">
                            <label class="fw-bold text-secondary mb-1">Tanggal Penarikan</label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-0">
                            <label class="fw-bold text-secondary mb-1">Keterangan Catatan</label>
                            <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Keterangan opsional..."></textarea>
                        </div>
                    </div>
                    <div class="card-footer bg-white py-2 text-end">
                        <button type="submit" class="btn btn-primary fw-bold w-100">💾 Amankan Catatan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body bg-light p-3 small">
                    <form action="{{ route('kasir.prives.index') }}" method="GET" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="small fw-bold text-secondary mb-1">Dari Tanggal</label>
                            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold text-secondary mb-1">Sampai Tanggal</label>
                            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-4 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-dark flex-fill fw-bold">🔍 Filter</button>
                            @if(request('start_date') || request('end_date'))
                                <a href="{{ route('kasir.prives.index') }}" class="btn btn-sm btn-outline-secondary">🔄</a>
                            @endif
                        </div>
                    </form>
                    <div class="border-top my-2 pt-2 d-flex justify-content-end gap-1">
                        <a href="{{ route('kasir.prives.exportExcel', request()->all()) }}" class="btn btn-sm btn-success fw-bold px-3">🟢 Export Excel (.xlsx)</a>
                        <a href="{{ route('kasir.prives.exportPdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger fw-bold px-3">🔴 Cetak PDF / Print</a>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-white border-start border-danger border-4 rounded shadow-sm mb-3">
                <small class="text-muted d-block text-uppercase fw-bold small">Total Penarikan Prive Terpilih</small>
                <h3 class="fw-bold text-danger mb-0">Rp {{ number_format($totalPrive, 0, ',', '.') }}</h3>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="scrollable-table-area">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-dark" style="position: sticky; top: 0; z-index: 10;">
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>Kode Prive</th>
                                        <th>Keperluan / Penarik</th>
                                        <th>Tanggal</th>
                                        <th class="text-end">Jumlah Dana</th>
                                        <th>Pencatat</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($prives as $index => $p)
                                    <tr>
                                        <td class="text-center">{{ $prives->firstItem() + $index }}</td>
                                        <td><code>{{ $p->prive_code }}</code></td>
                                        <td class="fw-semibold">{{ $p->destination }}</td>
                                        <td>{{ Carbon\Carbon::parse($p->date)->format('d-m-Y') }}</td>
                                        <td class="text-end fw-bold text-danger">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                                        <td><small class="text-muted">{{ $p->user->name ?? 'Admin' }}</small></td>
                                        <td class="text-center">
                                            <div class="btn-group gap-1">
                                                <button type="button" class="btn btn-xs btn-outline-warning py-0 px-1 btn-trigger-edit-prive"
                                                        data-id="{{ $p->id }}" data-code="{{ $p->prive_code }}" data-destination="{{ $p->destination }}"
                                                        data-amount="{{ $p->amount }}" data-date="{{ $p->date }}" data-description="{{ $p->description }}"
                                                        data-route="{{ route('kasir.prives.update', $p->id) }}">✏️</button>
                                                <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1 btn-trigger-delete" 
                                                        data-name="{{ $p->prive_code }}" data-route="{{ route('kasir.prives.destroy', $p->id) }}">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data penarikan modal (prive).</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @if($prives->hasPages())
                <div class="card-footer bg-white py-2"><div class="">{{ $prives->links() }}</div></div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editPriveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold small">✏️ Edit Catatan Prive (<span id="edit-prive-code"></span>)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPrive" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body bg-light small">
                    <div class="mb-2">
                        <label class="small fw-bold text-secondary mb-1">Keperluan / Nama Anggota</label>
                        <input type="text" name="destination" id="edit-destination" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-secondary mb-1">Nominal Dana (Rp)</label>
                        <input type="text" name="amount" id="edit-amount" class="form-control form-control-sm input-rupiah" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-secondary mb-1">Tanggal Penarikan</label>
                        <input type="date" name="date" id="edit-date" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-0">
                        <label class="small fw-bold text-secondary mb-1">Keterangan Catatan</label>
                        <textarea name="description" id="edit-description" class="form-control form-control-sm" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-dark fw-bold">💾 Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // === MASKING RUPIAH ===
    const inputRupiahs = document.querySelectorAll('.input-rupiah');
    inputRupiahs.forEach(input => {
        input.addEventListener('input', function() { this.value = formatRupiah(this.value); });
    });

    function formatRupiah(angka) {
        if (!angka) return '';
        let string_angka = angka.toString();
        if (string_angka.includes('.')) {
            let parts = string_angka.split('.');
            if (parts[1] === '00' || parts[1] === '0') string_angka = parts[0];
        }
        let number_string = string_angka.replace(/[^,\d]/g, '').toString();
        let split = number_string.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        if (ribuan) { let separator = sisa ? '.' : ''; rupiah += separator + ribuan.join('.'); }
        return rupiah;
    }

    // === DYNAMIC EDIT TRIGGER ===
    const editModal = new bootstrap.Modal(document.getElementById('editPriveModal'));
    const formEdit = document.getElementById('formEditPrive');
    const txtCode = document.getElementById('edit-prive-code');
    const inDestination = document.getElementById('edit-destination');
    const inAmount = document.getElementById('edit-amount');
    const inDate = document.getElementById('edit-date');
    const inDescription = document.getElementById('edit-description');

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-trigger-edit-prive');
        if (btn) {
            e.preventDefault();
            txtCode.textContent = btn.getAttribute('data-code');
            inDestination.value = btn.getAttribute('data-destination');
            inAmount.value = formatRupiah(btn.getAttribute('data-amount'));
            inDate.value = btn.getAttribute('data-date');
            inDescription.value = btn.getAttribute('data-description') ?? '';
            formEdit.setAttribute('action', btn.getAttribute('data-route'));
            editModal.show();
        }
    });
});
</script>
@endsection