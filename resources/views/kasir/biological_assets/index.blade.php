@extends('kasir.layouts.app')
@php
    $title='Aset Biologis';
@endphp
@section('content')
@include('kasir.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
       <!-- HEADER TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-uppercase mb-0">Manajemen Aset Biologis</h5>
        </div>
        
        <button type="button" class="btn btn-primary fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalAdd">
            ➕ Tambah Aset Biologis
        </button>
    </div>
    <!-- PANEL FILTER & ACTION BUTTONS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 small">
            <form action="{{ route('kasir.biological-assets.index') }}" method="GET" class="d-flex align-items-center m-0">
               <div class="input-group input-group-sm">
                <span class="input-group-text bg-light text-dark" style="font-size: 11px;">Dari</span>
                <input type="date" name="tgl_mulai" value="{{ $tglMulai }}" class="form-control form-control-sm" style="width: 130px;">
            </div>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light text-dark" style="font-size: 11px;">Sampai</span>
                <input type="date" name="tgl_selesai" value="{{ $tglSelesai }}" class="form-control form-control-sm" style="width: 130px;">
            </div>
            <button type="submit" class="btn btn-light btn-sm fw-bold text-success shadow-sm">Filter</button>
            </form>

            <div class="card-body p-0 pt-3">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Batch</th>
                        <th>Nama Barang</th>
                        <th>Sisa Stok Fisik</th>
                        <th class="text-end">Penyusutan di Periode Ini</th>
                        <th class="text-end">Rugi Kematian (Periode Ini)</th>
                        <th class="text-end">Nilai Buku (Neraca Akhir)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanBulanan as $lap)
                    <tr>
                        <td class="font-monospace text-secondary" style="font-size: 13px;">{{ $lap['batch_code'] }}</td>
                        <td>{{ $lap['name'] }}</td>
                        <td>{{ $lap['sisa_stok'] }}</td>
                        <td class="text-end text-danger">Rp {{ number_format($lap['penyusutan'], 0, ',', '.') }}</td>
                        <td class="text-end text-danger fw-semibold">Rp {{ number_format($lap['mortalitas'], 0, ',', '.') }}</td>
                        <td class="text-end text-success fw-bold">Rp {{ number_format($lap['nilai_buku'], 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada data transaksi berjalan dari {{ $tglMulai }} sampai {{ $tglSelesai }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

           {{-- <form action="{{ route('kasir.biological-assets.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Oleh Petugas</label>
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">-- Semua Petugas --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ $userId == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-dark flex-fill fw-bold">🔍 Filter</button>
                    @if($startDate || $endDate || $userId)
                        <a href="{{ route('kasir.biological-assets.index') }}" class="btn btn-sm btn-outline-secondary">🔄 Reset</a>
                    @endif
                </div>
            </form> --}}
             
            <div class="border-top my-2 pt-2 d-flex justify-content-end gap-1">
                <a href="{{ route('kasir.biological-assets.exportExcel', request()->all()) }}" class="btn btn-sm btn-success fw-bold px-3">🟢 Excel (.xlsx)</a>
                {{-- <a href="{{ route('kasir.biological-assets.exportPdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger fw-bold px-3">🔴 Cetak PDF</a> --}}
            </div>
        </div>
    </div>

 

    

    <!-- DATA TABLE -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
         
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Batch</th>
                        <th>Nama</th>
                        <th>Sisa Stok</th>
                        <th>Nilai Awal</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                    <tr>
                        <td class="fw-bold text-secondary">{{ $asset->batch_code }}</td>
                        <td>{{ $asset->name }}</td>
                        <td><span class="badge bg-info text-dark">{{ $asset->current_quantity }} / {{ $asset->initial_quantity }} {{ $asset->unit }}</span></td>
                        <td>Rp {{ number_format($asset->purchase_cost, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $asset->status == 'aktif' ? 'bg-success' : 'bg-danger' }}">{{ strtoupper($asset->status) }}</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning fw-bold" data-bs-toggle="modal" data-bs-target="#mortalitasModal-{{ $asset->id }}">Mati</button>
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal-{{ $asset->id }}">Edit</button>
                            <form action="{{ route('kasir.biological-assets.destroy', $asset->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus batch ini secara permanen?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-link text-danger p-0 ms-2">Hapus</button>
                            </form>
                        </td>
                    </tr>
    
                    <div class="modal fade" id="mortalitasModal-{{ $asset->id }}"监管="false" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('kasir.biological-assets.mortalitas', $asset->id) }}" method="POST">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header bg-warning text-dark">
                                        <h5 class="modal-title fw-bold">Catat Kematian - {{ $asset->batch_code }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Jumlah Yang Mati / Hilang (Satuan: {{ $asset->unit }})</label>
                                            <input type="number" step="0.01" name="quantity_mati" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Tanggal Kejadian</label>
                                            <input type="date" name="mutation_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Keterangan / Alasan</label>
                                            <textarea name="note" class="form-control" rows="2" placeholder="Contoh: Mati karena perubahan suhu mendadak"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-modal="dismiss">Batal</button>
                                        <button type="submit" class="btn btn-warning fw-bold">Potong Stok & Simpan Rugi</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
    
                    <div class="modal fade" id="editModal-{{ $asset->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('kasir.biological-assets.update', $asset->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title">Edit Parameter Batch - {{ $asset->batch_code }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Komoditas</label>
                                            <input type="text" name="name" value="{{ $asset->name }}" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Total Harga Beli (Rp)</label>
                                            <input type="number" name="purchase_cost" value="{{ $asset->purchase_cost }}" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Taksiran Nilai Sisa (Rp)</label>
                                            <input type="number" name="salvage_value" value="{{ $asset->salvage_value }}" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Masa Manfaat (Bulan)</label>
                                            <input type="number" name="estimated_life" value="{{ $asset->estimated_life }}" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="aktif" {{ $asset->status == 'aktif' ? 'selected' : '' }}>AKTIF</option>
                                                <option value="habis" {{ $asset->status == 'habis' ? 'selected' : '' }}>HABIS / PANEN</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">Update Data</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
    
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada batch aset biologis yang terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{!! $assets->links() !!}</div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="{{ route('kasir.biological-assets.store') }}" method="POST" class="modal-content border-0 shadow small">
            @csrf
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">Tambah Rekaman Aset Biologis</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Komoditas / Nama Aset</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Ayam Petelur Coklat Batch A" required>
                </div>
                <div class="row mb-3">
                    <div class="col-7">
                        <label class="form-label fw-semibold">Kuantitas Awal</label>
                        <input type="number" step="0.0001" id="input_qty" name="initial_quantity" class="form-control" placeholder="Contoh: 1000 atau 3.5" required>
                    </div>
                    <div class="col-5">
                        <label class="form-label fw-semibold">Satuan</label>
                            <input type="text" class="form-control" list="unitOptions" name="unit" placeholder="Pilih atau ketik satuan baru..." required>
                            <datalist id="unitOptions">
                                <option value="Ekor">
                                <option value="Kg">
                                <option value="Ton">
                                
                            </datalist>
                            <small class="text-muted">Contoh: Ekor, Kg, atau ketik satuan unik lainnya.</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Total Harga Beli Awal (Rp)</label>
                        <input type="number" name="purchase_cost" class="form-control" placeholder="Contoh: 80000000" required>
                    </div>
        
                    <div class="mb-3 p-3 bg-light rounded border">
                        <label class="form-label fw-bold text-primary d-flex justify-content-between">
                            <span>Taksiran Nilai Sisa/Afkir Total (Rp)</span>
                            <small class="text-muted fw-normal"><i class="bi bi-calculator me-1"></i>Kalkulator Otomatis</small>
                        </label>
                        <input type="number" id="input_salvage" name="salvage_value" class="form-control mb-2 fw-bold text-success" placeholder="0" required>
                        
                        <div class="row g-2">
                            <div class="col-8">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white">Rp</span>
                                    <input type="number" id="calc_price_per_unit" class="form-control" placeholder="Estimasi harga tua / ekor">
                                </div>
                            </div>
                            <div class="col-4">
                                <button type="button" id="btn_hitung_afkir" class="btn btn-sm btn-outline-primary w-100 fw-bold">Hitung</button>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 11px;">*Kalkulator mengalikan Kuantitas Awal dengan taksiran harga jual per ekor/satuan.</small>
                    </div>
        
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Mulai Produktif / Tebar</label>
                        <input type="date" name="purchase_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Masa Manfaat Siklus (Bulan)</label>
                        <input type="number" name="estimated_life" class="form-control" placeholder="Contoh: 16 (untuk ayam), 4 (untuk lele)" required>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm border-0 bg-gradient text-dark bg-light border-start border-4 border-info">
                <div class="card-body">
                    <h6 class="fw-bold text-info-emphasis mb-3"><i class="bi bi-info-circle-fill me-2"></i>Petunjuk Pengisian Akuntansi Biologis</h6>
                    <ul class="text-secondary ps-3 mb-0" style="font-size: 13px; line-height: 1.6;">
                        <li class="mb-2"><strong class="text-dark">Sistem Kloter (Batch):</strong> Jangan gabungkan pembelian baru ke data lama. Buat baris baru tiap pembelian agar kalkulasi harga rata-rata tetap akurat jika harga pasar berubah.</li>
                        <li class="mb-2"><strong class="text-dark">Kuantitas Desimal:</strong> Mendukung pengisian komoditas berat seperti benih ikan seberat <span class="badge bg-secondary">3.5</span> ton. Jika ayam petelur, masukkan angka bulat utuh.</li>
                        <li class="mb-2"><strong class="text-dark">Nilai Sisa/Afkir:</strong> Taksiran uang yang kembali saat aset tua/panen. Jika berupa benih/pakan yang habis tanpa sisa, biarkan bernilai <strong class="text-dark">0</strong>.</li>
                        <li><strong class="text-dark">Masa Manfaat:</strong> Lama waktu komoditas dapat menghasilkan pendapatan produktif dalam hitungan bulan sebelum masuk masa afkir/panen total.</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-dark fw-bold px-3">💾 Simpan Aset</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="formEdit" method="POST" class="modal-content border-0 shadow small">
            @csrf @method('PUT')
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold">✏️ Ubah Data Aset Biologis</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-lg-6 mb-2">
                    <label for="">Nama Asset</label>
                    <input
                    type="text"
                    name="nama_asset"
                    class="form-control mb-2"
                    placeholder="Nama Asset" required id="edit_nama_asset">
                </div>
                <div class="col-lg-6 mb-2">
                    <label for="">Jumlah</label>
                    <input
                    type="number"
                    step="1"
                    name="jumlah_awal"
                    class="form-control mb-2"
                    placeholder="Jumlah" required id="edit_jumlah_awal">
                </div>
                <div class="col-lg-6 mb-2">
                    <label for="">Satuan</label>
                    <input type="text" class="form-control" list="unitOptions" name="unit" placeholder="Pilih atau ketik satuan baru..." required id="edit_unit">
                            <datalist id="unitOptions">
                                <option value="Ekor">
                                <option value="Buah">
                                <option value="Batang">
                            </datalist>
                            <small class="text-muted">Contoh: Ekor, Buah, atau ketik satuan unik lainnya.</small>
                </div>
                <div class="col-lg-6 mb-2">
                    <label for="">Harga Satuan</label>
                    <input
                        type="number"
                        step="1"
                        name="harga_satuan"
                        class="form-control mb-2 "
                        placeholder="Harga Satuan" required id="edit_harga_satuan">
                        <small>Masukkan Tanpa Titik!</small>
                </div>
                <div class="col-lg-6 mb-2">
                    <label for="">Tanggal Masuk</label>
                    <input
                        type="date"
                        name="tanggal_masuk"
                        class="form-control" required value="{{ date('Y-m-d', strtotime('+30 days')) }}" id="edit_tanggal_masuk">
                </div>
                <div class="col-lg-12 mb-2">
                   
                        <label class="">Keterangan / Catatan</label>
                        <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="4" placeholder="Contoh: Beli awal"></textarea>
                    
                </div>


            </div>
            <div class="modal-footer bg-light border-top-0"><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-sm btn-primary fw-bold">Simpan Perubahan</button></div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form id="formDelete" method="POST" class="modal-content border-0 shadow small">
            @csrf @method('DELETE')
            <div class="modal-header bg-danger text-white py-2"><h6 class="modal-title fw-bold">⚠️ Hapus Aset?</h6><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body text-center py-4"><p class="mb-1 text-muted">Hapus data komponen aset biologis ini?</p>
               
                <h6 class="fw-bold text-dark mb-0" id="delete_target_name"></h6>
             <h6 class="text-center text-danger">DATA YANG DIHAPUS TIDAK DAPAT DIKEMBALIKAN!</h6>
            </div>

            <div class="modal-footer bg-light border-top-0 d-flex justify-content-center py-2"><button type="button" class="btn btn-xs btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-xs btn-danger fw-bold">Ya, Hapus!</button></div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
        document.getElementById('btn_hitung_afkir').addEventListener('click', function() {
            // Ambil kuantitas dari input form utama
            const qty = parseFloat(document.getElementById('input_qty').value);
            // Ambil estimasi harga per unit dari kalkulator kecil
            const pricePerUnit = parseFloat(document.getElementById('calc_price_per_unit').value);

            if (isNaN(qty) || qty <= 0) {
                showAlert('Silakan isi "Kuantitas Awal" terlebih dahulu di form atas.');
                document.getElementById('input_qty').focus();
                return;
            }

            if (isNaN(pricePerUnit) || pricePerUnit < 0) {
                showAlert('Silakan masukkan estimasi harga tua/afkir per ekor/satuan.');
                document.getElementById('calc_price_per_unit').focus();
                return;
            }

            // Hitung total nilai sisa secara desimal proporsional
            const totalSalvage = Math.round(qty * pricePerUnit);

            // Set langsung nilainya ke input form salvage_value utama
            document.getElementById('input_salvage').value = totalSalvage;
        });
    </script>
@endsection