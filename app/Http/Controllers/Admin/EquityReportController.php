<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BiologicalAsset;
use App\Models\Capital;
use App\Models\CurrentAsset;
use App\Models\FixedAsset;
use App\Models\OtherExpense;
use App\Models\OtherIncome;
use App\Models\PayablePayment;
use App\Models\Prive;
use App\Models\Purchase;
use App\Models\ReceivablePayment;
use App\Models\ThirdPartyDebt;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Shuchkin\SimpleXLSXGen;

class EquityReportController extends Controller
{
    private function calculateFixedAssetBookValue($endDate, $startDate = null)
    {
        $fixedAssetsRaw = FixedAsset::where('purchase_date', '<=', $endDate)->get();
        $totalBookValue = 0;

        foreach ($fixedAssetsRaw as $asset) {
            $estimatedLife = $asset->estimated_life;
            
            // Skenario jika estimated_life bernilai 0 atau null (tidak disusutkan)
            if (is_null($estimatedLife) || $estimatedLife <= 0) {
                $totalBookValue += $asset->purchase_cost;
                continue;
            }

            $datePerolehan = Carbon::parse($asset->purchase_date);
            $dateFilterSelesai = Carbon::parse($endDate);

            $totalBulanBerjalan = $datePerolehan->diffInMonths($dateFilterSelesai) + 1;
            $depreciationPerMonth = $asset->purchase_cost / $estimatedLife;

            if ($totalBulanBerjalan > $estimatedLife) {
                $nilaiBuku = 0;
            } else {
                $nilaiBuku = $asset->purchase_cost - ($depreciationPerMonth * $totalBulanBerjalan);
            }

            $totalBookValue += ($nilaiBuku < 0 ? 0 : $nilaiBuku);
        }

        return round($totalBookValue);
    }

    public function index(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate   = $request->get('end_date', date('Y-m-d'));

        $capitalQuery           = Capital::query();
        $priveQuery             = Prive::query();
        $transactionQuery       = Transaction::query(); 
        $receivablePaymentQuery = ReceivablePayment::query();
        $purchaseQuery          = Purchase::query();    
        $payablePaymentQuery    = PayablePayment::query();
        $currentAssetQuery      = CurrentAsset::query();
        $incomeQuery            = OtherIncome::query();
        $expenseQuery           = OtherExpense::query();
        $biologisAssetQuery     = BiologicalAsset::query();
        $debtQuery              = ThirdPartyDebt::with('installments')->where('status', 'Belum Lunas');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $capitalQuery->whereBetween('date', [$startDate, $endDate]);
            $priveQuery->whereBetween('date', [$startDate, $endDate]);
            $currentAssetQuery->whereBetween('date', [$startDate, $endDate]);
            $incomeQuery->whereBetween('date', [$startDate, $endDate]);
            $expenseQuery->whereBetween('date', [$startDate, $endDate]);
            $debtQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $transactionQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $purchaseQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $receivablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
            $payablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
            $biologisAssetQuery->whereBetween('purchase_date', [$startDate, $endDate]);
        }

        $totalCapital        = $capitalQuery->sum('amount');
        $totalPrive          = $priveQuery->sum('amount');
        $totalInitialPay     = $transactionQuery->sum('pay_amount'); 
        $totalReceivedCredit = $receivablePaymentQuery->sum('amount_paid'); 
        $totalSales          = $totalInitialPay + $totalReceivedCredit; 

        $totalCurrentAssets  = $currentAssetQuery->sum('amount');
        $totalOtherIncomes   = $incomeQuery->sum('amount');

        // 🔥 LOGIKA KALKULASI DINAMIS BERDASARKAN SISA STOK AKTUAL (MENGHINDARI BERKAS MATI)
        $totalBiologisAsset = $biologisAssetQuery->where('status', 'aktif')->get()->sum(function($asset) {
            return $asset->initial_quantity > 0 
                ? ($asset->current_quantity * ($asset->purchase_cost / $asset->initial_quantity)) 
                : 0;
        });

        // PANGGIL FUNGSI HITUNG NILAI BUKU ASET TETAP YANG SUDAH DI-POTONG PENYUSUTAN
        $totalFixedAssets    = $this->calculateFixedAssetBookValue($endDate);

        $totalInitialCost    = $purchaseQuery->sum('pay_amount'); 
        $totalPaidDebt       = $payablePaymentQuery->sum('amount_paid'); 
        $totalPurchases      = $totalInitialCost + $totalPaidDebt; 
        $totalOtherExpenses  = $expenseQuery->sum('amount');
        
        $debtsData = $debtQuery->get();
        $totalDebts = $debtsData->sum(function($debt) {
            return $debt->remaining_debt;
        });

        // 🔥 FORMULA KONSOLIDASI EKUITAS NYATA (Aset Biologis & Aset Tetap Masuk Sektor Penambah)
        $sektorPenambah  = $totalCapital + $totalSales + $totalOtherIncomes + $totalCurrentAssets + $totalFixedAssets + $totalBiologisAsset;
        $sektorPengurang = $totalPurchases + $totalOtherExpenses + $totalDebts + $totalPrive;
        $modalAkhirBumdes = $sektorPenambah - $sektorPengurang;

        return view('admin.reports.equity', compact(
            'startDate', 'endDate', 'totalCapital', 'totalPrive', 'totalSales',
            'totalInitialPay', 'totalReceivedCredit', 'totalPurchases', 'totalInitialCost',
            'totalPaidDebt', 'totalCurrentAssets', 'totalFixedAssets', 'totalOtherIncomes', 
            'totalOtherExpenses', 'totalDebts', 'modalAkhirBumdes', 'totalBiologisAsset'
        ));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate   = $request->get('end_date', date('Y-m-d'));

        $capitalQuery           = Capital::query();
        $transactionQuery       = Transaction::query(); 
        $receivablePaymentQuery = ReceivablePayment::query();
        $purchaseQuery          = Purchase::query();    
        $payablePaymentQuery    = PayablePayment::query();
        $currentAssetQuery      = CurrentAsset::query();
        $incomeQuery            = OtherIncome::query();
        $expenseQuery           = OtherExpense::query();
        $priveQuery             = Prive::query();
        $biologisAssetQuery     = BiologicalAsset::query();
        $debtQuery              = ThirdPartyDebt::with('installments')->where('status', 'Belum Lunas');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $capitalQuery->whereBetween('date', [$startDate, $endDate]);
            $currentAssetQuery->whereBetween('date', [$startDate, $endDate]);
            $incomeQuery->whereBetween('date', [$startDate, $endDate]);
            $expenseQuery->whereBetween('date', [$startDate, $endDate]);
            $priveQuery->whereBetween('date', [$startDate, $endDate]);
            $biologisAssetQuery->whereBetween('purchase_date', [$startDate, $endDate]);
            $debtQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $transactionQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $purchaseQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $receivablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
            $payablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
        }

        $totalCapital        = $capitalQuery->sum('amount');
        $totalPrive          = $priveQuery->sum('amount');
        $totalInitialPay     = $transactionQuery->sum('pay_amount'); 
        $totalReceivedCredit = $receivablePaymentQuery->sum('amount_paid'); 
        $totalSales          = $totalInitialPay + $totalReceivedCredit; 

        $totalInitialCost    = $purchaseQuery->sum('pay_amount'); 
        $totalPaidDebt       = $payablePaymentQuery->sum('amount_paid'); 
        $totalPurchases      = $totalInitialCost + $totalPaidDebt; 

        $totalCurrentAssets  = $currentAssetQuery->sum('amount');
        $totalOtherIncomes   = $incomeQuery->sum('amount');
        $totalOtherExpenses  = $expenseQuery->sum('amount');

        // 🔥 SINKRONISASI KALKULASI DINAMIS ASET BIOLOGIS DI EXCEL
        $totalBiologisAsset = $biologisAssetQuery->where('status', 'aktif')->get()->sum(function($asset) {
            return $asset->initial_quantity > 0 
                ? ($asset->current_quantity * ($asset->purchase_cost / $asset->initial_quantity)) 
                : 0;
        });

        $totalFixedAssets    = $this->calculateFixedAssetBookValue($endDate);
        
        $debtsData = $debtQuery->get();
        $totalDebts = $debtsData->sum(function($debt) {
            return $debt->remaining_debt;
        });
        
        // 🔥 FORMULA EXCEL DISINKRONKAN
        $sektorPenambah      = $totalCapital + $totalSales + $totalOtherIncomes + $totalCurrentAssets + $totalFixedAssets + $totalBiologisAsset;
        $sektorPengurang     = $totalPurchases + $totalOtherExpenses + $totalDebts + $totalPrive;

        $modalAkhirBumdes    = $sektorPenambah - $sektorPengurang;

        $rows = [
            ['<bold><size=14>LAPORAN KONSOLIDASI & POSISI AKHIR MODAL BUMDES TEGALSARI</size></bold>'],
            ["Periode: " . date('d/m/Y', strtotime($startDate)) . " s/d " . date('d/m/Y', strtotime($endDate))],
            [], 
            [
                '<style bgcolor="#343a40" color="#ffffff"><bold>Komponen Elemen Ekuitas / Neraca</bold></style>', 
                '<style bgcolor="#343a40" color="#ffffff" align="right"><bold>Nilai Nominal (Rp)</bold></style>'
            ],
            ['1. (+) Total Suntikan Investasi Modal (Tabel Capital)', '<style format="#,##0">' . (float)$totalCapital . '</style>'],
            ['2. (+) Total Omset Penjualan Toko Riil (Cash Masuk)', '<style format="#,##0" color="#28a745">' . (float)$totalSales . '</style>'],
            ['   - Penjualan Tunai / DP Kasir', '<style format="#,##0" color="#6c757d">' . (float)$totalInitialPay . '</style>'],
            ['   - Cicilan Tagihan Piutang Masuk (Receivables)', '<style format="#,##0" color="#6c757d">' . (float)$totalReceivedCredit . '</style>'],
            ['3. (+) Pemasukan Lain-Lain Non-Toko', '<style format="#,##0">' . (float)$totalOtherIncomes . '</style>'],
            ['4. (+) Nilai Saldo Kas & Rekening Bank (Aset Berjalan)', '<style format="#,##0">' . (float)$totalCurrentAssets . '</style>'],
            ['5. (+) Nilai Aktual Nilai Sisa Berjalan Aset Biologis (Net Setelah Kematian)', '<style format="#,##0" color="#28a745">' . (float)$totalBiologisAsset . '</style>'],
            ['6. (+) Nilai Buku Bersih Inventaris (Aset Tetap Setelah Susut)', '<style format="#,##0">' . (float)$totalFixedAssets . '</style>'],
            ['7. (-) Total Belanja Stok Barang Toko (Uang Keluar)', '<style format="#,##0" color="#dc3545">' . (float)$totalPurchases . '</style>'],
            ['   - Pengadaan Tunai / DP Supplier', '<style format="#,##0" color="#6c757d">' . (float)$totalInitialCost . '</style>'],
            ['   - Pembayaran Cicilan Utang Dagang (Payables)', '<style format="#,##0" color="#6c757d">' . (float)$totalPaidDebt . '</style>'],
            ['8. (-) Pengeluaran Operasional / Biaya Lainnya', '<style format="#,##0" color="#dc3545">' . (float)$totalOtherExpenses . '</style>'],
            ['9. (-) Sisa Kewajiban Utang Pihak Ketiga (Setelah Potong Angsuran)', '<style format="#,##0" color="#dc3545">' . (float)$totalDebts . '</style>'],
            ['10. (-) Penarikan Modal Oleh Pemilik (Prive)', '<style format="#,##0" color="#dc3545">' . (float)$totalPrive . '</style>'],
            [
                '<style bgcolor="#e9ecef"><bold>TOTAL POSISI RINCIAN MODAL AKHIR BERSIH (EKUITAS)</bold></style>',
                '<style bgcolor="#e9ecef" format="#,##0"><bold>' . (float)$modalAkhirBumdes . '</bold></style>'
            ]
        ];

        $fileName = 'Laporan_Posisi_Modal_Akhir_Bumdes_' . date('Ymd_His') . '.xlsx';
        SimpleXLSXGen::fromArray($rows)->setDefaultFont('Arial')->setDefaultFontSize(11)->setColWidth(1, 65)->setColWidth(2, 25)->downloadAs($fileName);
        exit;
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate   = $request->get('end_date', date('Y-m-d'));

        $capitalQuery           = Capital::query();
        $transactionQuery       = Transaction::query(); 
        $receivablePaymentQuery = ReceivablePayment::query();
        $purchaseQuery          = Purchase::query();    
        $payablePaymentQuery    = PayablePayment::query();
        $currentAssetQuery      = CurrentAsset::query();
        $incomeQuery            = OtherIncome::query();
        $expenseQuery           = OtherExpense::query();
        $priveQuery             = Prive::query();
        $biologisAssetQuery     = BiologicalAsset::query();
        $debtQuery              = ThirdPartyDebt::with('installments')->where('status', 'Belum Lunas');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $capitalQuery->whereBetween('date', [$startDate, $endDate]);
            $currentAssetQuery->whereBetween('date', [$startDate, $endDate]);
            $incomeQuery->whereBetween('date', [$startDate, $endDate]);
            $expenseQuery->whereBetween('date', [$startDate, $endDate]);
            $priveQuery->whereBetween('date', [$startDate, $endDate]);
            $biologisAssetQuery->whereBetween('purchase_date', [$startDate, $endDate]);
            $debtQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $transactionQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $purchaseQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $receivablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
            $payablePaymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
        }

        $totalCapital        = $capitalQuery->sum('amount');
        $totalPrive          = $priveQuery->sum('amount');
        $totalInitialPay     = $transactionQuery->sum('pay_amount');
        $totalReceivedCredit = $receivablePaymentQuery->sum('amount_paid');
        $totalSales          = $totalInitialPay + $totalReceivedCredit; 

        $totalInitialCost    = $purchaseQuery->sum('pay_amount');
        $totalPaidDebt       = $payablePaymentQuery->sum('amount_paid');
        $totalPurchases      = $totalInitialCost + $totalPaidDebt; 

        $totalCurrentAssets  = $currentAssetQuery->sum('amount');
        $totalOtherIncomes   = $incomeQuery->sum('amount');
        $totalOtherExpenses  = $expenseQuery->sum('amount');

        $totalBiologisAsset = $biologisAssetQuery->where('status', 'aktif')->get()->sum(function($asset) {
            return $asset->initial_quantity > 0 
                ? ($asset->current_quantity * ($asset->purchase_cost / $asset->initial_quantity)) 
                : 0;
        });

        $totalFixedAssets    = $this->calculateFixedAssetBookValue($endDate);
        
        $debtsData = $debtQuery->get();
        $totalDebts = $debtsData->sum(function($debt) {
            return $debt->remaining_debt;
        });
        
        $sektorPenambah      = $totalCapital + $totalSales + $totalOtherIncomes + $totalCurrentAssets + $totalFixedAssets + $totalBiologisAsset;
        $sektorPengurang     = $totalPurchases + $totalOtherExpenses + $totalDebts + $totalPrive;
        $modalAkhirBumdes    = $sektorPenambah - $sektorPengurang;

        return view('admin.reports.equity_pdf', compact(
            'startDate', 'endDate', 'totalCapital', 'totalPrive', 'totalSales', 
            'totalInitialPay', 'totalReceivedCredit', 'totalPurchases', 'totalInitialCost', 
            'totalPaidDebt', 'totalCurrentAssets', 'totalFixedAssets', 'totalOtherIncomes', 
            'totalOtherExpenses', 'totalDebts', 'modalAkhirBumdes', 'totalBiologisAsset'
        ));
    }
}