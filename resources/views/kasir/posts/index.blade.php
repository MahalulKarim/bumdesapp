@extends('kasir.layouts.app')
@include('kasir.layouts.component.alerts')
@php
    $title='Berita'
@endphp
@section('content')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

<style>
    .upload-container {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: 0.3s;
        background: #f8f9fa;
        position: relative;
    }
    .upload-container:hover { border-color: #2E7D32; background: #e8f5e9; }
    .upload-container input { display: none; }
    .preview-box {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 8px;
        display: none;
        margin-top: 10px;
    }
    .inputImg {
        display: none;
    }
</style>

<div class="container-fluid px-4 py-4">
    <div class="row">
       <div class="d-flex justify-content-between align-items-center mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPost">
        + Tambah Berita
    </button>

    <form action="{{ route('kasir.posts.index') }}" method="GET" class="d-flex align-items-center gap-2">
        <div style="width: 160px;">
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        </div>

        <div style="width: 180px;">
            <select name="user_id" class="form-control">
                <option value="">-- Semua User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-dark">🔍 Filter</button>
          
             @if(request()->filled('start_date') || request()->filled('user_id'))
                 
            <a href="{{ route('kasir.posts.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>
   

    <div class="col-lg-12">
        <div class="card card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $p)
                        <tr>
                            <td>

                                @if($p->image)
                                        <img src="{{ asset('post/' . $p->image) }}" alt="{{ $p->title }}" class="rounded border" style="width: 40px; height: 40px; object-fit: cover; background-color: #f8f9fa;">
                                    @else
                                        <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px; min-width: 40px;">
                                            <i class="bi bi-newspaper fs-5"></i>
                                        </div>
                                    @endif
                            
                                {{-- <img src="{{ asset('post/'.$p->image) }}" width="50"> --}}
                            
                            </td>
                            <td>{{ $p->title }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-info" onclick="editModal({{ json_encode($p) }})">✏️ Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete({{ $p->id }})">
                                    <i class="fas fa-trash"></i>🗑️ Hapus
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="py-2">{{ $posts->links() }}</div>
            </div>
        </div>
    </div>

   
</div>

<div class="modal fade" id="modalPost" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form Berita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formPost" action="{{ route('kasir.posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Berita</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="Masukkan judul berita..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar Utama Berita</label>
                        
                        <label for="imageInput" class="upload-container w-100">
                            <div id="uploadPlaceholder">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 30px; color: #2E7D32;"></i>
                                <p class="mt-2 mb-0 text-muted">Klik untuk upload atau geser gambar kesini</p>
                            </div>
                            <img id="preview" class="preview-box">
                        </label>
                        
                        <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewImage(event)" class="inputImg">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Isi Berita</label>
                        <textarea name="content" id="summernote" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Berita</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form id="formEdit" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT') <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Berita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    
                    <div class="mb-3">
                        <label>Judul Berita</label>
                        <input type="text" name="title" id="editTitle" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Gambar (Biarkan kosong jika tidak diubah)</label>
                        <label for="editImageInput" class="upload-container w-100">
                            <div id="editPlaceholder" style="display:none;">
                                <p>Klik untuk ganti gambar</p>
                            </div>
                            <img id="previewEdit" class="preview-box" style="display:block;">
                        </label>
                        <input type="file" name="image" id="editImageInput" class="form-control" accept="image/*" onchange="previewEditImage(event)">
                    </div>

                    <div class="mb-3">
                        <label>Isi Berita</label>
                        <textarea name="content" id="summernoteEdit" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Berita</button>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus berita ini? Data yang sudah dihapus tidak dapat dikembalikan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>
    $(document).ready(function() {
        // Inisialisasi Summernote
        $('#summernote').summernote({
            height: 300,
            placeholder: 'Tulis isi berita di sini...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    });

    // Fungsi Preview Gambar
    function previewImage(event) {
        const preview = document.getElementById('preview');
        const placeholder = document.getElementById('uploadPlaceholder');
        const file = event.target.files[0];
        
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block'; // Tampilkan gambar
            placeholder.style.display = 'none'; // Sembunyikan icon upload
        }
    }

    // Reset saat modal ditutup
    $('#modalPost').on('hidden.bs.modal', function () {
        document.getElementById('preview').style.display = 'none';
        document.getElementById('uploadPlaceholder').style.display = 'block';
    });

    // Fungsi Reset Modal saat ditutup
    $('#modalPost').on('hidden.bs.modal', function () {
        $('#formPost')[0].reset();
        $('#preview').attr('src', '#').hide();
        $('#summernote').summernote('code', ''); // Reset isi summernote
    });
    function editModal(post) {
        // 1. Isi input dasar
        $('#editId').val(post.id);
        $('#editTitle').val(post.title);
        
        // 2. Isi Summernote
        $('#summernoteEdit').summernote('code', post.content);
        
        // 3. Tampilkan gambar lama
        if(post.image) {
            $('#previewEdit').attr('src', '/post/' + post.image).show();
        }
        
        // 4. Update route form action
        $('#formEdit').attr('action', '/kasir/posts/' + post.id);
        
        // 5. Tampilkan modal
        $('#modalEdit').modal('show');
    }

    function previewEditImage(event) {
        const preview = document.getElementById('previewEdit');
        preview.src = URL.createObjectURL(event.target.files[0]);
    }
    function confirmDelete(id) {
        // Arahkan action form ke route delete
        $('#deleteForm').attr('action', '/kasir/posts/' + id);
        // Tampilkan modal
        $('#modalDelete').modal('show');
    }
</script>
@endsection