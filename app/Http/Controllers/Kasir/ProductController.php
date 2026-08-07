<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Capital;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Shuchkin\SimpleXLSX;
use Shuchkin\SimpleXLSXGen;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil semua data kategori untuk dirender menjadi tombol di blade
        $categories = Category::orderBy('name', 'asc')->get();

        // 2. Query dasar produk dengan pencarian dan filter lengkap
        $products = Product::query()
            // Filter Berdasarkan Pencarian Teks Nama / SKU
            ->when($request->search, function ($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');
                });
            })
            // Filter Berdasarkan Klik Tombol Kategori
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            // KUNCI BARU: Filter Berdasarkan Tipe Produk (Bahan Baku / Produk Jual)
            ->when($request->product_type, function ($query, $productType) {
                $query->where('product_type', $productType);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString(); // Menjaga link pagination halaman tetap mengikat semua filter

        return view('kasir.products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'name'            => 'required|string|max:255',
            'sku'             => 'required|unique:products,sku',
            'purchase_price'  => 'required|numeric',
            'price_common'    => 'required|numeric',
            'price_member'    => 'required|numeric',
            'price_wholesale' => 'required|numeric',
            'stock'           => 'required|integer',
            'min_stock'       => 'required|integer',
            'product_type'       => 'required',
            'unit'       => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Batasan 2MB
        ]);
        $data = $val;

        // // Logika jika user mengunggah gambar
        // if ($request->hasFile('image')) {
        //     // Menyimpan gambar ke folder public/products
        //     $path = $request->file('image')->store('products', 'public');
        //     $data['image'] = $path;
        // } else {
        //     // Jika tidak di-input, di database tetap akan bernilai null
        //     $data['image'] = null; 
        // }
        $data['image'] = null;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                
                // Bersihkan nama file dari spasi agar aman di URL
                $namaOriginal = str_replace(' ', '_', $image->getClientOriginalName());
                $nameimage = time() . '_' . $namaOriginal;
                
                // Pindahkan file langsung ke folder public/image_pegawai
                $image->move(public_path('product'), $nameimage);
                $data['image']=$nameimage;
            }

        Product::create($data);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        if ($xlsx = SimpleXLSX::parse($request->file('file'))) {
            $rows = $xlsx->rows();
            $header = $rows[0]; // Baris pertama adalah judul kolom
            unset($rows[0]);    // Hapus baris judul dari data

            try {
                DB::beginTransaction();

                foreach ($rows as $row) {
                    // Mapping kolom berdasarkan urutan (0, 1, 2, dst)
                    // SKU(0), Nama(1), Kategori(2), Satuan(3), Stok(4), StokMin(5), Modal(6), Umum(7), Member(8), Grosir(9)
                    
                   if (empty($row[0])) continue; 

                    // --- PROSES NORMALISASI KATEGORI ---
                    // 1. Ambil nama, hapus spasi liar, dan buat huruf kapital di awal kata
                    $categoryName = ucwords(trim($row[2])); 
                    
                    // 2. Buat slug sebagai pembanding yang unik
                    $categorySlug = Str::slug($categoryName);

                    // 3. Gunakan updateOrCreate pada Kategori
                    // Mencari berdasarkan slug, jika tidak ada baru buat baru.
                    // Ini menjamin "Sembako" dan "sembako" akan lari ke ID yang sama.
                    $category = Category::updateOrCreate(
                        ['slug' => $categorySlug],
                        ['name' => $categoryName]
                    );
                    // ------------------------------------

                    Product::updateOrCreate(
                        ['sku' => $row[0]], 
                        [
                            'category_id'     => $category->id,
                            'name'            => $row[1],
                            'unit'            => $row[3] ?? 'pcs',
                            'stock'           => $row[4] ?? 0,
                            'min_stock'       => $row[5] ?? 0,
                            'purchase_price'  => $row[6] ?? 0,
                            'price_common'    => $row[7] ?? 0,
                            'price_member'    => $row[8] ?? 0,
                            'price_wholesale' => $row[9] ?? 0,
                        ]
                    );
                }

                DB::commit();
                return redirect()->back()->with('success', 'Import Excel Berhasil!');

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        } else {
            return redirect()->back()->with('error', SimpleXLSX::parseError());
        }
    }

public function exportExcel(Request $request) 
{
    // 1. Tarik data sesuai filter tanggal aktif
    $query = Capital::with('user');
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('date', [$request->start_date, $request->end_date]);
    }
    $capitals = $query->latest()->get();
    $totalCapital = $query->sum('amount');

    // 2. Siapkan Array untuk baris-baris Excel (Sesuai cara kerja SimpleXLSXGen)
    $rows = [];

    // Judul Besar Laporan (Gabung kolom / Merge dilakukan otomatis atau via styling jika didukung)
    $rows[] = ['<bold><size=14>LAPORAN ALIRAN MASUK MODAL AWAL BUMDES TEGALSARI</size></bold>'];
    
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $rows[] = ['Periode: ' . date('d/m/Y', strtotime($request->start_date)) . ' s/d ' . date('d/m/Y', strtotime($request->end_date))];
    } else {
        $rows[] = ['Periode: Semua Data'];
    }
    
    $rows[] = []; // Baris kosong untuk space/jarak

    // 3. Header Tabel (Row ke-4) + Beri Background Dark Grey & Teks Putih Tebal
    $rows[] = [
        '<style bgcolor="#343a40" color="#ffffff"><bold>No</bold></style>',
        '<style bgcolor="#343a40" color="#ffffff"><bold>Kode Registrasi</bold></style>',
        '<style bgcolor="#343a40" color="#ffffff"><bold>Asal Sumber Modal</bold></style>',
        '<style bgcolor="#343a40" color="#ffffff"><bold>Tanggal</bold></style>',
        '<style bgcolor="#343a40" color="#ffffff"><bold>Jumlah Modal (Rp)</bold></style>',
        '<style bgcolor="#343a40" color="#ffffff"><bold>Pencatat</bold></style>'
    ];

    // 4. Perulangan Data ke dalam baris Array
    foreach ($capitals as $index => $c) {
        $rows[] = [
            $index + 1,
            $c->capital_code,
            $c->source,
            date('d-m-Y', strtotime($c->date)),
            // Menggunakan format nomor rupiah murni agar terdeteksi number di excel
            (float) $c->amount, 
            $c->user->name ?? 'Admin'
        ];
    }

    // 5. Baris Total Akumulasi di Paling Bawah
    $rows[] = [
        '<style bgcolor="#e9ecef"><bold>TOTAL AKUMULASI MODAL DASAR USHA</bold></style>',
        '<style bgcolor="#e9ecef"></style>',
        '<style bgcolor="#e9ecef"></style>',
        '<style bgcolor="#e9ecef"></style>',
        '<style bgcolor="#e9ecef"><bold>' . (float)$totalCapital . '</bold></style>',
        '<style bgcolor="#e9ecef"></style>'
    ];

    // 6. Nama File Output .xlsx
    $fileName = 'Laporan_Modal_Awal_Bumdes_' . date('Ymd_His') . '.xlsx';

    // 7. Eksekusi Pembuatan & Auto Download menggunakan Engine SimpleXLSXGen
    SimpleXLSXGen::fromArray($rows)
        ->setDefaultFont('Arial')
        ->setDefaultFontSize(10)
        ->setColWidth(1, 6)   // Lebar Kolom No
        ->setColWidth(2, 20)  // Lebar Kolom Kode
        ->setColWidth(3, 30)  // Lebar Kolom Asal Sumber
        ->setColWidth(4, 15)  // Lebar Kolom Tanggal
        ->setColWidth(5, 20)  // Lebar Kolom Jumlah
        ->setColWidth(6, 18)  // Lebar Kolom Pencatat
        ->downloadAs($fileName);

    exit;
}

    public function update(Request $request, Product $product)
    {
        $val = $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'name'            => 'required|string|max:255',
            'sku'             => 'required|unique:products,sku,' . $product->id,
            'purchase_price'  => 'required|numeric',
            'price_common'    => 'required|numeric',
            'price_member'    => 'required|numeric',
            'price_wholesale' => 'required|numeric',
            'stock'           => 'required|integer',
            'min_stock'       => 'required|integer',
            'product_type'    => 'required',
            'unit'       => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $val;

        // Jika user mengunggah gambar baru
       

            if ($request->hasFile('image')) {
                
                $imagePath = public_path('product/' . $product->image);
                if ($product->image && File::exists($imagePath)) {
                    File::delete($imagePath);
                }

                $image = $request->file('image');
                
                // Bersihkan nama file dari spasi agar aman di URL
                $namaOriginal = str_replace(' ', '_', $image->getClientOriginalName());
                $nameimage = time() . '_' . $namaOriginal;
                
                // Pindahkan file langsung ke folder public/image_pegawai
                $image->move(public_path('product'), $nameimage);
                $data['image']=$nameimage;
            }
        // Update data ke database
        $product->update($data);

        return redirect()->back()->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        try {
            // 1. Simpan path foto dan nama file sebelum produk didelete
            // Misal di DB tersimpan nama filenya saja (contoh: "gambar.jpg")
            $imagePath = public_path('product/' . $product->image);

            // 2. Jalankan proses hapus produk di database terlebih dahulu
            // Jika ada relasi di tabel lain, baris ini akan langsung melempar QueryException (catch)
            $product->delete();

            // 3. Jika berhasil lolos dari $product->delete(), baru hapus foto fisiknya
            if ($product->image && File::exists($imagePath)) {
                File::delete($imagePath);
            }

            return redirect()->route('kasir.products.index')
                ->with('success', 'Produk dan gambar berhasil dihapus!');

        } catch (\Illuminate\Database\QueryException $e) {
            // Jika errornya karena Foreign Key Constraint / Sudah ada relasi (Code 23000)
            if ($e->getCode() === '23000' || str_contains($e->getMessage(), 'a foreign key constraint fails')) {
                return redirect()->back()
                    ->with('error', 'Gagal hapus! Data produk tidak dapat dihapus karena sudah memiliki relasi di tabel lain (riwayat transaksi/mutasi stok).');
            }

            // Jika ada error database lainnya
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan pada database saat menghapus produk.');
        }

    }
    public function printBarcode(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
        ]);

        $printQueue = [];

        // Looping data input rangkap print dari modal
        foreach ($request->products as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $qtyCetak = (int)$item['qty'];
                
                // Masukkan produk ke antrean print sebanyak jumlah rangkap yang diminta admin
                for ($i = 0; $i < $qtyCetak; $i++) {
                    $printQueue[] = [
                        'name' => $product->name,
                        'sku'  => $product->sku,
                        'price'=> $product->price_common
                    ];
                }
            }
        }

        return view('kasir.products.print_barcode_layout', compact('printQueue'));
    }
}
