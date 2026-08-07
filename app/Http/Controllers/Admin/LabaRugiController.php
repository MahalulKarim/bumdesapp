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
use PhpOffice\PhpSpreadsheet\Writer\Pdf;
use Shuchkin\SimpleXLSXGen;

class LabaRugiController extends Controller
{
    //
    public function index(Request $request)
    {
     // 1. Tangkap input tanggal dari request (default ke bulan berjalan jika kosong)
        $tanggalAwal  = $request->input('start_date', date('Y-m-01')); 
        $tanggalAkhir = $request->input('end_date', date('Y-m-t'));

        $mulai   = $tanggalAwal . ' 00:00:00';
        $selesai = $tanggalAkhir . ' 23:59:59';

        $produkLabaRugi = [];

        // =========================================================================
        // INTERVAL 1: MENGHITUNG UANG MASUK (PENJUALAN & CICILAN PIUTANG)
        // =========================================================================

        // A. Penjualan Baru / DP Baru di tanggal tersebut
        $penjualanLangsung = Transaction::with('details.product') // Load relasi product
            ->whereBetween('created_at', [$mulai, $selesai])
            ->get();

        foreach ($penjualanLangsung as $tx) {
            $totalNilaiNota = $tx->details->sum('subtotal');
            
            foreach ($tx->details as $detail) {
                // Menggunakan $detail->product->name
                $namaProduk = $detail->product->name ?? 'Produk Tanpa Nama';
                $subtotal   = $detail->subtotal;
                
                $uangMasukAwal = $totalNilaiNota > 0 ? ($subtotal / $totalNilaiNota) * $tx->pay_amount : 0;

                if (!isset($produkLabaRugi[$namaProduk])) {
                    $produkLabaRugi[$namaProduk] = ['masuk' => 0, 'keluar' => 0];
                }
                $produkLabaRugi[$namaProduk]['masuk'] += $uangMasukAwal;
            }
        }

        // B. Cicilan Piutang Lama yang MASUK di rentang tanggal tersebut
        $cicilanPiutangMasuk = DB::table('receivable_payments')
            ->join('receivables', 'receivable_payments.receivable_id', '=', 'receivables.id')
            ->whereBetween('receivable_payments.payment_date', [$tanggalAwal, $tanggalAkhir])
            ->select('receivables.reference_invoice', 'receivable_payments.amount_paid')
            ->get();

        foreach ($cicilanPiutangMasuk as $cicilan) {
            $txLama = Transaction::with('details.product')->where('invoice_code', $cicilan->reference_invoice)->first();
            if ($txLama) {
                $totalNilaiNota = $txLama->details->sum('subtotal');
                foreach ($txLama->details as $detail) {
                    // Menggunakan $detail->product->name
                    $namaProduk = $detail->product->name ?? 'Produk Tanpa Nama';
                    $uangCicilanProduk = $totalNilaiNota > 0 ? ($detail->subtotal / $totalNilaiNota) * $cicilan->amount_paid : 0;

                    if (!isset($produkLabaRugi[$namaProduk])) {
                        $produkLabaRugi[$namaProduk] = ['masuk' => 0, 'keluar' => 0];
                    }
                    $produkLabaRugi[$namaProduk]['masuk'] += $uangCicilanProduk;
                }
            }
        }

        // =========================================================================
        // INTERVAL 2: MENGHITUNG UANG KELUAR (KULAKAN & CICILAN UTANG)
        // =========================================================================

        // C. Pembelian Baru / DP Kulakan Baru di tanggal tersebut
        $pembelianLangsung = Purchase::with('details.product')
            ->whereBetween('created_at', [$mulai, $selesai])
            ->get();

        foreach ($pembelianLangsung as $purchase) {
            $totalNilaiNota = $purchase->details->sum('subtotal');
            
            foreach ($purchase->details as $detail) {
                // Menggunakan $detail->product->name
                $namaProduk = $detail->product->name ?? 'Produk Tanpa Nama';
                $subtotal   = $detail->subtotal;
                
                $uangKeluarAwal = $totalNilaiNota > 0 ? ($subtotal / $totalNilaiNota) * $purchase->pay_amount : 0;

                if (!isset($produkLabaRugi[$namaProduk])) {
                    $produkLabaRugi[$namaProduk] = ['masuk' => 0, 'keluar' => 0];
                }
                $produkLabaRugi[$namaProduk]['keluar'] += $uangKeluarAwal;
            }
        }

        // D. Cicilan Utang ke Supplier yang DIBAYAR di tanggal tersebut
        $cicilanUtangKeluar = DB::table('payable_payments')
            ->join('payables', 'payable_payments.payable_id', '=', 'payables.id')
            ->whereBetween('payable_payments.payment_date', [$tanggalAwal, $tanggalAkhir])
            ->select('payables.purchase_id', 'payable_payments.amount_paid')
            ->get();

        foreach ($cicilanUtangKeluar as $cicilan) {
            $purchaseLama = Purchase::with('details.product')->find($cicilan->purchase_id);
            if ($purchaseLama) {
                $totalNilaiNota = $purchaseLama->details->sum('subtotal');
                foreach ($purchaseLama->details as $detail) {
                    // Menggunakan $detail->product->name
                    $namaProduk = $detail->product->name ?? 'Produk Tanpa Nama';
                    $uangCicilanProduk = $totalNilaiNota > 0 ? ($detail->subtotal / $totalNilaiNota) * $cicilan->amount_paid : 0;

                    if (!isset($produkLabaRugi[$namaProduk])) {
                        $produkLabaRugi[$namaProduk] = ['masuk' => 0, 'keluar' => 0];
                    }
                    $produkLabaRugi[$namaProduk]['keluar'] += $uangCicilanProduk;
                }
            }
        }

        $cicilanPihakKetigaRaw = DB::table('debt_installments')
    ->join('third_party_debts', 'debt_installments.third_party_debt_id', '=', 'third_party_debts.id')
    ->whereBetween('debt_installments.payment_date', [$tanggalAwal, $tanggalAkhir])
    ->select('third_party_debts.creditor_name', 'debt_installments.amount_paid')
    ->get();

$detailHutangPihakKetiga = [];
foreach ($cicilanPihakKetigaRaw as $c) {
    $namaKreditur = $c->creditor_name ?? 'Kreditur Tidak Diketahui';
    if (!isset($detailHutangPihakKetiga[$namaKreditur])) {
        $detailHutangPihakKetiga[$namaKreditur] = 0;
    }
    $detailHutangPihakKetiga[$namaKreditur] += $c->amount_paid;
}

// =========================================================================
// INTERVAL 4: MENGHITUNG PENDAPATAN LAINNYA (Dipecah per Nama Kategori/Deskripsi)
// =========================================================================
// Asumsi model OtherIncome memiliki kolom 'name' atau 'title' dan 'amount'
$incomeOtherRaw = \App\Models\OtherIncome::whereBetween('date', [$tanggalAwal, $tanggalAkhir])->get();

$detailIncomeOther = [];
foreach ($incomeOtherRaw as $inc) {
    $namaIncome = $inc->name ?? $inc->title ?? 'Pendapatan Lain';
    if (!isset($detailIncomeOther[$namaIncome])) {
        $detailIncomeOther[$namaIncome] = 0;
    }
    $detailIncomeOther[$namaIncome] += $inc->amount;
}

// =========================================================================
// INTERVAL 5: MENGHITUNG PENGELUARAN LAINNYA (Dipecah per Nama Kategori/Deskripsi)
// =========================================================================
// Asumsi model OtherExpense memiliki kolom 'name' atau 'title' dan 'amount'
$expenseOtherRaw = \App\Models\OtherExpense::whereBetween('date', [$tanggalAwal, $tanggalAkhir])->get();

$detailExpenseOther = [];
foreach ($expenseOtherRaw as $exp) {
    $namaExpense = $exp->name ?? $exp->title ?? 'Pengeluaran Lain';
    if (!isset($detailExpenseOther[$namaExpense])) {
        $detailExpenseOther[$namaExpense] = 0;
    }
    $detailExpenseOther[$namaExpense] += $exp->amount;
}


        // 2. Return ke view
        return view('admin.reports.laba_rugi', compact('produkLabaRugi', 'tanggalAwal', 'tanggalAkhir',
        'detailHutangPihakKetiga',
    'detailIncomeOther',
    'detailExpenseOther'
        ));
    }

    public function exportExcel(Request $request)
    {

        $globalProfile = view()->shared('globalProfile');

        // Jika ternyata shared view kosong, kita ambil alternatif langsung dari DB/Model Anda (misal: Profile::first())
        if (!$globalProfile) {
            $globalProfile = \App\Models\Profile::first(); // Sesuaikan dengan nama Model Profil Anda jika ini null
        }

        $data = $this->getLabaRugiData($request);
        
       $tanggalAwal     = \Carbon\Carbon::parse($data['tanggalAwal'])->locale('id')->isoFormat('D MMMM Y');
        $tanggalAkhir    = \Carbon\Carbon::parse($data['tanggalAkhir'])->locale('id')->isoFormat('D MMMM Y');
        $tanggalSekarang = \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y');

        // 1. Inisialisasi Konten Excel & Judul Atas
        $rows = [
            ['LAPORAN LABA RUGI'],
            ['Periode: ' . $tanggalAwal . ' s/d ' . $tanggalAkhir],
            [''], // Baris Kosong
            // Header Tabel
            ['<b bg="222" color="fff">URAIAN</b>', '', '<b bg="222" color="fff" align="right">JUMLAH (Rp)</b>', '<b bg="222" color="fff" align="right">SUBTOTAL (Rp)</b>']
        ];

        $totalPendapatanUsaha = 0;
        $totalIncomeOther = 0;
        $totalHppProduk = 0;
        $totalExpenseOther = 0;
        $totalHutangPihakKetiga = 0;

        // ==========================================================
        // I. PENDAPATAN USAHA
        // ==========================================================
        $rows[] = ['<b bg="f8f9fa" color="0d6efd">I</b>', '<b bg="f8f9fa" color="0d6efd">PENDAPATAN USAHA</b>', '', ''];
        
        $noProdIn = 1;
        foreach ($data['produkLabaRugi'] as $namaProduk => $val) {
            $totalPendapatanUsaha += $val['masuk'];
            $rows[] = [$noProdIn++, 'Penjualan ' . $namaProduk, (int)$val['masuk'], ''];
        }

        foreach ($data['detailIncomeOther'] as $namaInc => $amountInc) {
            $totalIncomeOther += $amountInc;
            $rows[] = ['-', $namaInc, (int)$amountInc, ''];
        }

        $grandPendapatan = $totalPendapatanUsaha + $totalIncomeOther;
        $rows[] = ['<b bg="f8f9fa">TOTAL PENDAPATAN USAHA</b>', '', '', '<b bg="f8f9fa" color="198754" align="right">Rp ' . number_format($grandPendapatan, 0, ',', '.') . '</b>'];


        // ==========================================================
        // II. HARGA POKOK PENJUALAN (HPP)
        // ==========================================================
        $rows[] = ['<b bg="f8f9fa" color="ffc107">II</b>', '<b bg="f8f9fa" color="ffc107">HARGA POKOK PENJUALAN (HPP)</b>', '', ''];
        
        $noProdOut = 1;
        foreach ($data['produkLabaRugi'] as $namaProduk => $val) {
            if ($val['keluar'] > 0) {
                $totalHppProduk += $val['keluar'];
                $rows[] = [$noProdOut++, 'HPP Pembelian ' . $namaProduk, (int)$val['keluar'], ''];
            }
        }

        $rows[] = ['<b bg="f8f9fa">TOTAL HARGA POKOK PENJUALAN (HPP)</b>', '', '', '<b bg="f8f9fa" color="dc3545" align="right">Rp ' . number_format($totalHppProduk, 0, ',', '.') . '</b>'];


        // ==========================================================
        // III. BIAYA OPERASIONAL / BIAYA LAIN
        // ==========================================================
        $rows[] = ['<b bg="f8f9fa" color="dc3545">III</b>', '<b bg="f8f9fa" color="dc3545">BIAYA OPERASIONAL / BIAYA LAIN</b>', '', ''];
        
        $noExp = 1;
        foreach ($data['detailExpenseOther'] as $namaExp => $amountExp) {
            $totalExpenseOther += $amountExp;
            // =========================================================================
            // III. BIAYA OPERASIONAL / BIAYA LAIN
            // =========================================================================
            $rows[] = ['<b bg="f8f9fa" color="dc3545">III</b>', '<b bg="f8f9fa" color="dc3545">BIAYA OPERASIONAL / BIAYA LAIN</b>', '', ''];

            $noExp = 1;
            foreach ($data['detailExpenseOther'] as $namaExp => $amountExp) {
                $totalExpenseOther += $amountExp;
                // Sudah fix menggunakan kurung siku array yang lengkap [ ... ]
                $rows[] = [$noExp++, $namaExp, (int)$amountExp, '']; 
            }

            foreach ($data['detailHutangPihakKetiga'] as $kreditur => $amountHutang) {
                $totalHutangPihakKetiga += $amountHutang;
                $rows[] = ['-', 'Angsuran Hutang: ' . $kreditur, (int)$amountHutang, ''];
            }
        }

        foreach ($data['detailHutangPihakKetiga'] as $kreditur => $amountHutang) {
            $totalHutangPihakKetiga += $amountHutang;
            $rows[] = ['-', 'Angsuran Hutang: ' . $kreditur, (int)$amountHutang, ''];
        }

        $grandBiayaOperasional = $totalExpenseOther + $totalHutangPihakKetiga;
        $rows[] = ['<b bg="f8f9fa">TOTAL BIAYA OPERASIONAL / LAINNYA</b>', '', '', '<b bg="f8f9fa" color="dc3545" align="right">Rp ' . number_format($grandBiayaOperasional, 0, ',', '.') . '</b>'];


        // ==========================================================
        // IV. TOTAL LABA / RUGI BERSIH AKHIR
        // ==========================================================
        $labaRugiBersih = $grandPendapatan - $totalHppProduk - $grandBiayaOperasional;
        $rows[] = ['<b bg="222" color="fff">TOTAL LABA / RUGI BERSIH (I - II - III)</b>', '', '', '<b bg="222" color="fff" align="right">Rp ' . number_format($labaRugiBersih, 0, ',', '.') . '</b>'];

        // 2. Blok Tempat Tanggal & Tanda Tangan (Format Baris Excel)
        $rows[] = ['']; // Jarak kosong
        $rows[] = ['']; 
        $rows[] = ['', '', '', 'Kambangan, ' . $tanggalSekarang];
        $rows[] = ['<b>DIREKTUR</b>', '', '', '<b>BENDAHARA</b>'];
        // Ambil nama instansi dari variabel global yang sudah ditarik
        $namaInstansi = $globalProfile->instansi_name ?? 'NAMA INSTANSI';
        $rows[] = ['<b>' . $namaInstansi . '</b>', '', '', '<b>' . $namaInstansi . '</b>'];
        $rows[] = ['']; // Baris space tanda tangan kosong
        $rows[] = ['']; 
        $rows[] = ['']; 
        $rows[] = ['<u>( Nama Direktur )</u>', '', '', '<u>( Nama Bendahara )</u>'];

        // 3. Eksekusi Pembuatan File Excel & Otomatis Menggabungkan Kolom Uraian (Merge A dan B)
        $xlsx = SimpleXLSXGen::fromArray($rows);
        
        // Merge sel untuk Judul, Subjudul, dan kolom Uraian
        $xlsx->mergeCells('A1:D1');
        $xlsx->mergeCells('A2:D2');
        $xlsx->mergeCells('A4:B4'); // Merge header Uraian

        $fileName = 'Laporan_Laba_Rugi_' . $data['tanggalAwal'] . '_to_' . $data['tanggalAkhir'] . '.xlsx';
        
        // Langsung download ke browser
        $xlsx->downloadAs($fileName);
        exit();
    }
    public function exportPdf(Request $request)
    {
        $data = $this->getLabaRugiData($request);
        
        // dd($data);
        $tanggalAwal=$data['tanggalAwal'];
        $tanggalAkhir=$data['tanggalAkhir'];

        // Load view khusus cetak PDF dengan orientasi Portrait / A4
       return view('admin.reports.laba_rugi_print', [
        'tanggalAwal'             => $data['tanggalAwal'],
        'tanggalAkhir'            => $data['tanggalAkhir'],
        'produkLabaRugi'          => $data['produkLabaRugi'],
        'detailIncomeOther'       => $data['detailIncomeOther'],
        'detailExpenseOther'      => $data['detailExpenseOther'],
        'detailHutangPihakKetiga' => $data['detailHutangPihakKetiga'],
    ]);
        
    }
    private function getLabaRugiData(Request $request)
    {
        $tanggalAwal  = $request->input('tanggal_awal', date('Y-m-d'));
        $tanggalAkhir = $request->input('tanggal_akhir', date('Y-m-d'));
        $mulai   = $tanggalAwal . ' 00:00:00';
        $selesai = $tanggalAkhir . ' 23:59:59';

        $produkLabaRugi = [];

        // 1. Ambil Penjualan
        $penjualanLangsung = Transaction::with('details.product')->whereBetween('created_at', [$mulai, $selesai])->get();
        foreach ($penjualanLangsung as $tx) {
            $totalNilaiNota = $tx->details->sum('subtotal');
            foreach ($tx->details as $detail) {
                $namaProduk = $detail->product->name ?? 'Produk Tanpa Nama';
                $uangMasukAwal = $totalNilaiNota > 0 ? ($detail->subtotal / $totalNilaiNota) * $tx->pay_amount : 0;
                if (!isset($produkLabaRugi[$namaProduk])) $produkLabaRugi[$namaProduk] = ['masuk' => 0, 'keluar' => 0];
                $produkLabaRugi[$namaProduk]['masuk'] += $uangMasukAwal;
            }
        }

        // 2. Ambil Cicilan Piutang
        $cicilanPiutangMasuk = DB::table('receivable_payments')
            ->join('receivables', 'receivable_payments.receivable_id', '=', 'receivables.id')
            ->whereBetween('receivable_payments.payment_date', [$tanggalAwal, $tanggalAkhir])
            ->select('receivables.reference_invoice', 'receivable_payments.amount_paid')->get();
        foreach ($cicilanPiutangMasuk as $cicilan) {
            $txLama = Transaction::with('details.product')->where('invoice_code', $cicilan->reference_invoice)->first();
            if ($txLama) {
                $totalNilaiNota = $txLama->details->sum('subtotal');
                foreach ($txLama->details as $detail) {
                    $namaProduk = $detail->product->name ?? 'Produk Tanpa Nama';
                    $uangCicilanProduk = $totalNilaiNota > 0 ? ($detail->subtotal / $totalNilaiNota) * $cicilan->amount_paid : 0;
                    if (!isset($produkLabaRugi[$namaProduk])) $produkLabaRugi[$namaProduk] = ['masuk' => 0, 'keluar' => 0];
                    $produkLabaRugi[$namaProduk]['masuk'] += $uangCicilanProduk;
                }
            }
        }

        // 3. Ambil Pembelian (HPP)
        $pembelianLangsung = Purchase::with('details.product')->whereBetween('created_at', [$mulai, $selesai])->get();
        foreach ($pembelianLangsung as $purchase) {
            $totalNilaiNota = $purchase->details->sum('subtotal');
            foreach ($purchase->details as $detail) {
                $namaProduk = $detail->product->name ?? 'Produk Tanpa Nama';
                $uangKeluarAwal = $totalNilaiNota > 0 ? ($detail->subtotal / $totalNilaiNota) * $purchase->pay_amount : 0;
                if (!isset($produkLabaRugi[$namaProduk])) $produkLabaRugi[$namaProduk] = ['masuk' => 0, 'keluar' => 0];
                $produkLabaRugi[$namaProduk]['keluar'] += $uangKeluarAwal;
            }
        }

        // 4. Ambil Cicilan Utang
        $cicilanUtangKeluar = DB::table('payable_payments')
            ->join('payables', 'payable_payments.payable_id', '=', 'payables.id')
            ->whereBetween('payable_payments.payment_date', [$tanggalAwal, $tanggalAkhir])
            ->select('payables.purchase_id', 'payable_payments.amount_paid')->get();
        foreach ($cicilanUtangKeluar as $cicilan) {
            $purchaseLama = Purchase::with('details.product')->find($cicilan->purchase_id);
            if ($purchaseLama) {
                $totalNilaiNota = $purchaseLama->details->sum('subtotal');
                foreach ($purchaseLama->details as $detail) {
                    $namaProduk = $detail->product->name ?? 'Produk Tanpa Nama';
                    $uangCicilanProduk = $totalNilaiNota > 0 ? ($detail->subtotal / $totalNilaiNota) * $cicilan->amount_paid : 0;
                    if (!isset($produkLabaRugi[$namaProduk])) $produkLabaRugi[$namaProduk] = ['masuk' => 0, 'keluar' => 0];
                    $produkLabaRugi[$namaProduk]['keluar'] += $uangCicilanProduk;
                }
            }
        }

        // 5. Other Income, Expense, & Third Party Debt
        $detailHutangPihakKetiga = DB::table('debt_installments')
            ->join('third_party_debts', 'debt_installments.third_party_debt_id', '=', 'third_party_debts.id')
            ->whereBetween('debt_installments.payment_date', [$tanggalAwal, $tanggalAkhir])
            ->pluck('debt_installments.amount_paid', 'third_party_debts.creditor_name')->toArray();

        $detailIncomeOther = \App\Models\OtherIncome::whereBetween('date', [$tanggalAwal, $tanggalAkhir])->pluck('amount', 'title')->toArray();
        $detailExpenseOther = \App\Models\OtherExpense::whereBetween('date', [$tanggalAwal, $tanggalAkhir])->pluck('amount', 'title')->toArray();

        return compact('produkLabaRugi', 'tanggalAwal', 'tanggalAkhir', 'detailHutangPihakKetiga', 'detailIncomeOther', 'detailExpenseOther');
    }

}
