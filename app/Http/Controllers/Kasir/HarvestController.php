<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class HarvestController extends Controller
{
    //
// 1. Tampilkan halaman utama (ringan tanpa load semua produk)
    public function index()
    {
        return view('kasir.harvest.index');
    }

    // 2. KUNCI BARU: API Pencarian Khusus Komoditi Hasil Ternak
    public function searchProduct(Request $request)
    {
        $search = $request->get('search');

        // Cari komoditi internal kandang berdasarkan Nama atau SKU
        $products = Product::where('product_type','produk_jual')->where(function($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('sku', 'LIKE', "%{$search}%");
            })
            ->take(10)
            ->get(['id', 'name', 'sku', 'purchase_price', 'unit']);

        return response()->json($products);
    }

    // 3. Update Fungsi Terima Banyak Barang Sekaligus
    public function recordPanen(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            // Generate 1 kode tracking untuk satu gerobak/kloter panen yang sama
            $referenceCode = 'PANEN-' . now()->format('Ymd') . '-' . Str::random(4);
            $globalNotes = $request->notes ?? 'Penerimaan hasil panen mandiri (Multi-item)';

            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                
                if ($product) {
                    $qtyPanen     = (int) $item['qty'];
                    $biayaInternal = (int) $item['cost_price']; // Taksiran modal pakan per pcs terbaru

                    // Masukkan ke stok toko & hitung Moving Average HPP berjalan
                    $product->addStock( auth()->id() ?? 1,$request->date, $qtyPanen, $biayaInternal, 'panen', $referenceCode, $globalNotes,);
                }
            }

            DB::commit();
            return response()->json([
                'success' => true, 
                'message' => 'Sukses! Semua item hasil panen berhasil dimasukkan ke stok toko.'
            ], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false, 
                'message' => 'Gagal menyimpan mutasi panen: ' . $e->getMessage()
            ], 500);
        }
    }
        // 3. Menampilkan Halaman Form Pemakaian Bahan Baku
    public function pemakaianIndex()
    {
        return view('kasir.harvest.pemakaian');
    }

    public function searchBahanBaku(Request $request)
    {
        $search = $request->get('search');

        // Pastikan HANYA tipe bahan_baku yang ditarik oleh database
        $products = Product::where('product_type', 'bahan_baku')
            ->where(function($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('sku', 'LIKE', "%{$search}%");
            })
            ->take(10)
            ->get(['id', 'name', 'sku']); // Hanya ambil kolom yang dibutuhkan saja agar query enteng

        return response()->json($products);
    }

    // 4. Memproses Pengurangan Stok Pakan / Bahan Baku (AJAX POST)
    public function storePemakaian(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            // Generate kode tracking pemakaian internal
            $referenceCode = 'USE-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4));
            $globalNotes = $request->notes ?? 'Pemakaian bahan baku / pakan rutin';

            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                
                if ($product) {
                    $qtyPakai = (int) $item['qty'];

                    // Validasi pengaman: Cek apakah stok di gudang cukup
                    if ($product->stock < $qtyPakai) {
                        throw new \Exception("Stok untuk {$product->name} tidak mencukupi! Sisa stok saat ini: {$product->stock}");
                    }

                    // PANGGIL FUNGSI BARU: Otomatis potong stok & buat kartu stok
                    $product->useStock(auth()->id() ?? 1,$request->date,$qtyPakai, $referenceCode, $globalNotes);
                }
            }

            DB::commit();
            return response()->json([
                'success' => true, 
                'message' => 'Sukses! Stok bahan baku telah dikurangi untuk pemakaian internal.'
            ], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false, 
                'message' => 'Gagal memproses pemakaian: ' . $e->getMessage()
            ], 500);
        }
    }
}
