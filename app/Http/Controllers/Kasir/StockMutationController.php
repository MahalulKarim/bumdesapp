<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\StockMutation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Shuchkin\SimpleXLSXGen;
use Illuminate\Support\Facades\Auth;

class StockMutationController extends Controller
{
    //
// Fungsi utama pencarian & paginasi
    public function index(Request $request)
    {
        $title = 'Kartu Stok';
        $categories = Category::all();

        // Panggil fungsi pembangun query agar filter sinkron antara web & excel
        $query = $this->buildFilterQuery($request);

        // KUNCI PAGINASI: Batasi 25 data per halaman agar load super ringan
        $mutations = $query->paginate(25)->withQueryString();
        

        return view('kasir.reports.stock_mutation', compact('title', 'mutations', 'categories'));
    }

  
    // Fungsi Ekspor ke Excel berbasis SimpleXLSXGen (Anti Corrupt & Murni .xlsx)
    public function exportExcel(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $mutations = $query->get(); // Ambil semua data khusus yang lolos filter saja

        // 1. Tentukan Header Kolom Excel
        $data = [
            ['No','Oleh', 'Tanggal Input','Tgl Nota', 'Nama Produk', 'SKU', 'Kategori', 'Tipe Mutasi', 'Masuk (+)', 'Keluar (-)', 'Sisa Stok Akhir', 'HPP Mutasi (Rp)', 'Kode Referensi', 'Keterangan']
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
                strtoupper($mut->type),
                (int)$mut->qty_in,
                (int)$mut->qty_out,
                (int)$mut->stock_snapshot,
                (float)$mut->cost_price,
                $mut->reference_reference,
                $mut->notes,
            ];
        }

        // 3. Generate dan Download menggunakan library andalanmu (Gaya penulisan sesuai bawaan tokomu)
        return SimpleXLSXGen::fromArray($data)
            ->downloadAs('Kartu_Stok_Export_' . date('Ymd_His') . '.xlsx');
    }

    /**
     * Helper Fungsi Filter Bersama (Biar Query-nya Sama Antara Layar & Cetak Excel)
     */
    private function buildFilterQuery(Request $request)
    {
        $query = StockMutation::with(['product.category','user'])->where('user_id',auth()->id())->latest();

        // 1. Filter Rentang Tanggal (Dari - Sampai)
        if ($request->filled('start_date') || $request->filled('end_date')) {
            
            if ($request->filled('start_date')) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            
            if ($request->filled('end_date')) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }
            
        } elseif ($request->filled('nota_date')) {
            // Hanya jalan jika rentang tanggal TIDAK diisi
            $query->whereDate('date', $request->nota_date);
        }

        // 2. Filter Pencarian Text
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_reference', 'LIKE', "%{$search}%")
                  ->orWhere('notes', 'LIKE', "%{$search}%")
                  ->orWhereHas('product', function($prodQuery) use ($search) {
                      $prodQuery->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('sku', 'LIKE', "%{$search}%");
                  });
            });
        }

        // 3. Filter Tipe Mutasi
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 4. Filter Kategori
        if ($request->filled('category_id')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        return $query;
    }
}
