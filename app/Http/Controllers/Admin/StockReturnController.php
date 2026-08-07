<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockReturn;
use App\Models\Transaction;
use Illuminate\Http\Request;

class StockReturnController extends Controller
{
    //
    public function index()
    {
        // dd('return');
       $returns = StockReturn::with(['transaction', 'purchase'])->latest()->paginate(25);

        return view('admin.returnStock.index',compact('returns'));
    }

    public function findReference(Request $request)
    {
        $type = $request->type;
        $code = $request->code;

        if ($type === 'penjualan') {
            $data = Transaction::where('invoice_code', $code)->first();
        } else {
            $data = Purchase::where('purchase_code', $code)->first();
        }

        return response()->json($data);
    }


    public function store(Request $request)
    {
        $request->validate([
        'return_date' => 'required|date',
        // ... validasi lainnya
    ]);

        // Simpan dengan tanggal yang diinput user
        $retur = StockReturn::create([
            'transaction_id' => $request->transaction_id,
            'purchase_id'    => $request->purchase_id,
            'type'           => $request->type,
            'qty'            => $request->qty,
            'reason'         => $request->reason,
            'return_date'    => $request->return_date, 
        ]);

     

        // 2. Update Stok & Mutasi
        $product = Product::find($request->product_id);
        
        if ($request->type === 'penjualan') {
            // Retur Penjualan: Stok bertambah (barang balik ke gudang)
            $product->addStock($request->qty, $product->cost_price, 'retur_penjualan', 'RET-JUAL-'.$retur->id, $request->reason, auth()->user());
        } else {
            // Retur Pembelian: Stok berkurang (barang dikembalikan ke supplier)
            $product->removeStock($request->qty, 'retur_pembelian', 'RET-BELI-'.$retur->id, $request->reason, auth()->user());
        }

        return back()->with('success', 'Data retur berhasil diproses dan stok telah diperbarui.');
    }

    public function destroy(StockReturn $stockReturn)
    {
        // SoftDelete otomatis memicu event booted() jika sudah diset
        $stockReturn->delete();
        return back()->with('success', 'Retur dibatalkan.');
    }
}
