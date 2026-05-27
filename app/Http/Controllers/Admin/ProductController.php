<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        // 2. Query dasar produk dengan pencarian dan filter kategori sekaligus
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
            ->latest()
            ->paginate(12)
            ->withQueryString(); // Menjaga link pagination halaman tetap mengikat filter

        return view('admin.products.index', compact('products', 'categories'));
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
            'unit'       => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Batasan 2MB
        ]);
        $data = $val;

        // Logika jika user mengunggah gambar
        if ($request->hasFile('image')) {
            // Menyimpan gambar ke folder public/products
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        } else {
            // Jika tidak di-input, di database tetap akan bernilai null
            $data['image'] = null; 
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

    public function exportExcel()
    {
        // 1. Ambil data produk beserta relasi kategorinya
        $products = Product::with('category')->get();

        // 2. Tentukan Header Excel
        $data = [
            ['SKU', 'Nama Produk', 'Kategori', 'Satuan', 'Stok', 'Stok Min', 'Harga Modal', 'Harga Umum', 'Harga Member', 'Harga Grosir']
        ];

        // 3. Masukkan data produk ke dalam array
        foreach ($products as $p) {
            $data[] = [
                $p->sku,
                $p->name,
                $p->category->name ?? '-', // Ambil nama kategori
                $p->unit,
                (int)$p->stock,
                (int)$p->min_stock,
                (float)$p->purchase_price,
                (float)$p->price_common,
                (float)$p->price_member,
                (float)$p->price_wholesale,
            ];
        }

        // 4. Generate dan Download
        return SimpleXLSXGen::fromArray($data)
            ->downloadAs('Data_Produk_' . date('d-m-Y') . '.xlsx');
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
            'unit'       => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $val;

        // Jika user mengunggah gambar baru
        if ($request->hasFile('image')) {
            // 1. Hapus gambar lama dari server jika sebelumnya ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // 2. Simpan gambar baru ke folder produk
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Update data ke database
        $product->update($data);

        return redirect()->back()->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
     
    // 2. Cek apakah produk ini memiliki data file gambar
    if ($product->image) {
        // Cek secara fisik apakah filenya memang benar-benar ada di dalam disk public
        if (Storage::disk('public')->exists($product->image)) {
            // Hapus file gambar dari folder penyimpanan
            Storage::disk('public')->delete($product->image);
        }
    }

    // 3. Hapus baris data produk dari tabel database
    $product->delete();
    }
}
