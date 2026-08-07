<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BiologicalAsset;
use App\Models\Capital;
use App\Models\CurrentAsset;
use App\Models\FixedAsset;
use App\Models\OtherExpense;
use App\Models\OtherIncome;
use App\Models\Payable;
use App\Models\Prive;
use App\Models\Purchase;
use App\Models\ThirdPartyDebt;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NeracaController extends Controller
{
    //
    public function index(Request $request)
    {
       // 1. Tangkap input tanggal dari request (default ke bulan berjalan jika kosong)
        $tanggalAwal  = $request->input('start_date', date('Y-m-01')); 
        $tanggalAkhir = $request->input('end_date', date('Y-m-t'));

        // ------------------------------------------------------------
        // 2. HITUNG ESTIMASI KAS BERDASARKAN RENTANG TANGGAL
        // ------------------------------------------------------------
       $totalModal = Capital::where('date', '<=', $tanggalAkhir)
                    ->sum('amount');
        $totalIncOther   = OtherIncome::whereBetween('date', [$tanggalAwal, $tanggalAkhir])->sum('amount');
        $totalPenjualan = Transaction::whereBetween('created_at', [$tanggalAwal.' 00:00:00', $tanggalAkhir.' 23:59:59'])
                    ->sum('pay_amount');
        
// // 1. Hitung uang masuk dari transaksi baru (Lunas & Uang Muka Kredit)
// $totalPayAmount = Transaction::whereBetween('created_at', [$tanggalAwal.' 00:00:00', $tanggalAkhir.' 23:59:59'])
//     ->sum('pay_amount');

// // 2. Hitung uang masuk dari pembayaran/cicilan piutang di periode tersebut
// // Gunakan tabel receivable_payments dan filter berdasarkan 'payment_date'
// $totalCicilanMasuk = DB::table('receivable_payments')
//     ->whereBetween('payment_date', [$tanggalAwal, $tanggalAkhir]) // sesuaikan format jika payment_date mengandung jam
//     ->sum('amount_paid');

// // 3. Total Uang Masuk Riil (Cash In)
//  $totalPenjualan = $totalPayAmount + $totalCicilanMasuk;

        $totalPembelian  = Purchase::whereBetween('date', [$tanggalAwal, $tanggalAkhir])->sum('pay_amount');
        $totalExpOther   = OtherExpense::whereBetween('date', [$tanggalAwal, $tanggalAkhir])->sum('amount');
        $totalPrive      = Prive::whereBetween('date', [$tanggalAwal, $tanggalAkhir])->sum('amount');
        
        $estimasiKas = ($totalModal + $totalIncOther + $totalPenjualan) - ($totalPembelian + $totalExpOther + $totalPrive);

        // ------------------------------------------------------------
        // 3. PIUTANG & INVESTASI (Status per rentang tanggal pembuatan)
        // ------------------------------------------------------------
        $piutangUsaha = DB::table('receivables')
                            ->whereBetween('created_at', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59'])
                            ->whereIn('status', ['belum_bayar', 'dicicil'])
                            ->sum('remaining_amount');
        
        // ------------------------------------------------------------
        // 4. ASET TETAP (Berdasarkan tanggal pembelian aset)
        // ------------------------------------------------------------
        $listAsetTetap = FixedAsset::where('purchase_date', '<=', $tanggalAkhir)
                            ->select('name', DB::raw('SUM(purchase_cost) as total_cost'))
                            ->groupBy('name')
                            ->get();
        $jumlahAsetTetap = FixedAsset::where('purchase_date', '<=', $tanggalAkhir)
                    ->sum('purchase_cost');

        // ------------------------------------------------------------
        // 5. ASET LANCAR
        // ------------------------------------------------------------
        // a. Dibayar Dimuka
        $listDibayarDimuka = CurrentAsset::whereBetween('date', [$tanggalAwal, $tanggalAkhir])
                                ->select('name', DB::raw('SUM(amount) as total_amount'))
                                ->groupBy('name')
                                ->get();
        $jumlahDibayarDimuka = $listDibayarDimuka->sum('total_amount');

        // b. Aset Biologis
        $listAsetBiologis = BiologicalAsset::where('status', 'aktif')
                        // Menggunakan <= agar ayam/tanaman dari bulan lalu tetap terhitung selama statusnya masih 'aktif'
                        ->where('purchase_date', '<=', $tanggalAkhir) 
                        ->select('name', DB::raw('SUM(current_quantity * purchase_cost) as total_value'))
                        ->groupBy('name')
                        ->get();

        $jumlahAsetBiologis = $listAsetBiologis->sum('total_value');
        
        $jumlahAsetLancar = $jumlahDibayarDimuka + $jumlahAsetBiologis;

        // TOTAL AKTIVA / ASET
        $totalAset = $estimasiKas + $piutangUsaha + $jumlahAsetTetap + $jumlahAsetLancar;

        // ------------------------------------------------------------
        // 6. LIABILITAS (UTANG)
        // ------------------------------------------------------------
        $utangDagang = Payable::whereBetween('created_at', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59'])
                            ->whereIn('status', ['belum_bayar', 'dicicil'])
                            ->sum('remaining_amount');
                            
        $utangPihakKetiga = ThirdPartyDebt::whereBetween('date', [$tanggalAwal, $tanggalAkhir])
                            ->where('status', 'Belum Lunas')
                            ->sum('amount');
                            
        $totalLiabilitas = $utangDagang + $utangPihakKetiga;

        // ------------------------------------------------------------
        // 7. EKUITAS (MODAL)
        // ------------------------------------------------------------
        $labaBerjalan = ($totalPenjualan + $totalIncOther) - ($totalPembelian + $totalExpOther); 
        $totalEkuitas = $totalModal + $labaBerjalan - $totalPrive;
        $totalPasiva   = $totalLiabilitas + $totalEkuitas;

        return view('admin.reports.neraca', compact(
            'estimasiKas', 'piutangUsaha', 
            'listAsetTetap', 'jumlahAsetTetap',
            'listDibayarDimuka', 'listAsetBiologis', 'jumlahAsetLancar',
            'totalAset', 'totalLiabilitas', 'totalModal', 'labaBerjalan', 'totalEkuitas', 'totalPasiva',
            'tanggalAwal', 'tanggalAkhir'
        ));


    //     // Mengambil filter dari request (jika kosong, default ke rentang hari ini)
    // // --- 1. HITUNG TOTAL UANG MASUK ---
    // $penjualan      = DB::table('transactions')->sum('pay_amount');
    
    // $piutangMasuk   = DB::table('receivable_payments')->sum('amount_paid');


    // $modalMasuk     = DB::table('capitals')->sum('amount');
    // $pendapatanLain = DB::table('other_incomes')->sum('amount');

    


    // $totalUangMasuk = $penjualan + $piutangMasuk + $modalMasuk + $pendapatanLain;

    // // --- 2. HITUNG TOTAL UANG KELUAR ---
    // $pembelian       = DB::table('purchases')->sum('pay_amount');
    // $utangKeluar     = DB::table('payable_payments')->sum('amount_paid');
    // $cicilanUtangPihak3 = DB::table('debt_installments')->sum('amount_paid');
    // $prive           = DB::table('prives')->sum('amount');
    // $bebanLain       = DB::table('other_expenses')->sum('amount');
    // $asetTetap       = DB::table('fixed_assets')->sum('purchase_cost');
    // $asetLancar      = DB::table('current_assets')->sum('amount');
    // $asetBiologis    = DB::table('biological_assets')->sum('purchase_cost');

     


    // $totalUangKeluar = $pembelian + $utangKeluar + $cicilanUtangPihak3 + $prive + $bebanLain + $asetTetap + $asetLancar + $asetBiologis;

    // // --- 3. SALDO KAS AKHIR ---
    // $saldoKasSisa = $totalUangMasuk - $totalUangKeluar;

    // dd($modalMasuk,$penjualan+$piutangMasuk ,$totalUangMasuk,$totalUangKeluar,$saldoKasSisa);

   
    }
}
