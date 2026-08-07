<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Capital;
use App\Models\Prive;
use App\Models\Purchase;
use App\Models\ReceivablePayment;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LedgerController extends Controller
{
    //
    public function cashLedger(Request $request)
    {
        // Default filter: dari awal bulan ini sampai hari ini
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->toDateString());

        // modal awal
        $capital=Capital::where('created_at', '<', $startDate . ' 00:00:00')
                ->sum('amount');
        
        // penarikan modal

        $prive=Prive::where('created_at', '<', $startDate . ' 00:00:00')
                ->sum('amount');

        //pembelian tunai
        $purchase = Purchase::where('created_at', '<', $startDate . ' 00:00:00')
                ->sum('total_amount');

            dd($capital,$prive,$purchase);
        // 1. HITUNG SALDO AWAL KAS (Uang sebelum tanggal mulai)
        $prevTransactionCash = Transaction::where('created_at', '<', $startDate . ' 00:00:00')
            ->sum('amount_paid');

            dd($prevTransactionCash);

        $prevCicilanCash = ReceivablePayment::where('created_at', '<', $startDate . ' 00:00:00')
            ->sum('amount');

        $saldoAwal = $prevTransactionCash + $prevCicilanCash;

        // 2. AMBIL DATA MUTASI KAS PERIODE INI (Gunakan UNION agar urutan tanggalnya sinkron)
        // Kueri A: Uang muka dari transaksi langsung / awal nota
        $cashFromTransactions = Transaction::where('amount_paid', '>', 0)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select(
                'created_at', 
                'invoice_code as ref', 
                DB::raw("'Pembayaran Awal Nota' as description"), 
                'amount_paid as income'
            );

        // Kueri B: Uang masuk dari cicilan piutang / kasbon warga
        $mutations = ReceivablePayment::join('transactions', 'transaction_payments.transaction_id', '=', 'transactions.id')
            ->whereBetween('transaction_payments.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select(
                'transaction_payments.created_at', 
                'transactions.invoice_code as ref', 
                DB::raw("'Setoran Cicilan Kasbon / Piutang' as description"), 
                'transaction_payments.amount as income'
            )
            ->union($cashFromTransactions)
            ->orderBy('created_at', 'asc') // Urutkan berdasarkan waktu terkini agar saldo berjalan rapi
            ->get();

        return view('ledgers.cash', compact('mutations', 'saldoAwal', 'startDate', 'endDate'));
    }
}
