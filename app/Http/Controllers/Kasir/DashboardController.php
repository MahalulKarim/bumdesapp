<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $userId = auth()->id(); // Mengambil ID user kasir yang sedang login
    $today = Carbon::today();
        // 1. Data Statistik Ringkas
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<=', 5)->count();
        
 

    // 1. Total Item terjual oleh kasir ini (Selama ini)
    $totalItemsSoldAllTime = DB::table('transaction_details')
        ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
        ->where('transactions.user_id', $userId) // Filter berdasarkan user login
        ->sum('qty');

    // 2. Total Item terjual oleh kasir ini (Hari ini)
    $totalItemsSoldToday = DB::table('transaction_details')
        ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
        ->where('transactions.user_id', $userId) // Filter berdasarkan user login
        ->whereDate('transactions.created_at', $today)
        ->sum('qty');

    // 3. Pemasukan (Omset) oleh kasir ini (Hari ini)
    $totalIncomeToday = Transaction::where('user_id', $userId)
        ->whereDate('created_at', $today)
        ->sum('total_price');
        
       
       

        // 2. Data Grafik Line Chart (7 Hari Terakhir)
      $chartLabels = [];
$chartDataSales = [];
$userId = auth()->id(); // Simpan ID user agar tidak memanggil fungsi berkali-kali

for ($i = 6; $i >= 0; $i--) {
    $date = Carbon::today()->subDays($i);
    $chartLabels[] = $date->format('d M');
    
    // Menambahkan filter where('user_id', $userId)
    $chartDataSales[] = Transaction::where('user_id', $userId)
                                   ->whereDate('created_at', $date)
                                   ->sum('total_price');
}

        // 3. Data Grafik Bar Chart (Per Kasir)
        // Mengambil total penjualan per user dengan role 'kasir'
        $cashiers = User::where('id', auth()->id())->get();
        $cashierLabels = $cashiers->pluck('name');
        $cashierData = $cashiers->map(function($user) {
            return Transaction::where('user_id', $user->id)->sum('total_price');
        });

        return view('kasir.dashboard', compact(
            'totalProducts', 'lowStockProducts', 'totalItemsSoldToday', 
            'totalItemsSoldAllTime', 'totalIncomeToday',  'chartLabels', 'chartDataSales', 
            'cashierLabels', 'cashierData'
        ));
    }
}
