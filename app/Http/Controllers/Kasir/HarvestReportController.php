<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMutation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Shuchkin\SimpleXLSXGen;

class HarvestReportController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = $this->buildFilterQuery($request);
       $mutations = $query->paginate(25)->withQueryString();
        
       $categories = Category::all();

        return view('kasir.reports.harvest', compact('mutations', 'categories'));
    }

    public function exportExcel(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $mutations = $query->get(); // Ambil semua data khusus yang lolos filter saja

        // 1. Tentukan Header Kolom Excel
        $data = [
            ['No','Oleh', 'Tanggal Input','Tgl Panen', 'Nama Produk', 'SKU', 'Kategori', 'Masuk (+)', 'Sisa Stok Akhir', 'HPP Mutasi (Rp)', 'Kode Referensi', 'Keterangan']
        ];

        // 2. Masukkan data mutasi ke dalam array excel
        foreach ($mutations as $index => $mut) {
            // Beri tanda petik satu (') di depan SKU agar angka 0 di depan tidak hilang di Excel
            $skuFormatted = $mut->product->sku ? "'" . $mut->product->sku : '-';

            $data[] = [
                $index + 1,
                $mut->user->name,
                $mut->created_at->format('d-m-Y'),
                Carbon::parse($mut->date)->format('d-m-Y'),
                $mut->product->name ?? 'Produk Dihapus',
                $skuFormatted,
                $mut->product->category->name ?? 'Tanpa Kategori',
                
                (int)$mut->qty_in,
               
                (int)$mut->stock_snapshot,
                (float)$mut->cost_price,
                $mut->reference_reference,
                $mut->notes,
            ];
        }

        // 3. Generate dan Download menggunakan library andalanmu (Gaya penulisan sesuai bawaan tokomu)
        return SimpleXLSXGen::fromArray($data)
            ->downloadAs('Hasil_Produksi_' . date('Ymd_His') . '.xlsx');
    }

    private function buildFilterQuery(Request $request)
    {
        // Tambahkan where('type', 'panen') langsung di sini agar berlaku untuk SEMUA kondisi
        $query = StockMutation::with(['product.category','user'])
                    ->where('type', 'panen') 
                    ->where('user_id',auth()->id())
                    ->latest();

        // 1. Filter Rentang Tanggal
        if ($request->filled('start_date') || $request->filled('end_date')) {
            if ($request->filled('start_date')) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            if ($request->filled('end_date')) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }
        } elseif ($request->filled('panen_date')) {
            $query->whereDate('date', $request->panen_date);
        }

        // 2. Filter Pencarian Text
        if ($request->filled('search')) {
            $search = $request->search;
            // Hapus where('type', 'panen') di sini karena sudah dipasang di query utama
            $query->where(function($q) use ($search) {
                $q->where('reference_reference', 'LIKE', "%{$search}%")
                ->orWhere('notes', 'LIKE', "%{$search}%")
                ->orWhereHas('product', function($prodQuery) use ($search) {
                    $prodQuery->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('sku', 'LIKE', "%{$search}%");
                });
            });
        }

        // 4. Filter Kategori
        if ($request->filled('category_id')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        return $query;
    }


    public function pemakaianIndex(Request $request)
    {
        $query = $this->buildFilterQueryUse($request);
       $mutations = $query->paginate(25)->withQueryString();
        
       $categories = Category::all();

    //    dd($mutations);
        return view('kasir.reports.harvest-pemakaian', compact('mutations', 'categories'));
    }

 public function pemakaianExportExcel(Request $request)
    {
        $query = $this->buildFilterQueryUse($request);
        $mutations = $query->get(); // Ambil semua data khusus yang lolos filter saja

        // 1. Tentukan Header Kolom Excel
        $data = [
            ['No','Oleh', 'Tanggal Input','Tgl Pakai', 'Nama Produk', 'SKU', 'Kategori', 'Keluar (-)', 'Sisa Stok Akhir', 'HPP Mutasi (Rp)', 'Kode Referensi', 'Keterangan']
        ];

        // 2. Masukkan data mutasi ke dalam array excel
        foreach ($mutations as $index => $mut) {
            // Beri tanda petik satu (') di depan SKU agar angka 0 di depan tidak hilang di Excel
            $skuFormatted = $mut->product->sku ? "'" . $mut->product->sku : '-';

            $data[] = [
                $index + 1,
                $mut->user->name,
                $mut->created_at->format('d-m-Y'),
                Carbon::parse($mut->date)->format('d-m-Y'),
                $mut->product->name ?? 'Produk Dihapus',
                $skuFormatted,
                $mut->product->category->name ?? 'Tanpa Kategori',
                
                (int)$mut->qty_out,
               
                (int)$mut->stock_snapshot,
                (float)$mut->cost_price,
                $mut->reference_reference,
                $mut->notes,
            ];
        }

        // 3. Generate dan Download menggunakan library andalanmu (Gaya penulisan sesuai bawaan tokomu)
        return SimpleXLSXGen::fromArray($data)
            ->downloadAs('Penggunaan_Bahan_Baku_' . date('Ymd_His') . '.xlsx');
    }








     private function buildFilterQueryUse(Request $request)
    {
        // Tambahkan where('type', 'pakai') langsung di sini agar berlaku untuk SEMUA kondisi
        $query = StockMutation::with(['product.category','user'])
                    ->where('type', 'pemakaian') 
                    ->latest();

        // 1. Filter Rentang Tanggal
        if ($request->filled('start_date') || $request->filled('end_date')) {
            if ($request->filled('start_date')) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            if ($request->filled('end_date')) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }
        } elseif ($request->filled('use_date')) {
            $query->whereDate('date', $request->use_date);
        }

        // 2. Filter Pencarian Text
        if ($request->filled('search')) {
            $search = $request->search;
            // Hapus where('type', 'pakai') di sini karena sudah dipasang di query utama
            $query->where(function($q) use ($search) {
                $q->where('reference_reference', 'LIKE', "%{$search}%")
                ->orWhere('notes', 'LIKE', "%{$search}%")
                ->orWhereHas('product', function($prodQuery) use ($search) {
                    $prodQuery->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('sku', 'LIKE', "%{$search}%");
                });
            });
        }

        // 4. Filter Kategori
        if ($request->filled('category_id')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        return $query;
    }

    public function destroy($id)
    {

        $stock = StockMutation::with('product')->findOrFail($id);
        $product = Product::find($stock->product_id);
                
                if ($product) {
                    $qtyPanen     = $stock->qty_in;
                    $biaya = $stock->cost_price; 
                    $date = $stock->date; 
                    $referenceCode = $stock->reference_reference; 
                    $globalNotes = $stock->notes; 
                    
                    $product->cancelStock( auth()->id() ?? 1,$date, $qtyPanen, $biaya, $referenceCode, $globalNotes);
                }
            $stock->delete(); 
    
       
        return back()->with('success', 'Panen dan mutasi stok berhasil dibatalkan.');

    }

    public function destroyPemakaian($id)
    {

        $stock = StockMutation::with('product')->findOrFail($id);
        $product = Product::find($stock->product_id);
                
                if ($product) {
                    $qtyPanen     = $stock->qty_out;
                    $biaya = $stock->cost_price; 
                    $date = $stock->date; 
                    $referenceCode = $stock->reference_reference; 
                    $globalNotes = $stock->notes; 
                    
                    $product->addStock( auth()->id() ?? 1,$date, $qtyPanen, $biaya, 'Batal Pakai', $referenceCode, $globalNotes);
                }
            $stock->delete(); 
    
       
        return back()->with('success', 'Panen dan mutasi stok berhasil dibatalkan.');

    }

}
