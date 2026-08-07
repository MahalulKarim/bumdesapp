<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ArsipController extends Controller
{
    //
    public function index(Request $request)
    {
       // 1. Tangkap parameter filter (Default ke awal bulan ini s/d hari ini jika kosong untuk efisiensi laporan)
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate   = $request->get('end_date', date('Y-m-d'));
        $userId    = $request->user_id;

        // 2. Inisialisasi Query Builder (JANGAN pakai get() di sini)
        $query = Arsip::query();

        // 3. Jalankan filter tanggal (karena sudah ada default, kita bisa langsung pasang)
        $query->whereBetween('tanggal', [$startDate, $endDate]);

        // Tambahan: Jika variabel $userId ingin digunakan untuk filter, buka comment di bawah ini:
        // if ($request->filled('user_id')) {
        //     $query->where('user_id', $userId);
        // }

        // 4. Lakukan sorting, paginasi, dan amankan query string untuk link halaman
        $arsips = $query->orderBy('tanggal', 'desc')
                    ->paginate(10)
                    ->withQueryString();
       

        return view('admin.arsips.index', compact('arsips','startDate', 'endDate'));
    }
    public function store(Request $request)
    {
        // 1. Validasi data sesuai dengan $fillable dan kebutuhan file (Gambar & PDF)
        $data = $request->validate([
            'nama'       => 'required|string|max:255',
            'keterangan' => 'required|string',
            'tanggal'    => 'required|date',
            'file'       => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048', // Maksimal 2MB
        ]);

        // 2. Handle upload file jika ada file yang diunggah
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            // Bersihkan nama file dari spasi agar aman di URL
            $namaOriginal = str_replace(' ', '_', $file->getClientOriginalName());
            $namaFileBaru = time() . '_' . $namaOriginal;
            
            // Pindahkan file langsung ke folder public/post
            $file->move(public_path('arsip'), $namaFileBaru);
            
            // Simpan nama filenya saja ke array data untuk database
            $data['file'] = $namaFileBaru;
        }

        // 3. Simpan ke database menggunakan Mass Assignment
        Arsip::create($data);

        return redirect()->back()->with('success', 'Data dan file berhasil disimpan!');
    }
    public function update(Request $request, $id)
    {
        // 1. Validasi
       // 1. Ambil data lama dari database terlebih dahulu
    $arsip = Arsip::findOrFail($id);

    // 2. Validasi (Ubah 'file' menjadi 'nullable' agar tidak wajib diisi saat edit)
    $request->validate([
        'nama'       => 'required|string|max:255',
        'keterangan' => 'required|string',
        'tanggal'    => 'required|date',
        'file'       => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048', // Nullable agar bisa lewat jika tidak ganti file
    ]);

    // 3. Persiapkan data dasar untuk diupdate
    $data = [
        'nama'       => $request->nama,
        'keterangan' => $request->keterangan,
        'tanggal'    => $request->tanggal,
    ];

    // 4. Proses jika ada file baru yang diunggah
    if ($request->hasFile('file')) {
        
        // Hapus file LAMA di folder public jika ada (Gunakan $arsip->file, bukan $post)
        if ($arsip->file) {
            $oldFilePath = public_path('arsip/' . $arsip->file);
            if (file_exists($oldFilePath)) {
                @unlink($oldFilePath); // Menghapus file lama secara aman
            }
        }

        $file = $request->file('file');
        
        // Bersihkan nama file baru dari spasi agar aman di URL
        $namaOriginal = str_replace(' ', '_', $file->getClientOriginalName());
        $namefile = time() . '_' . $namaOriginal;
        
        // Pindahkan file baru ke folder public/arsip (Sesuaikan dengan folder di view kamu)
        $file->move(public_path('arsip'), $namefile);
        
        // Masukkan nama file baru ke array data
        $data['file'] = $namefile;
    }

    // 5. Eksekusi update data ke database
    $arsip->update($data);

    return redirect()->back()->with('success', 'Data arsip berhasil diupdate!');
    }
    public function destroy($id)
{
    // 1. Cari data arsip berdasarkan ID, jika tidak ketemu akan otomatis error 404
    $arsip = Arsip::findOrFail($id);

    // 2. Cek apakah ada file yang tersimpan di database
    if ($arsip->file) {
        // Tentukan path absolut ke file tersebut di folder public/post
        $filePath = public_path('arsip/' . $arsip->file);

        // Periksa apakah file fisik benar-benar ada di storage server, lalu hapus
        if (file_exists($filePath)) {
            @unlink($filePath); // Menghapus file secara aman
        }
    }

    // 3. Hapus data dari database
    $arsip->delete();

    // 4. Redirect kembali dengan pesan sukses
    return redirect()->back()->with('success', 'Data arsip dan file fisiknya berhasil dihapus secara permanen!');
}
}
