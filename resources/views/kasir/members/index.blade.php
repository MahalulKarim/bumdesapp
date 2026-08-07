@extends('kasir.layouts.app')
@php
    $title='Member'
@endphp
@section('content')
@include('kasir.layouts.component.alerts')

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between mb-3">
       
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Member</button>
        <form action="{{ route('kasir.members.index') }}" method="GET" class="d-flex">
       
            <input type="text" name="search" class="form-control me-2" placeholder="Cari nama, telp, atau kode..." value="{{ request('search') }}">
            <button class="btn btn-outline-primary" type="submit">Cari</button>
             @if(request()->filled('search'))
                <a href="{{ route('kasir.members.index') }}" class="btn btn-outline-secondary ms-2">Reset</a>
            @endif

    </form>
    </div>

    <div class="card card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Poin</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $m)
                    <tr>
                        <td>{{ $m->member_code }}</td>
                        <td>{{ $m->name }}</td>
                        <td>{{ $m->phone ?? '-' }}</td>
                        <td>{{ $m->points }}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $m->id }}">✏️ Edit</button>

                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $m->id }}">🗑️ Hapus</button>

                    <a href="{{ route('kasir.members.printCard', $m->id) }}" target="_blank" class="btn btn-sm btn-outline-info">
                        🖨️ Cetak Kartu
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="col-md-12">
        {{ $members->appends(['search' => request('search')])->links() }}
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('kasir.members.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5>Tambah Member</h5></div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="name">Nama</label>
                    <input type="text" name="name" class="form-control mb-2" placeholder="Nama" required>
                </div>
                <div class="mb-2">
                    <label for="phone">No Telepon</label>
                    <input type="number" name="phone" class="form-control" placeholder="No Telepon">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@foreach($members as $m)
<div class="modal fade" id="modalEdit{{ $m->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('kasir.members.update', $m->id) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header"><h5>Edit Member</h5></div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="name">Nama</label>
                    <input type="text" name="name" class="form-control mb-2" value="{{ $m->name }}" required>
                </div>
                <div class="mb-2">
                    <label for="phone">No Telepon</label>
                    <input type="number" name="phone" class="form-control" value="{{ $m->phone }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalHapus{{ $m->id }}" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form action="{{ route('kasir.members.destroy', $m->id) }}" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Konfirmasi</h5>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus data member <strong>{{ $m->name }}</strong>?
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection