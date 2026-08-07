<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use App\Models\Receivable;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data member dari database, diurutkan berdasarkan nama teranyar/abjad
        $members = Member::orderBy('name', 'asc')->get();
        $categories = Category::orderBy('name', 'asc')->get();
        $posView = DB::table('settings')->where('key', 'pos_view')->value('value') ?? '1';
       
        if($posView==1){

            return view('admin.pos.index', compact('members','categories'));
        }else{

            return view('admin.pos.indexnew', compact('members','categories'));
        }
        
    }
    public function penjualan()
    {
        // 1. Ambil semua data member dari database, diurutkan berdasarkan nama teranyar/abjad
        $members = Member::orderBy('name', 'asc')->get();
        $categories = Category::orderBy('name', 'asc')->get();
        $posView = DB::table('settings')->where('key', 'pos_view')->value('value') ?? '1';
       
        

            return view('admin.pos.penjualan', compact('members','categories'));
       
        
    }



public function getProducts(Request $request)
{
    $stockPolicy = DB::table('settings')->where('key', 'stock_policy')->value('value') ?? '1';
    $perPage = 30; 
    $page = $request->input('page', 1); 
    $offset = ($page - 1) * $perPage;

    $query = Product::with('category')
    ->where('product_type', 'produk_jual')
        // KUNCI: Tarik semua kolom variasi harga dari tabel products
        ->select('id', 'name', 'sku', 'image', 'stock', 'min_stock', 'price_common', 'price_member', 'price_wholesale', 'category_id')
        ->when($request->category_id, function($q, $catId) {
            $q->where('category_id', $catId);
        })
        ->when($request->search, function($q, $search) {
            $q->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
            });
        });

    $totalData = $query->count();
    $products = $query->offset($offset)->limit($perPage)->get();

    return response()->json([
        'stock_policy' => (int) $stockPolicy,
        'products'     => $products,
        'has_more'     => ($offset + $products->count()) < $totalData
    ]);
}
    /**
     * Mencari produk berdasarkan SKU saat di-scan
     */
    public function findProduct($sku)
    {
        // Gunakan select() untuk membatasi kolom yang ditarik dari database
        $product = Product::select('id', 'name', 'sku', 'price_common', 'price_member', 'price_wholesale', 'stock')
                        ->where('product_type', 'produk_jual')
                        ->where('sku', $sku)
                        ->first();

        if ($product) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'prices' => [
                        'common' => (float)$product->price_common,
                        'member' => (float)$product->price_member,
                        'wholesale' => (float)$product->price_wholesale,
                    ],
                    'stock' => $product->stock
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        // Batasi kolom dan gunakan limit pencarian yang efisien
        $products = Product::select('id', 'name', 'sku', 'price_common', 'stock')
                            ->where('product_type', 'produk_jual')
                            ->where('sku', '=', $query) // Prioritaskan kecocokan SKU eksak
                            ->orWhere('name', 'LIKE', "{$query}%") // Memulai dengan kata kunci cenderung lebih cepat menggunakan indeks dibanding %LIKE%
                            ->limit(5) // Kurangi batas dari 10 ke 5 agar render lebih instan
                            ->get();

        return response()->json($products);
    }

    /**
     * Menyimpan seluruh transaksi ke Database
     */
public function store(Request $request)
{

    $poin=Setting::where('key', 'point_member')->value('value') ?? '0';

    $cart          = $request->cart; 
    $discount      = (int) ($request->discount_amount ?? 0);
    $payAmount     = (int) ($request->pay_amount ?? 0);
    $paymentMethod = $request->payment_method ?? 'cash';
    $paymentStatus = $request->payment_status ?? 'lunas';
    $memberId      = $request->member_id; 

    // Jika frontend mengirim 'tunai', konversi menjadi 'lunas' agar sesuai ENUM database
    if ($paymentStatus === 'tunai') {
        $paymentStatus = 'lunas';
    }

    if (empty($cart)) {
        return response()->json(['success' => false, 'message' => 'Keranjang kosong.'], 422);
    }

    $stockPolicy = Setting::where('key', 'stock_policy')->value('value') ?? '1';

    DB::beginTransaction();
    try {
        // 1. Hitung ulang Subtotal di backend demi keamanan data
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ((int)$item['price'] * (int)$item['qty']);
        }

        // 2. Kalkulasi Nilai Grand Total, Kembalian, dan Utang
        $grandTotal = max(0, $subtotal - $discount);
        
        $changeAmount = 0;
        $debtAmount   = 0;

        if ($paymentStatus === 'kredit') {
            // Logika Sesuai Request: Sisa utang = Grand Total - Bayar Awal
            $debtAmount = max(0, $grandTotal - $payAmount);
            $changeAmount = 0; // Transaksi kredit tidak ada kembalian
        } else {
            $changeAmount = max(0, $payAmount - $grandTotal);
            $debtAmount = 0; // Transaksi cash/lunas, hutangnya PASTI 0
            
            // Jika memilih lunas tapi uangnya kurang, lempar error validasi
            if ($payAmount < $grandTotal) {
                return response()->json(['success' => false, 'message' => 'Pembayaran lunas gagal, uang pembayaran kurang.'], 422);
            }
        }

        // 3. Poin member dihitung dari Grand Total (setelah dipotong diskon)
        $pointsEarned = !empty($memberId) ? floor($grandTotal / $poin) : 0;
        $invoiceCode  = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4));

        // 4. Simpan Transaksi Induk
        $transaction = Transaction::create([
            'invoice_code'    => $invoiceCode,
            'payment_method'  => $paymentMethod,
            'payment_status'  => $paymentStatus,
            'total_price'     => $subtotal, // Nilai kotor sebelum diskon
            'discount_amount' => $discount,
            'grand_total'     => $grandTotal, // Nilai bersih setelah diskon
            'pay_amount'      => $payAmount,
            'change_amount'   => $changeAmount,
            'debt_amount'     => $debtAmount, // KUNCI: Tercatat piutang di database jika status kredit
            'user_id'         => auth()->id() ?? 1,
            'member_id'       => $memberId ?: null, 
            'points_earned'   => $pointsEarned,
        ]);

        // 5. Perulangan detail barang & potong stok (mengikuti rule stockPolicy sebelumnya)
        foreach ($cart as $item) {
            $productId = isset($item['id']) ? $item['id'] : ($item['product_id'] ?? null);
            $priceType = isset($item['price_type']) ? $item['price_type'] : 'common'; 
            $buyQty    = (int) $item['qty']; 

            if ($productId) {
                $product = Product::find($productId);
                
                if ($stockPolicy == '1' && $product->stock < $buyQty) {
                    DB::rollback();
                    return response()->json(['success' => false, 'message' => "Stok '{$product->name}' tidak mencukupi."], 422);
                }

                $transaction->details()->create([
                    'product_id'           => $productId, 
                    'qty'                  => $buyQty,
                    'price_at_transaction' => $item['price'], 
                    'price_type'           => $priceType,     
                    'subtotal'             => $item['price'] * $buyQty,
                ]);

                // --- BAGIAN UTAMA YANG DIPERBARUI ---
                if ($stockPolicy == '1' || $stockPolicy == '2') {
                    // Menggunakan fungsi kustom model untuk memotong stok fisik 
                    // sekaligus mencatat histori ke kartu stok (stock_mutations) secara otomatis
                    $product->removeStock(auth()->id() ?? 1, $date = Carbon::now()->format('Y-m-d'),$buyQty, $invoiceCode); 
                }
            }
        }

        // 6. Akumulasi Poin Member jika berhak
        if (!empty($memberId) && $pointsEarned > 0) {
            Member::where('id', (int)$memberId)->increment('points', $pointsEarned);
        }
        // =====================================================================
        // TRIGER OTOMATIS: JIKA TRANSAKSI KREDIT, PILAHLAH KE TABEL PIUTANG
        // =====================================================================
        if ($paymentStatus === 'kredit' && $debtAmount > 0) {
            \App\Models\Receivable::create([
                'transaction_id'    => $transaction->id, // <--- KUNCI BARU: Ambil ID dari transaksi yang baru disimpan
                'reference_invoice' => $invoiceCode,
                'total_amount'      => $grandTotal,
                'paid_amount'       => $payAmount, // Uang muka / DP awal
                'remaining_amount'  => $debtAmount, // Sisa utang awal
                'due_date'          => now()->addDays(30)->format('Y-m-d'), // Default tempo 30 hari
                'status'            => $payAmount > 0 ? 'dicicil' : 'belum_bayar',
                'notes'             => 'Piutang otomatis dari transaksi kasir POS'
            ]);
        }
        // =====================================================================
        DB::commit();
        
        return response()->json([
            'success' => true, 
            'message' => 'Transaksi sukses disimpan!', 
            'invoice' => $invoiceCode,
            'data'    => [
                'id' => $transaction->id // <-- ID ini tetap terbaca aman oleh JavaScript frontend Anda
            ]
        ], 200);

    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['success' => false, 'message' => 'Gagal: ' . $e->getMessage()], 500);
    }
}

public function penjualanStore(Request $request)
{

    $poin=Setting::where('key', 'point_member')->value('value') ?? '0';

    $cart          = $request->cart; 
    $discount      = (int) ($request->discount_amount ?? 0);
    $payAmount     = (int) ($request->pay_amount ?? 0);
    $paymentMethod = $request->payment_method ?? 'cash';
    $paymentStatus = $request->payment_status ?? 'lunas';
    $memberId      = $request->member_id; 

    // Jika frontend mengirim 'tunai', konversi menjadi 'lunas' agar sesuai ENUM database
    if ($paymentStatus === 'tunai') {
        $paymentStatus = 'lunas';
    }

    if (empty($cart)) {
        return response()->json(['success' => false, 'message' => 'Keranjang kosong.'], 422);
    }

    $stockPolicy = Setting::where('key', 'stock_policy')->value('value') ?? '1';

    DB::beginTransaction();
    try {
        // 1. Hitung ulang Subtotal di backend demi keamanan data
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ((int)$item['price'] * (int)$item['qty']);
        }

        // 2. Kalkulasi Nilai Grand Total, Kembalian, dan Utang
        $grandTotal = max(0, $subtotal - $discount);
        
        $changeAmount = 0;
        $debtAmount   = 0;

        if ($paymentStatus === 'kredit') {
            // Logika Sesuai Request: Sisa utang = Grand Total - Bayar Awal
            $debtAmount = max(0, $grandTotal - $payAmount);
            $changeAmount = 0; // Transaksi kredit tidak ada kembalian
        } else {
            $changeAmount = max(0, $payAmount - $grandTotal);
            $debtAmount = 0; // Transaksi cash/lunas, hutangnya PASTI 0
            
            // Jika memilih lunas tapi uangnya kurang, lempar error validasi
            if ($payAmount < $grandTotal) {
                return response()->json(['success' => false, 'message' => 'Pembayaran lunas gagal, uang pembayaran kurang.'], 422);
            }
        }

        // // 3. Poin member dihitung dari Grand Total (setelah dipotong diskon)
        $pointsEarned = !empty($memberId) ? floor($grandTotal / $poin) : 0;
        $tanggalDenganJam = $request->tanggal 
        ? Carbon::parse($request->tanggal)->setTimeFrom(now()) 
        : now(); // Fallback ke waktu sekarang jika input kosong
        $invoiceCode = 'TRX-' . $tanggalDenganJam->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4));

      

        // 4. Simpan Transaksi Induk
        $transaction = Transaction::create([
            'invoice_code'    => $invoiceCode,
            'payment_method'  => $paymentMethod,
            'payment_status'  => $paymentStatus,
            'total_price'     => $subtotal, // Nilai kotor sebelum diskon
            'discount_amount' => $discount,
            'grand_total'     => $grandTotal, // Nilai bersih setelah diskon
            'pay_amount'      => $payAmount,
            'change_amount'   => $changeAmount,
            'debt_amount'     => $debtAmount, // KUNCI: Tercatat piutang di database jika status kredit
            'user_id'         => auth()->id() ?? 1,
            'member_id'       => $memberId ?: null, 
            'points_earned'   => $pointsEarned,
           'created_at'      => $tanggalDenganJam,
            'updated_at'      => $tanggalDenganJam,
        ]);

        // 5. Perulangan detail barang & potong stok (mengikuti rule stockPolicy sebelumnya)
        foreach ($cart as $item) {
            $productId = isset($item['id']) ? $item['id'] : ($item['product_id'] ?? null);
            $priceType = isset($item['price_type']) ? $item['price_type'] : 'common'; 
            $buyQty    = (int) $item['qty']; 

            if ($productId) {
                $product = Product::find($productId);
                
                if ($stockPolicy == '1' && $product->stock < $buyQty) {
                    DB::rollback();
                    return response()->json(['success' => false, 'message' => "Stok '{$product->name}' tidak mencukupi."], 422);
                }

                $transaction->details()->create([
                    'product_id'           => $productId, 
                    'qty'                  => $buyQty,
                    'price_at_transaction' => $item['price'], 
                    'price_type'           => $priceType,     
                    'subtotal'             => $item['price'] * $buyQty,
                    'created_at'      => $tanggalDenganJam,
                    'updated_at'      => $tanggalDenganJam,
                ]);

                // // --- BAGIAN UTAMA YANG DIPERBARUI ---
                // if ($stockPolicy == '1' || $stockPolicy == '2') {
                //     // Menggunakan fungsi kustom model untuk memotong stok fisik 
                //     // sekaligus mencatat histori ke kartu stok (stock_mutations) secara otomatis
                //     $product->removeStock(auth()->id() ?? 1, $date = Carbon::now()->format('Y-m-d'),$buyQty, $invoiceCode); 
                // }
            }
        }

        // 6. Akumulasi Poin Member jika berhak
        if (!empty($memberId) && $pointsEarned > 0) {
            Member::where('id', (int)$memberId)->increment('points', $pointsEarned);
        }
        // =====================================================================
        // TRIGER OTOMATIS: JIKA TRANSAKSI KREDIT, PILAHLAH KE TABEL PIUTANG
        // =====================================================================
        if ($paymentStatus === 'kredit' && $debtAmount > 0) {
            \App\Models\Receivable::create([
                'transaction_id'    => $transaction->id, // <--- KUNCI BARU: Ambil ID dari transaksi yang baru disimpan
                'reference_invoice' => $invoiceCode,
                'total_amount'      => $grandTotal,
                'paid_amount'       => $payAmount, // Uang muka / DP awal
                'remaining_amount'  => $debtAmount, // Sisa utang awal
                'due_date'          => now()->addDays(30)->format('Y-m-d'), // Default tempo 30 hari
                'status'            => $payAmount > 0 ? 'dicicil' : 'belum_bayar',
                'notes'             => 'Piutang otomatis dari transaksi penjualan',
                'created_at'      => $tanggalDenganJam,
                'updated_at'      => $tanggalDenganJam,
            ]);
        }
        // =====================================================================
        DB::commit();
        
        return response()->json([
            'success' => true, 
            'message' => 'Transaksi sukses disimpan!', 
            'date' => $tanggalDenganJam, 
            'invoice' => $invoiceCode,
            'data'    => [
                'id' => $transaction->id // <-- ID ini tetap terbaca aman oleh JavaScript frontend Anda
            ]
        ], 200);

    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['success' => false, 'message' => 'Gagal: ' . $e->getMessage()], 500);
    }
}

    public function print($id)
    {
        // Mengambil transaksi berdasarkan ID beserta detail barang dan data produknya
        $transaction = Transaction::with(['details.product', 'member'])->findOrFail($id);

        // Mengembalikan view khusus cetak nota
        return view('admin.pos.print', compact('transaction'));
    }
}
