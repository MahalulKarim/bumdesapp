<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payable;
use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    //
    public function index()
    {
        
        return view('admin.purchase.index');
    }
// 2. KUNCI BARU: API Pencarian Produk Cepat untuk Input Pembelian
    public function searchProduct(Request $request)
    {
        $search = $request->get('search');

        // Cari berdasarkan SKU atau Nama, limit maksimal 10 data agar query super cepat
        $products = Product::
            where(function($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('sku', 'LIKE', "%{$search}%");
            })
            ->take(10)
            ->get(['id', 'name', 'sku', 'purchase_price']); // Hanya ambil kolom yang butuh saja

        return response()->json($products);
    }


    public function storePurchase(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'total_amount' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount   = $request->total_amount;
            $payAmount     = $request->pay_amount;
            $debtAmount    = max(0, $totalAmount - $payAmount);
            $paymentStatus = $debtAmount > 0 ? 'kredit' : 'tunai';
            $purchaseCode  = 'PO-' . now()->format('Ymd') . '-' . rand(1000, 9999);

            $purchase = Purchase::create([
                'purchase_code'  => $purchaseCode,
                'supplier_name'  => $request->supplier_name,
                'payment_status' => $paymentStatus,
                'total_amount'   => $totalAmount,
                'pay_amount'     => $payAmount,
                'debt_amount'    => $debtAmount,
                'due_date'       => $request->due_date,
                'date'           => $request->purchase_date,
                'user_id'        => auth()->id() ?? 1,
            ]);

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['id']);
                
                // Tambah stok & hitung HPP Rata-rata otomatis
                $product->addStock(auth()->id() ?? 1,$request->purchase_date,$item['qty'], $item['cost_price'], 'pembelian', $purchaseCode);

                $purchase->details()->create([
                    'product_id' => $item['id'],
                    'qty'        => $item['qty'],
                    'cost_price' => $item['cost_price'],
                    'subtotal'   => $item['qty'] * $item['cost_price'],
                ]);
            }
            // =====================================================================
            // TRIGGER OTOMATIS: JIKA PEMBELIAN KREDIT, MASUKKAN KE UTANG DAGANG
            // =====================================================================
            if ($paymentStatus === 'kredit' && $debtAmount > 0) {
                    Payable::create([
                    'purchase_id'      => $purchase->id, // <--- Sudah sinkron menggunakan id dari variabel $purchase
                    'reference_number' => $purchase->purchase_code, // Menggunakan nomor PO internal toko
                    'supplier_name'    => $purchase->supplier_name,
                    'total_amount'     => $purchase->total_amount,
                    'paid_amount'      => $purchase->pay_amount, // DP awal yang dibayarkan ke supplier
                    'remaining_amount' => $purchase->debt_amount, // Sisa utang yang harus dilunasi
                    'due_date'         => $purchase->due_date ?? now()->addDays(14)->format('Y-m-d'), // Fallback tempo 14 hari jika kosong
                    'status'           => $purchase->pay_amount > 0 ? 'dicicil' : 'belum_bayar'
                ]);
            }
            // =====================================================================
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Nota pembelian kulakan berhasil disimpan!']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
