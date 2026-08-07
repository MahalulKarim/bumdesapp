@extends('kasir.layouts.app')
@include('kasir.layouts.component.alerts')
@php
    $title='Profil'
@endphp
@section('content')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<div class="container-fluid px-4 py-4">
    {{-- <div class="card border-0 shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">Profil</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('kasir.profiles.update',$profile->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Upload Logo Instansi</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            
                            @if($profile->logo)
                                <div class="mt-2">
                                    <small class="text-muted">Logo saat ini:</small><br>
                                    <img src="{{ asset('assets/logos/'.$profile->logo) }}" alt="Logo" width="100">
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Instansi</label>
                        <input type="text" name="instansi_name" class="form-control" value="{{ $profile->instansi_name ?? '' }}" required>
                        <div class="mb-2"></div>
                        <label class="form-label fw-semibold">No. Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ $profile->phone ?? '' }}" required>
                    </div>
                </div>

               <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi / Profil Singkat</label>
                    <textarea name="description" id="summernote" class="form-control" rows="4">{{ $profile->description ?? '' }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <textarea name="address" class="form-control" rows="2" required>{{ $profile->address ?? '' }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Link Facebook</label>
                        <input type="text" name="facebook" class="form-control" value="{{ $profile->facebook ?? '' }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Link Instagram</label>
                        <input type="text" name="instagram" class="form-control" value="{{ $profile->instagram ?? '' }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Google Maps Embed (Iframe)</label>
                    <textarea name="gmap_embed" class="form-control" rows="3">{{ $profile->gmap_embed ?? '' }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Profil</button>
            </form>
        </div>
    </div> --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Ubah Password dan Email</h5>
                <form action="{{ route('kasir.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                            value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                            {{-- Tidak perlu error di sini karena Laravel otomatis menghandle error confirmed di field 'password' --}}
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-warning fw-bold">Update Password</button>
                </form>
        </div>
    </div>
    {{-- <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Pengaturan</h5>
            <form action="{{ route('kasir.pos-setting.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label">Opsi Stok</label>
                        <select name="stock_policy" class="form-select" required>
                            <option value="1" {{ ($dataSetting[1] ?? '') == '1' ? 'selected' : '' }}>Batasi Stok</option>
                            <option value="2" {{ ($dataSetting[1] ?? '') == '2' ? 'selected' : '' }}>Abaikan Stok</option>
                            <option value="3" {{ ($dataSetting[1] ?? '') == '3' ? 'selected' : '' }}>Tetap kurangi Stok -0</option>
                        </select>
                    </div>
                    
                    <div class="mb-3 col-md-6">
                        <label class="form-label">Tampilan POS</label>
                        <select name="pos_view" class="form-select" required>
                            <option value="1" {{ ($dataSetting[2] ?? '') == '1' ? 'selected' : '' }}>Tampilan Standar</option>
                            <option value="2" {{ ($dataSetting[2] ?? '') == '2' ? 'selected' : '' }}>Tampilan Kartu</option>
                        </select>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label">Point Member</label>
                        <div class="input-group mb-3">
                             <span class="input-group-text" id="basic-addon2">Pembelian min</span>
                        <input type="text" class="form-control" placeholder="point-member" aria-label="point-member" aria-describedby="basic-addon2" value="{{ $dataSetting[3] ?? '' }}" name="point_member">
                        <span class="input-group-text" id="basic-addon2">= 1 Poin</span>
                        </div>

                    </div>
                </div>
                
                <button type="submit" class="btn btn-warning fw-bold">Update Pengaturan</button>
            </form>
        </div>
    </div> --}}
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            placeholder: 'Tuliskan deskripsi BUMDES di sini...',
            tabsize: 2,
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    });
</script>
@endsection