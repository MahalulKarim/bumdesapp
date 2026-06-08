@extends('admin.layouts.app')
@php
    $title='Modal Awal'
@endphp
@section('content')
@include('admin.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
    <h4 class="fw-bold text-dark mb-1">💰 Registrasi Modal Awal (Ekuitas)</h4>
    <p class="text-muted small">Pencatatan dana investasi atau modal segar awal luar operasional untuk perputaran kas toko.</p>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white py-2">
                    <h6 class="modal-title fw-bold text-white ">📝 Form Entry Saldo Modal</h6>
                </div>
                <div class="card-body bg-light ">
                    <form action="{{ route('admin.capitals.store') }}" method="POST">
                        @csrf
                        <div class="mb-2 pt-3">
                            <label class=" fw-bold text-secondary mb-1">Sumber / Pemberi Modal</label>
                            <input type="text" name="source" class="form-control form-control" placeholder="Contoh: Pemerintah Desa Tegalsari" required>
                        </div>
                        <div class="mb-2">
                            <label class="fw-bold text-secondary mb-1">Nominal Dana Tunai (Rp)</label>
                            <input type="text" name="amount" id="add-amount" class="form-control input-rupiah" placeholder="Masukkan jumlah uang mentah" required>
                        </div>
                        <div class="mb-2">
                            <label class=" fw-bold text-secondary mb-1">Tanggal Diserahkan</label>
                            <input type="date" name="date" class="form-control form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class=" fw-bold text-secondary mb-1">Keterangan Catatan</label>
                            <textarea name="description" class="form-control form-control" rows="3" placeholder="Detail keterangan (Opsional)..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Masukkan Saldo Modal</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8" style="max-height: 80vh; overflow-y: auto;">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body bg-light p-3 small">
                    <form action="{{ route('admin.capitals.index') }}" method="GET" id="filterForm" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="small fw-bold text-secondary mb-1">Dari Tanggal</label>
                            <input type="date" name="start_date" id="filter_start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold text-secondary mb-1">Sampai Tanggal</label>
                            <input type="date" name="end_date" id="filter_end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-4 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-dark flex-fill fw-bold">🔍 Filter</button>
                            @if(request('start_date') || request('end_date'))
                                <a href="{{ route('admin.capitals.index') }}" class="btn btn-sm btn-outline-secondary">🔄 Reset</a>
                            @endif
                        </div>
                    </form>
                    
                   <div class="border-top my-2 pt-2 d-flex justify-content-end gap-1">
                        <a href="{{ route('admin.capitals.exportExcel', request()->all()) }}" class="btn btn-sm btn-success fw-bold px-3">
                            🟢 Export Excel
                        </a>
                        
                        <a href="{{ route('admin.capitals.exportPdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger fw-bold px-3">
                            🔴 Cetak PDF / Print
                        </a>
                    </div>
                </div>
            </div>

            <div id="printArea">
                <div class="d-none d-print-block mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0">BUMDES TEGALSARI</h5>
                    <small class="text-muted">Laporan Rekapitulasi Aliran Masuk Modal Awal / Ekuitas</small>
                    @if(request('start_date') && request('end_date'))
                        <br><small class="fw-bold text-dark">Periode Dokumen: {{ Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') }} s/d {{ Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') }}</small>
                    @endif
                    <hr style="border-top: 2px solid #000; margin-top: 5px;">
                </div>

                <div class="p-3 bg-white border-start border-primary border-4 rounded shadow-sm mb-3">
                    <small class="text-muted d-block text-uppercase fw-bold small">Total Akumulasi Modal Dasar Usaha</small>
                    <h3 class="fw-bold text-primary mb-0">Rp {{ number_format($totalCapital, 0, ',', '.') }}</h3>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small" id="capitalTable">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>Kode Reg</th>
                                        <th>Asal Sumber</th>
                                        <th>Tanggal</th>
                                        <th class="text-end">Jumlah Modal</th>
                                        <th>Pencatat</th>
                                        <th class="text-center d-print-none">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($capitals as $index => $c)
                                    <tr>
                                        <td class="text-center">{{ $capitals->firstItem() + $index }}</td>
                                        <td><code>{{ $c->capital_code }}</code></td>
                                        <td class="fw-semibold">{{ $c->source }}</td>
                                        <td>{{ Carbon\Carbon::parse($c->date)->format('d-m-Y') }}</td>
                                        <td class="text-end fw-bold text-primary">Rp {{ number_format($c->amount, 0, ',', '.') }}</td>
                                        <td><small class="text-muted">{{ $c->user->name ?? 'Admin' }}</small></td>
                                        <td class="text-center d-print-none">
                                            <div class="btn-group gap-1">
                                                <button type="button" 
                                                        class="btn btn-xs btn-outline-warning py-0 px-1 btn-trigger-edit"
                                                        data-id="{{ $c->id }}"
                                                        data-code="{{ $c->capital_code }}"
                                                        data-source="{{ $c->source }}"
                                                        data-amount="{{ $c->amount }}"
                                                        data-date="{{ $c->date }}"
                                                        data-description="{{ $c->description }}"
                                                        data-route="{{ route('admin.capitals.update', $c->id) }}">
                                                    ✏️
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-xs btn-outline-danger py-0 px-1 btn-trigger-delete" 
                                                        data-name="{{ $c->capital_code }}"
                                                        data-route="{{ route('admin.capitals.destroy', $c->id) }}">
                                                    🗑️
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada dana modal awal yang didaftarkan ke sistem pada periode ini.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($capitals->hasPages())
                    <div class="card-footer bg-white py-2 d-print-none">
                        <div class="float-end">{{ $capitals->links() }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editCapitalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold small">✏️ Edit Pencatatan Modal (<span id="edit-title-code"></span>)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditCapital" action="" method="POST">
                @csrf
                @method('PUT')
                
                <div class="modal-body bg-light small">
                    <div class="mb-2">
                        <label class="small fw-bold text-secondary mb-1">Sumber / Pemberi Modal</label>
                        <input type="text" name="source" id="edit-source" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-secondary mb-1">Nominal Dana Tunai (Rp)</label>
                        <input type="text" name="amount" id="edit-amount" class="form-control form-control-sm input-rupiah" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-secondary mb-1">Tanggal Diserahkan</label>
                        <input type="date" name="date" id="edit-date" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-0">
                        <label class="small fw-bold text-secondary mb-1">Keterangan Catatan</label>
                        <textarea name="description" id="edit-description" class="form-control form-control-sm" rows="3" placeholder="Detail keterangan..."></textarea>
                    </div>
                </div>
                
                <div class="modal-footer bg-white py-2">
                    <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-dark px-3 fw-bold">💾 Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // === 1. FUNGSI OTOMATIS MASKING RUPIAH SAAT DIKETIK ===
    const inputRupiahs = document.querySelectorAll('.input-rupiah');
    
    inputRupiahs.forEach(function(input) {
        input.addEventListener('input', function() {
            this.value = formatRupiah(this.value);
        });
    });

function formatRupiah(angka) {
    if (!angka) return '';
    
    // 1. Ubah ke string dan paksa potong jika ada pecahan .00 di ekornya
    let string_angka = angka.toString();
    
    // Jika data dari database membawa pecahan berekor .00, kita belah dan ambil depannya saja
    if (string_angka.includes('.')) {
        let parts = string_angka.split('.');
        // Cek jika bagian belakangnya murni '00' atau pecahan '0'
        if (parts[1] === '00' || parts[1] === '0') {
            string_angka = parts[0];
        }
    }

    // 2. Lakukan pembersihan karakter non-angka seperti biasa
    let number_string = string_angka.replace(/[^,\d]/g, '').toString();
    let split = number_string.split(',');
    let sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    return rupiah;
}

    // === 2. LOGIKA TRIGGER EDIT MODAL (SINKRONISASI RUPIAH) ===
    const editModalEl = document.getElementById('editCapitalModal');
    const bootstrapEditModal = new bootstrap.Modal(editModalEl);
    
    const formEdit = document.getElementById('formEditCapital');
    const titleCode = document.getElementById('edit-title-code');
    const inputSource = document.getElementById('edit-source');
    const inputAmount = document.getElementById('edit-amount');
    const inputDate = document.getElementById('edit-date');
    const inputDescription = document.getElementById('edit-description');

    document.addEventListener('click', function(event) {
        const button = event.target.closest('.btn-trigger-edit');
        
        if (button) {
            event.preventDefault();
            
            let route = button.getAttribute('data-route');
            let code = button.getAttribute('data-code');
            let source = button.getAttribute('data-source');
            let amount = button.getAttribute('data-amount'); // Angka bersih dari DB, misal: 50000000
            let date = button.getAttribute('data-date');
            let description = button.getAttribute('data-description');

            titleCode.textContent = code;
            inputSource.value = source;
            inputDate.value = date;
            inputDescription.value = description ?? '';

            // SUNTIKKAN NILAI AMOUNT YANG SUDAH DIFORMAT JADI RUPIAH KE MODAL
            inputAmount.value = formatRupiah(amount);

            formEdit.setAttribute('action', route);
            bootstrapEditModal.show();
        }
    });
});


function exportToExcel() {
    const table = document.getElementById("capitalTable");
    
    // Melakukan kloning tabel agar manipulasi kolom tidak merusak tampilan asli di layar
    let tableClone = table.cloneNode(true);
    
    // Buang atau singkirkan kolom aksi (kolom paling terakhir) di setiap baris hasil ekspor excel
    const rows = tableClone.querySelectorAll("tr");
    rows.forEach(row => {
        if (row.lastElementChild) {
            row.removeChild(row.lastElementChild);
        }
    });

    let html = tableClone.outerHTML;
    
    // Format XML metadata agar file dibaca rapi dan tidak berantakan di Microsoft Excel
    let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
    let downloadLink = document.createElement("a");
    
    document.body.appendChild(downloadLink);
    downloadLink.href = url;
    downloadLink.download = 'Laporan_Modal_Awal_Bumdes_' + new Date().toISOString().slice(0,10) + '.xls';
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

// === FUNCTION 2. PRINT / EXPORT PDF SECARA NATIVE ===
function printReport() {
    // Memicu pembukaan jendela cetak bawaan browser
    // Kelas utilitas Bootstrap 'd-print-block' dan 'd-print-none' akan otomatis menyembunyikan form filter/aksi
    window.print();
}
</script>
@endsection