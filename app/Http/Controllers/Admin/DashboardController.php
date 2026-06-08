<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Receivable;
use App\Models\ThirdPartyDebt;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
public function index()
    {
        // Pastikan locale Carbon sudah ke Indonesia
        Carbon::setLocale('id');
        
        $today = Carbon::today()->format('Y-m-d');

        // 1. Kumpulan Data Ringkasan (Cards)
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<=', 5)->count();

        // Total ITEM Terjual SECARA KESELURUHAN (All-Time)
        $totalItemsSoldAllTime = DB::table('transaction_details')->sum('qty') ?? 0; 

        // 🔥 BARU: Total ITEM Terjual KHUSUS HARI INI
        // Mengambil sum qty dari detail transaksi yang induk transaksinya dibuat hari ini
        $totalItemsSoldToday = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->whereDate('transactions.created_at', $today)
            ->sum('transaction_details.qty') ?? 0;

        // Pemasukan Hari Ini (Cash Kasir + Cicilan Piutang Masuk Hari Ini)
        $incomeTodaySales = Transaction::whereDate('created_at', $today)->sum('pay_amount');
        $incomeTodayReceivables = DB::table('receivable_payments')->whereDate('payment_date', $today)->sum('amount_paid');
        $totalIncomeToday = $incomeTodaySales + $incomeTodayReceivables;

        // Total Piutang & Utang Berjalan
        $totalReceivables = Receivable::where('status', 'Belum Lunas')->get()->sum('remaining_amount');
        $totalDebts = ThirdPartyDebt::with('installments')->where('status', 'Belum Lunas')->get()->sum('remaining_debt');

        // Notifikasi Jatuh Tempo
        $nearDueDebts = ThirdPartyDebt::where('status', 'Belum Lunas')->whereNotNull('due_date')->whereBetween('due_date', [$today, Carbon::today()->addDays(7)->format('Y-m-d')])->count();
        $nearDueReceivables = Receivable::where('status', 'Belum Lunas')->whereNotNull('due_date')->whereBetween('due_date', [$today, Carbon::today()->addDays(7)->format('Y-m-d')])->count();
        $totalNearDue = $nearDueDebts + $nearDueReceivables;

        // 🔥 BARU: Data Grafik Garis (Tren Omset Penjualan 7 Hari Terakhir)
        // Nilai diambil dari Grand Total belanjaan final di kasir (bukan cuma uang muka/DP)
        $chartLabels = [];
        $chartDataSales = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->format('Y-m-d');
            $dayName = Carbon::today()->subDays($i)->isoFormat('dddd'); // Senin, Selasa, dsb.
            
            // Hitung total omset penjualan kotor (grand_total) pada tanggal tersebut
            $salesOmset = Transaction::whereDate('created_at', $date)->sum('grand_total'); // Sesuaikan nama kolom grand_total di tabelmu
            
            $chartLabels[] = $dayName;
            $chartDataSales[] = (int)$salesOmset;
        }
    $cashierSalesData = User::leftJoin('transactions', 'users.id', '=', 'transactions.user_id')
        ->select('users.name as cashier_name', DB::raw('COALESCE(SUM(transactions.grand_total), 0) as total_sales'))
        ->groupBy('users.id', 'users.name')
        ->orderBy('total_sales', 'desc')
        ->get();

        $cashierLabels = [];
        $cashierData = [];

        foreach ($cashierSalesData as $data) {
            $cashierLabels[] = $data->cashier_name;
            $cashierData[] = (int)$data->total_sales;
        }
        return view('admin.dashboard', compact(
            'totalProducts',
            'lowStockProducts',
            'totalItemsSoldAllTime',
            'totalItemsSoldToday', // Dioper ke view
            'totalIncomeToday',
            'totalReceivables',
            'totalDebts',
            'totalNearDue',
            'chartLabels',
            'chartDataSales', // Dioper ke view
            'cashierLabels', // <-- Oper ke view
            'cashierData'    // <-- Oper ke view
        ));
    }
}