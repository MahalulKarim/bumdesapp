@extends('admin.layouts.app')
@include('admin.layouts.component.alerts')
@php
    $title='Pengembalian Transaksi'
@endphp
@section('content')
    <div class="container-fluid px-4 py-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Daftar Retur Barang</h5>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahRetur">
            <i class="fas fa-plus"></i> Tambah Retur Baru
        </button>
    </div>
   <div class="card shadow-sm">
        
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Tipe</th>
                        <th>Referensi (Nota)</th>
                        <th>Qty</th>
                        <th>Alasan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($returns as $retur)
                    <tr>
                        <td>{{ $retur->return_date }}</td>
                        <td>
                            <span class="badge {{ $retur->type == 'penjualan' ? 'bg-info' : 'bg-warning' }}">
                                {{ ucfirst($retur->type) }}
                            </span>
                        </td>
                        <td>
                            {{-- Menampilkan nomor nota berdasarkan tipe --}}
                            @if($retur->type == 'penjualan' && $retur->transaction)
                                {{ $retur->transaction->invoice_number }}
                            @elseif($retur->type == 'pembelian' && $retur->purchase)
                                {{ $retur->purchase->purchase_code }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $retur->qty }}</td>
                        <td>{{ $retur->reason }}</td>
                        <td>
                            <form action="{{ route('admin.returns.destroy', $retur->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahRetur" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.returnstock.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Retur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tipe Retur</label>
                        <select name="type" class="form-select" id="selectType" required>
                            <option value="penjualan">Retur Penjualan</option>
                            <option value="pembelian">Retur Pembelian</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" id="label_reference">Kode Nota (Invoice / Purchase Code)</label>
                        <input type="text" id="input_code" name="code" class="form-control" placeholder="Masukkan kode nota" required>
                    </div>

                    <div id="detail_reference" class="p-2 mb-3 border rounded bg-light" style="display:none;">
                        <strong>Detail:</strong> <span id="display_detail"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah (Qty)</label>
                        <input type="number" name="qty" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="return_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alasan</label>
                        <textarea name="reason" class="form-control" rows="2" required></textarea>
                    </div>

                    <input type="hidden" name="transaction_id" id="modal_transaction_id">
                    <input type="hidden" name="purchase_id" id="modal_purchase_id">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const inputCode = document.getElementById('input_code');
const selectType = document.getElementById('selectType');
const detailDiv = document.getElementById('detail_reference');
const displayDetail = document.getElementById('display_detail');

inputCode.addEventListener('blur', function() {
    const code = this.value;
    const type = selectType.value;

    fetch(`/admin/returnstock/find-reference?type=${type}&code=${code}`)
        .then(response => response.json())
        .then(data => {
            if (data) {
                console.log(data);
                detailDiv.style.display = 'block';
                displayDetail.innerText = `Ditemukan! Tanggal: ${data.created_at}`;
                // Tambahkan hidden input untuk ID yang asli
                document.getElementById('modal_transaction_id').value = type === 'penjualan' ? data.id : '';
                document.getElementById('modal_purchase_id').value = type === 'pembelian' ? data.id : '';
            } else {
                alert('Nota tidak ditemukan!');
                detailDiv.style.display = 'none';
            }
        });
});
</script>
@endsection