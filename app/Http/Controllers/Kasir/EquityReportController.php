<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Capital;
use App\Models\CurrentAsset;
use App\Models\FixedAsset;
use App\Models\OtherExpense;
use App\Models\OtherIncome;
use App\Models\PayablePayment;
use App\Models\Prive;
use App\Models\Purchase;
use App\Models\Receivable;
use App\Models\ReceivablePayment;
use App\Models\ThirdPartyDebt;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Shuchkin\SimpleXLSXGen;

class EquityReportController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Parameter Filter Tanggal
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // 2. Siapkan Query Dasar untuk Seluruh Ekosistem Tabel
        $capitalQuery           = Capital::query()->where('user_id',auth()->id());
         $priveQuery             = Prive::query()->where('user_id',auth()->id());
        $transactionQuery       = Transaction::query()->where('user_id',auth()->id()); 
        $receivablePaymentQuery = ReceivablePayment::query()
        // Load data relasi ke atas
                        ->with(['receivable.transaction'])
                        
                        // Filter mutlak: Hanya ambil pembayaran yang transaksi induknya milik user login
                        ->whereHas('receivable.transaction', function ($query) {
                            $query->where('user_id', auth()->id());
                        });
            $purchaseQuery          = Purchase::query()->where('user_id',auth()->id());    
            $payablePaymentQuery = PayablePayment::query()
                                // Tembus dari payable, masuk ke purchase, lalu filter berdasarkan user_id yang login
                                ->whereHas('payable.purchase', function ($query) {
                                    $query->where('user_id', auth()->id());
                                });
            $currentAssetQuery      = CurrentAsset::query()->where('user_id',auth()->id());
            $fixedAssetQuery        = FixedAsset::query()->where('user_id',auth()->id());
            $incomeQuery            = OtherIncome::query()->where('user_id',auth()->id());
            $expenseQuery           = OtherExpense::query()->where('user_id',auth()->id());
        
        // 🔥 MODIFIKASI: Ambil data utang yang belum lunas sekaligus load relasi installments-nya
        $debtQuery              = ThirdPartyDebt::with('installments')->where('status', 'Belum Lunas')->where('user_id',auth()->id());

        // 3. Filter Tanggal Serentak untuk Semua Tabel
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $capitalQuery->whereBetween('date', [$startDate, $endDate]);
            $currentAssetQuery->whereBetween('date', [$startDate, $endDate]);
            $fixedAssetQuery->whereBetween('purchase_date', [$startDate, $endDate]);
            $incomeQuery->whereBetween('date', [$startDate, $endDate]);
            $expenseQuery->whereBetween('date', [$startDate, $endDate]);
            $debtQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            
            // Filter tanggal transaksi POS & Pembayarannya
            $transactionQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $purchaseQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $receivablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
            $payablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
        }

        // 4. KALKULASI PENDAPATAN & MODAL (Sektor Penambah)
        $totalCapital        = $capitalQuery->sum('amount');
          $totalPrive          = $priveQuery->sum('amount');
        // Hitung total uang masuk dari POS Penjualan
        $totalInitialPay     = $transactionQuery->sum('pay_amount'); 
        $totalReceivedCredit = $receivablePaymentQuery->sum('amount_paid'); 
        $totalSales          = $totalInitialPay + $totalReceivedCredit; 

        $totalCurrentAssets  = $currentAssetQuery->sum('amount');
        $totalFixedAssets    = $fixedAssetQuery->sum('purchase_cost');
        $totalOtherIncomes   = $incomeQuery->sum('amount');

        // 5. KALKULASI PENGELUARAN & BEBAN (Sektor Pengurang)
        $totalInitialCost    = $purchaseQuery->sum('pay_amount'); 
        $totalPaidDebt       = $payablePaymentQuery->sum('amount_paid'); 
        $totalPurchases      = $totalInitialCost + $totalPaidDebt; 

        $totalOtherExpenses  = $expenseQuery->sum('amount');
        
        // 🔥 MODIFIKASI: Kalkulasi Sisa Utang Riil (Pokok Utang - Angsuran Berjalan)
        $debtsData = $debtQuery->get();
        $totalDebts = $debtsData->sum(function($debt) {
            // Jika model kamu punya attribute 'remaining_debt', pakai ini:
            return $debt->remaining_debt;
            
            // ATAU jika di model belum ada attribute remaining_debt, aktifkan rumus manual di bawah ini:
            // $sudahDicicil = $debt->installments->sum('amount_paid');
            // return $debt->amount - $sudahDicicil;
        });

        // 6. Eksekusi Rumus Komprehensif Laporan Modal Akhir Bersih
        $sektorPenambah  = $totalCapital + $totalSales + $totalOtherIncomes + $totalCurrentAssets + $totalFixedAssets;
        $sektorPengurang = $totalPurchases + $totalOtherExpenses + $totalDebts +$totalPrive;
        
        $modalAkhirBumdes = $sektorPenambah - $sektorPengurang;

        // 7. Lempar semua data ke View
        return view('kasir.reports.equity', compact(
            'startDate', 
            'endDate', 
            'totalCapital',
            'totalPrive',
            'totalSales',
            'totalInitialPay',
            'totalReceivedCredit',
            'totalPurchases',
            'totalInitialCost',
            'totalPaidDebt',
            'totalCurrentAssets', 
            'totalFixedAssets', 
            'totalOtherIncomes', 
            'totalOtherExpenses', 
            'totalDebts',
            'modalAkhirBumdes'
        ));
    }

    
    public function exportExcel(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // 1. Ambil query dasar UTAS
        $capitalQuery           = Capital::query()->where('user_id',auth()->id());
         $priveQuery             = Prive::query()->where('user_id',auth()->id());
        $transactionQuery       = Transaction::query()->where('user_id',auth()->id()); 
        $receivablePaymentQuery = ReceivablePayment::query()
        // Load data relasi ke atas
                        ->with(['receivable.transaction'])
                        
                        // Filter mutlak: Hanya ambil pembayaran yang transaksi induknya milik user login
                        ->whereHas('receivable.transaction', function ($query) {
                            $query->where('user_id', auth()->id());
                        });
            $purchaseQuery          = Purchase::query()->where('user_id',auth()->id());    
            $payablePaymentQuery = PayablePayment::query()
                                // Tembus dari payable, masuk ke purchase, lalu filter berdasarkan user_id yang login
                                ->whereHas('payable.purchase', function ($query) {
                                    $query->where('user_id', auth()->id());
                                });
            $currentAssetQuery      = CurrentAsset::query()->where('user_id',auth()->id());
            $fixedAssetQuery        = FixedAsset::query()->where('user_id',auth()->id());
            $incomeQuery            = OtherIncome::query()->where('user_id',auth()->id());
            $expenseQuery           = OtherExpense::query()->where('user_id',auth()->id());
        
        // 🔥 MODIFIKASI: Ambil data utang yang belum lunas sekaligus load relasi installments-nya
        $debtQuery              = ThirdPartyDebt::with('installments')->where('status', 'Belum Lunas')->where('user_id',auth()->id());

        // 2. Filter Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $capitalQuery->whereBetween('date', [$startDate, $endDate]);
            $currentAssetQuery->whereBetween('date', [$startDate, $endDate]);
            $fixedAssetQuery->whereBetween('purchase_date', [$startDate, $endDate]);
            $incomeQuery->whereBetween('date', [$startDate, $endDate]);
            $expenseQuery->whereBetween('date', [$startDate, $endDate]);
            $priveQuery->whereBetween('date', [$startDate, $endDate]);
            $debtQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            
            $transactionQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $purchaseQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $receivablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
            $payablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
        }

        // 3. Kalkulasi Sum Aktual
        $totalCapital        = $capitalQuery->sum('amount');
        $totalPrive          = $priveQuery->sum('amount');
        
        $totalInitialPay     = $transactionQuery->sum('pay_amount'); 
        $totalReceivedCredit = $receivablePaymentQuery->sum('amount_paid'); 
        $totalSales          = $totalInitialPay + $totalReceivedCredit; 

        $totalInitialCost    = $purchaseQuery->sum('pay_amount'); 
        $totalPaidDebt       = $payablePaymentQuery->sum('amount_paid'); 
        $totalPurchases      = $totalInitialCost + $totalPaidDebt; 

        $totalCurrentAssets  = $currentAssetQuery->sum('amount');
        $totalFixedAssets    = $fixedAssetQuery->sum('purchase_cost');
        $totalOtherIncomes   = $incomeQuery->sum('amount');
        $totalOtherExpenses  = $expenseQuery->sum('amount');
        
        // 🔥 MODIFIKASI DI EXCEL: Gunakan sum dari sisa tagihan utang berjalan
        $debtsData = $debtQuery->get();
        $totalDebts = $debtsData->sum(function($debt) {
            return $debt->remaining_debt;
        });
        
        // 4. Hitung Hasil Akhir Konsolidasi
        $sektorPenambah      = $totalCapital + $totalSales + $totalOtherIncomes + $totalCurrentAssets + $totalFixedAssets;
        $sektorPengurang     = $totalPurchases + $totalOtherExpenses + $totalDebts + $totalPrive;
        $modalAkhirBumdes    = $sektorPenambah - $sektorPengurang;

        // 5. Susun Baris Tabel Excel
        $rows = [];
        $rows[] = ['<bold><size=14>LAPORAN KONSOLIDASI & POSISI AKHIR MODAL BUMDES TEGALSARI</size></bold>'];
        $rows[] = [$request->filled('start_date') ? "Periode: " . date('d/m/Y', strtotime($startDate)) . " s/d " . date('d/m/Y', strtotime($endDate)) : 'Periode: Semua Data Keuangan'];
        $rows[] = []; 

        $rows[] = [
            '<style bgcolor="#343a40" color="#ffffff"><bold>Komponen Elemen Ekuitas / Neraca</bold></style>', 
            '<style bgcolor="#343a40" color="#ffffff" align="right"><bold>Nilai Nominal (Rp)</bold></style>'
        ];
        
        $rows[] = ['1. (+) Total Suntikan Investasi Modal (Tabel Capital)', '<style format="#,##0">' . (float)$totalCapital . '</style>'];
        $rows[] = ['2. (+) Total Omset Penjualan Toko Riil (Cash Masuk)', '<style format="#,##0" color="#28a745">' . (float)$totalSales . '</style>'];
        $rows[] = ['   - Penjualan Tunai / DP Kasir', '<style format="#,##0" color="#6c757d">' . (float)$totalInitialPay . '</style>'];
        $rows[] = ['   - Cicilan Tagihan Piutang Masuk (`Receivables`)', '<style format="#,##0" color="#6c757d">' . (float)$totalReceivedCredit . '</style>'];
        $rows[] = ['3. (+) Pemasukan Lain-Lain Non-Toko', '<style format="#,##0">' . (float)$totalOtherIncomes . '</style>'];
        $rows[] = ['4. (+) Nilai Saldo Kas & Rekening Bank (Aset Berjalan)', '<style format="#,##0">' . (float)$totalCurrentAssets . '</style>'];
        $rows[] = ['5. (+) Nilai Kapitalisasi Inventaris (Aset Tetap)', '<style format="#,##0">' . (float)$totalFixedAssets . '</style>'];
        
        $rows[] = ['6. (-) Total Belanja Stok Barang Toko (Uang Keluar)', '<style format="#,##0" color="#dc3545">' . (float)$totalPurchases . '</style>'];
        $rows[] = ['   - Pengadaan Tunai / DP Supplier', '<style format="#,##0" color="#6c757d">' . (float)$totalInitialCost . '</style>'];
        $rows[] = ['   - Pembayaran Cicilan Utang Dagang (`Payables`)', '<style format="#,##0" color="#6c757d">' . (float)$totalPaidDebt . '</style>'];
        $rows[] = ['7. (-) Pengeluaran Operasional / Biaya Lainnya', '<style format="#,##0" color="#dc3545">' . (float)$totalOtherExpenses . '</style>'];
        
        // Keterangan teks diperjelas agar user tidak bingung
        $rows[] = ['8. (-) Sisa Kewajiban Utang Pihak Ketiga (Setelah Potong Angsuran)', '<style format="#,##0" color="#dc3545">' . (float)$totalDebts . '</style>'];
        $rows[] = ['9. (-) Penarikan Modal Oleh Pemilik (Prive)', '<style format="#,##0" color="#dc3545">' . (float)$totalPrive . '</style>'];
        
        $rows[] = [
            '<style bgcolor="#e9ecef"><bold>TOTAL POSISI RINCIAN MODAL AKHIR BERSIH (EKUITAS)</bold></style>',
            '<style bgcolor="#e9ecef" format="#,##0"><bold>' . (float)$modalAkhirBumdes . '</bold></style>'
        ];

        $fileName = 'Laporan_Posisi_Modal_Akhir_Bumdes_' . date('Ymd_His') . '.xlsx';

        SimpleXLSXGen::fromArray($rows)
            ->setDefaultFont('Arial')
            ->setDefaultFontSize(11)
            ->setColWidth(1, 60) 
            ->setColWidth(2, 25) 
            ->downloadAs($fileName);
        exit;
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

         // 1. Ambil query dasar UTAS
        $capitalQuery           = Capital::query()->where('user_id',auth()->id());
         $priveQuery             = Prive::query()->where('user_id',auth()->id());
        $transactionQuery       = Transaction::query()->where('user_id',auth()->id()); 
        $receivablePaymentQuery = ReceivablePayment::query()
        // Load data relasi ke atas
                        ->with(['receivable.transaction'])
                        
                        // Filter mutlak: Hanya ambil pembayaran yang transaksi induknya milik user login
                        ->whereHas('receivable.transaction', function ($query) {
                            $query->where('user_id', auth()->id());
                        });
            $purchaseQuery          = Purchase::query()->where('user_id',auth()->id());    
            $payablePaymentQuery = PayablePayment::query()
                                // Tembus dari payable, masuk ke purchase, lalu filter berdasarkan user_id yang login
                                ->whereHas('payable.purchase', function ($query) {
                                    $query->where('user_id', auth()->id());
                                });
            $currentAssetQuery      = CurrentAsset::query()->where('user_id',auth()->id());
            $fixedAssetQuery        = FixedAsset::query()->where('user_id',auth()->id());
            $incomeQuery            = OtherIncome::query()->where('user_id',auth()->id());
            $expenseQuery           = OtherExpense::query()->where('user_id',auth()->id());
        
        // 🔥 MODIFIKASI: Ambil data utang yang belum lunas sekaligus load relasi installments-nya
        $debtQuery              = ThirdPartyDebt::with('installments')->where('status', 'Belum Lunas')->where('user_id',auth()->id());

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $capitalQuery->whereBetween('date', [$startDate, $endDate]);
            $currentAssetQuery->whereBetween('date', [$startDate, $endDate]);
            $fixedAssetQuery->whereBetween('purchase_date', [$startDate, $endDate]);
            $incomeQuery->whereBetween('date', [$startDate, $endDate]);
            $expenseQuery->whereBetween('date', [$startDate, $endDate]);
            $priveQuery->whereBetween('date', [$startDate, $endDate]);
            $debtQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            
            $transactionQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $purchaseQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $receivablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
            $payablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
        }

        // 2. Jalankan Kalkulasi Sum
        $totalCapital        = $capitalQuery->sum('amount');
        $totalPrive          = $priveQuery->sum('amount');
        
        $totalInitialPay     = $transactionQuery->sum('pay_amount');
        $totalReceivedCredit = $receivablePaymentQuery->sum('amount_paid');
        $totalSales          = $totalInitialPay + $totalReceivedCredit; 

        $totalInitialCost    = $purchaseQuery->sum('pay_amount');
        $totalPaidDebt       = $payablePaymentQuery->sum('amount_paid');
        $totalPurchases      = $totalInitialCost + $totalPaidDebt; 

        $totalCurrentAssets  = $currentAssetQuery->sum('amount');
        $totalFixedAssets    = $fixedAssetQuery->sum('purchase_cost');
        $totalOtherIncomes   = $incomeQuery->sum('amount');
        $totalOtherExpenses  = $expenseQuery->sum('amount');
        
        // 🔥 MODIFIKASI DI PDF
        $debtsData = $debtQuery->get();
        $totalDebts = $debtsData->sum(function($debt) {
            return $debt->remaining_debt;
        });
        
        $sektorPenambah      = $totalCapital + $totalSales + $totalOtherIncomes + $totalCurrentAssets + $totalFixedAssets;
        $sektorPengurang     = $totalPurchases + $totalOtherExpenses + $totalDebts + $totalPrive;
        $modalAkhirBumdes    = $sektorPenambah - $sektorPengurang;

        return view('kasir.reports.equity_pdf', compact(
            'startDate', 
            'endDate', 
            'totalCapital', 
            'totalPrive', 
            'totalSales', 
            'totalInitialPay', 
            'totalReceivedCredit', 
            'totalPurchases', 
            'totalInitialCost', 
            'totalPaidDebt', 
            'totalCurrentAssets', 
            'totalFixedAssets', 
            'totalOtherIncomes', 
            'totalOtherExpenses', 
            'totalDebts', 
            'modalAkhirBumdes'
        ));
    }
}