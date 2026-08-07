<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Receivable;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Shuchkin\SimpleXLSXGen;

class SaleReportController extends Controller
{
    //
public function index(Request $request)
{
    $query = Transaction::with(['member', 'user'])->where('user_id',auth()->id()); 

    // Filter Rentang Tanggal
    $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
    $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();
    $query->whereBetween('created_at', [$startDate, $endDate]);

    // Filter Status Pembayaran
    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    // --- FILTER BARU: Berdasarkan Kasir ---
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    // Ambil semua kasir untuk pilihan di dropdown
    $cashiers = User::get();

    $summary = [
        'grand_total' => (clone $query)->sum('grand_total'),
        'total_paid'  => (clone $query)->sum('pay_amount'),
        'total_debt'  => (clone $query)->sum('debt_amount'),
    ];

    $sales = $query->latest()->paginate(10)->withQueryString();

    return view('kasir.reports.sales_index', compact('sales', 'summary', 'startDate', 'endDate', 'cashiers'));
}

    // 2. Mengambil Detail Item Barang via AJAX JSON
    public function show($id)
    {
        // Menarik detail transaksi (sesuaikan nama relasi detailmu, misal: details atau transactionDetails)
        $transaction = Transaction::with(['details.product', 'member'])->findOrFail($id);
        return response()->json($transaction);
    }

    // 3. Cetak Struk / Faktur Nota Per Transaksi Penjualan
    public function printInvoice($id)
    {
        $transaction = Transaction::with(['details.product', 'member', 'user'])->findOrFail($id);
        return view('kasir.reports.print_nota', compact('transaction'));
    }

    public function exportPDF(Request $request)
{
    $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
    $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();

    $sales = Transaction::with(['member', 'user']) // Pastikan relasi user di-load
                    ->where('user_id',auth()->id())
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->when($request->payment_status, function($q) use ($request){
                        return $q->where('payment_status', $request->payment_status);
                    })
                    ->when($request->user_id, function($q) use ($request){ // Filter Kasir
                        return $q->where('user_id', $request->user_id);
                    })
                    ->latest()->get();

    return view('kasir.reports.sales_pdf', compact('sales', 'startDate', 'endDate'));
}
// 5. Cetak Excel Sesuai Filter
public function exportExcel(Request $request)
{
    // 1. Ambil Parameter Filter
    $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
    $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();

    // 2. Query Data dengan Filter (Sesuai dengan Filter Index)
    $sales = Transaction::with(['member', 'user'])
                    ->where('user_id',auth()->id())
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->when($request->payment_status, function($q) use ($request){
                        return $q->where('payment_status', $request->payment_status);
                    })
                    ->when($request->user_id, function($q) use ($request){
                        return $q->where('user_id', $request->user_id);
                    })
                    ->latest()->get();

    // 3. Persiapan Header Excel
    $rows = [];
    $rows[] = ['<b>LAPORAN REKAPITULASI PENJUALAN BARANG</b>', '', '', '', '', '', '', '', ''];
    $rows[] = ['Periode Filter: ' . $startDate->format('d-m-Y') . ' s/d ' . $endDate->format('d-m-Y'), '', '', '', '', '', '', '', ''];
    $rows[] = ['Status: ' . ($request->payment_status ? strtoupper($request->payment_status) : 'Semua Status'), '', '', '', '', '', '', '', ''];
    $rows[] = ['', '', '', '', '', '', '', '', '']; 

    // Header Tabel
    $rows[] = [
        '<style bgcolor="#1F4E78" color="#FFFFFF" align="center"><b>No</b></style>',
        '<style bgcolor="#1F4E78" color="#FFFFFF" align="center"><b>Tanggal</b></style>',
        '<style bgcolor="#1F4E78" color="#FFFFFF" align="center"><b>No. Faktur</b></style>',
        '<style bgcolor="#1F4E78" color="#FFFFFF" align="center"><b>Nama Pelanggan</b></style>',
        '<style bgcolor="#1F4E78" color="#FFFFFF" align="center"><b>Kasir</b></style>',
        '<style bgcolor="#1F4E78" color="#FFFFFF" align="center"><b>Status</b></style>',
        '<style bgcolor="#1F4E78" color="#FFFFFF" align="right"><b>Total Belanja</b></style>',
        '<style bgcolor="#1F4E78" color="#FFFFFF" align="right"><b>Jumlah Bayar</b></style>',
        '<style bgcolor="#1F4E78" color="#FFFFFF" align="right"><b>Sisa Piutang</b></style>'
    ];

    // 4. Looping Data
    $totalAmount = 0; $totalPaid = 0; $totalDebt = 0;

    foreach ($sales as $index => $sale) {
        $invoiceCode = $sale->reference_invoice ?? $sale->invoice_code ?? '-';
        $customerName = $sale->member->name ?? 'Pelanggan Umum';
        $cashierName = $sale->user->name ?? '-';
        $status = strtoupper($sale->payment_status);
        
        $bg = ($index % 2 === 0) ? '#FFFFFF' : '#F9FBFD';

        $rows[] = [
            '<style align="center" bgcolor="'.$bg.'">'.($index + 1).'</style>',
            '<style align="center" bgcolor="'.$bg.'">'.$sale->created_at->format('d-m-Y H:i').'</style>',
            '<style align="center" bgcolor="'.$bg.'">'.$invoiceCode.'</style>',
            '<style bgcolor="'.$bg.'">'.$customerName.'</style>',
            '<style bgcolor="'.$bg.'">'.$cashierName.'</style>',
            '<style align="center" bgcolor="'.$bg.'">'.$status.'</style>',
            '<style align="right" bgcolor="'.$bg.'">'.(int)$sale->total_price.'</style>',
            '<style align="right" bgcolor="'.$bg.'">'.(int)$sale->pay_amount.'</style>',
            '<style align="right" bgcolor="'.$bg.'">'.(int)$sale->debt_amount.'</style>'
        ];

        $totalAmount += $sale->total_price;
        $totalPaid += $sale->pay_amount;
        $totalDebt += $sale->debt_amount;
    }

    // 5. Total Summary
    if (count($sales) > 0) {
        $rows[] = [
            '<style bgcolor="#D9E1F2" align="center"><b>TOTAL</b></style>', '', '', '', '', '',
            '<style bgcolor="#D9E1F2" align="right"><b>'.(int)$totalAmount.'</b></style>',
            '<style bgcolor="#D9E1F2" align="right"><b>'.(int)$totalPaid.'</b></style>',
            '<style bgcolor="#D9E1F2" align="right"><b>'.(int)$totalDebt.'</b></style>'
        ];
    }

    // 6. Generate Excel
    $fileName = "Laporan_Penjualan_" . date('YmdHis') . ".xlsx";
    if (ob_get_contents()) ob_end_clean();

    SimpleXLSXGen::fromArray($rows)
        ->setDefaultFont('Arial')
        ->setDefaultFontSize(10)
        ->downloadAs($fileName);
    exit;
}
    public function destroy($id)
    {



       $transaction = Transaction::with('details.product')->findOrFail($id);

         

                foreach ($transaction->details as $detail) {

                        $product = $detail->product;

                        $product->addStock(
                            auth()->id() ?? 1,
                            $transaction->created_at->format('Y-m-d'),
                            $detail->qty,
                            $product->purchase_price, // ambil dari product
                            'hapus dari penjualan',
                            $transaction->invoice_code
                        );
                    }   
                    $receivable = Receivable::where('transaction_id',$transaction->id)->first();
                    if($receivable)
                        {
                            $receivable->delete();
                        }
       

        $transaction->delete(); 

        return back()->with('success', 'Penjualan dan mutasi stok berhasil dibatalkan.');
    }
}
