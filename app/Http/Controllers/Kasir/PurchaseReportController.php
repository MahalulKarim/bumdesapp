<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Payable;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Shuchkin\SimpleXLSXGen;

class PurchaseReportController extends Controller
{
    //
public function index(Request $request)
    {
        // 1. Inisialisasi Query
        $query = Purchase::with(['user'])->where('user_id',auth()->id()); 

        // 2. Filter Tanggal
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();
        $query->whereBetween('created_at', [$startDate, $endDate]);

        // 3. Filter Status Bayar
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // 4. Filter Kasir (Petugas Input)
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // 5. Hitung Summary
        $summary = [
            'total_purchase' => (clone $query)->sum('total_amount'),
            'total_paid'     => (clone $query)->sum('pay_amount'),
            'total_debt'     => (clone $query)->sum('debt_amount'),
        ];

        // 6. Ambil data kasir untuk dropdown
        $cashiers = User::get();

        $purchases = $query->latest()->paginate(10)->withQueryString();

        return view('kasir.reports.purchases_index', compact('purchases', 'summary', 'startDate', 'endDate', 'cashiers'));
    }

    // Mengambil Detail Item Barang Restok via AJAX JSON
    public function show($id)
    {
        // Load detail pembelian beserta data produknya
        $purchase = Purchase::with(['details.product'])->findOrFail($id);
        return response()->json($purchase);
    }

    // Ekspor Excel .xlsx menggunakan SimpleXLSXGen murni array
    public function exportExcel(Request $request)
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();

        // Query data sesuai filter yang aktif
        $purchases = Purchase::with(['user'])
                        ->where('user_id',auth()->id())
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->when($request->payment_status, function($q) use ($request){
                            return $q->where('payment_status', $request->payment_status);
                        })
                        ->when($request->user_id, function($q) use ($request){
                            return $q->where('user_id', $request->user_id);
                        })
                        ->latest()->get();

        $rows = [];
        $rows[] = ['<b>LAPORAN REKAPITULASI PEMBELIAN BARANG (RESTOK)</b>', '', '', '', '', '', '', '', ''];
        $rows[] = ['Periode Filter: ' . $startDate->format('d-m-Y') . ' s/d ' . $endDate->format('d-m-Y'), '', '', '', '', '', '', '', ''];
        $rows[] = ['', '', '', '', '', '', '', '', '']; 

        // Header Tabel
        $rows[] = [
            '<style bgcolor="#2E7D32" color="#FFFFFF" align="center"><b>No</b></style>',
            '<style bgcolor="#2E7D32" color="#FFFFFF" align="center"><b>Tanggal</b></style>',
            '<style bgcolor="#2E7D32" color="#FFFFFF" align="center"><b>No. Faktur</b></style>',
            '<style bgcolor="#2E7D32" color="#FFFFFF" align="center"><b>Supplier</b></style>',
            '<style bgcolor="#2E7D32" color="#FFFFFF" align="center"><b>Petugas</b></style>',
            '<style bgcolor="#2E7D32" color="#FFFFFF" align="center"><b>Status</b></style>',
            '<style bgcolor="#2E7D32" color="#FFFFFF" align="right"><b>Total</b></style>',
            '<style bgcolor="#2E7D32" color="#FFFFFF" align="right"><b>Bayar</b></style>',
            '<style bgcolor="#2E7D32" color="#FFFFFF" align="right"><b>Utang</b></style>'
        ];

        $tTotal = 0; $tPaid = 0; $tDebt = 0;

        foreach ($purchases as $index => $p) {
            $bg = ($index % 2 === 0) ? '#FFFFFF' : '#F4F9F4';
            
            $rows[] = [
                '<style align="center" bgcolor="'.$bg.'">'.($index + 1).'</style>',
                '<style align="center" bgcolor="'.$bg.'">'.$p->created_at->format('d-m-Y H:i').'</style>',
                '<style align="center" bgcolor="'.$bg.'">'.($p->purchase_code ?? $p->invoice_number).'</style>',
                '<style bgcolor="'.$bg.'">'.($p->supplier_name ?? 'Umum').'</style>',
                '<style bgcolor="'.$bg.'">'.($p->user->name ?? '-').'</style>',
                '<style align="center" bgcolor="'.$bg.'">'.strtoupper($p->payment_status).'</style>',
                '<style align="right" bgcolor="'.$bg.'">'.(int)$p->total_amount.'</style>',
                '<style align="right" bgcolor="'.$bg.'">'.(int)$p->pay_amount.'</style>',
                '<style align="right" bgcolor="'.$bg.'">'.(int)$p->debt_amount.'</style>'
            ];

            $tTotal += $p->total_amount;
            $tPaid  += $p->pay_amount;
            $tDebt  += $p->debt_amount;
        }

        // Summary Bawah
        if (count($purchases) > 0) {
            $rows[] = [
                '<style bgcolor="#E8F5E9" align="center"><b>TOTAL</b></style>', '', '', '', '', '',
                '<style bgcolor="#E8F5E9" align="right"><b>'.(int)$tTotal.'</b></style>',
                '<style bgcolor="#E8F5E9" align="right"><b>'.(int)$tPaid.'</b></style>',
                '<style bgcolor="#E8F5E9" align="right"><b>'.(int)$tDebt.'</b></style>'
            ];
        }

        $fileName = "Laporan_Pembelian_" . date('Ymd_His') . ".xlsx";
        if (ob_get_contents()) ob_end_clean();

        SimpleXLSXGen::fromArray($rows)->downloadAs($fileName);
        exit;
    }

    public function printInvoice($id)
    {
        // Ambil data pembelian beserta relasinya
        $purchase = Purchase::with(['user', 'details.product'])->findOrFail($id);
        
        // Return view HTML biasa agar nanti di-handle oleh engine print milik browser
        return view('kasir.reports.print_nota_pembelian', compact('purchase'));
    }

    public function exportPDF(Request $request)
    {
        // 1. Ambil Parameter Filter
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->subDays(30)->startOfDay();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();

        // 2. Query Data dengan Filter (Sama dengan Excel)
        $purchases = Purchase::with(['user'])
                        ->where('user_id',auth()->id())
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->when($request->payment_status, function($q) use ($request){
                            return $q->where('payment_status', $request->payment_status);
                        })
                        ->when($request->user_id, function($q) use ($request){
                            return $q->where('user_id', $request->user_id);
                        })
                        ->latest()->get();

        // 3. Return ke View khusus PDF
        // Pastikan file view ini ada di: resources/views/admin/reports/purchases_pdf.blade.php
        return view('kasir.reports.purchases_pdf', compact('purchases', 'startDate', 'endDate'));
    }

    public function destroy($id)
    {

        $purchase = Purchase::with('details.product')->findOrFail($id);

         
        

                foreach ($purchase->details as $detail) {

                        $product = $detail->product;

                        $product->removeStock(
                            auth()->id() ?? 1,
                            $purchase->created_at->format('Y-m-d'),
                            $detail->qty,
                            $product->purchase_price, // ambil dari product
                            'hapus dari pembelian',
                            $purchase->purchase_code
                        );
                    }   




                    $payables = Payable::where('purchase_id',$purchase->id)->first();
                    if($payables)
                        {
                            $payables->delete();
                        }
       

                                   
        $purchase->delete(); 



        return back()->with('success', 'Pembelian dan mutasi stok berhasil dibatalkan.');
    }

}
