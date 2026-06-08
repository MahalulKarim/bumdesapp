<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DebtInstallment;
use App\Models\ThirdPartyDebt;
use Illuminate\Http\Request;
use Shuchkin\SimpleXLSXGen;

class DebtInstallmentController extends Controller
{
    //
public function store(Request $request)
    {
        // 1. Validasi awal request masuk
        $request->validate([
            'third_party_debt_id' => 'required|exists:third_party_debts,id',
            'amount_paid'         => 'required|string',
            'payment_date'        => 'required|date',
            'reference_proof'     => 'nullable|string|max:100',
            'note'                => 'nullable|string',
        ]);

        // 2. Tarik data utang utama secara presisi
        $debt = ThirdPartyDebt::findOrFail($request->third_party_debt_id);

        // 3. PEMBERSIHAN TOTAL: Hapus semua karakter selain angka murni (termasuk titik/koma format rupiah)
        $cleanAmountPaid = (int) preg_replace('/[^0-9]/', '', $request->amount_paid);

        // 4. Kalkulasi ulang sisa utang secara manual (Mencegah bug dari cache Accessor Model)
        $totalPaidSoFar = (int) $debt->installments()->sum('amount_paid');
        $realRemainingDebt = (int) ($debt->amount - $totalPaidSoFar);

        // dd($cleanAmountPaid, $realRemainingDebt); // <--- Buka comment ini kalau kamu mau debug manual nominal aslinya

        // 5. Validasi matematika rasional utang
        if ($cleanAmountPaid > $realRemainingDebt) {
            return redirect()->back()
                ->withInput() // Mengembalikan inputan form lama agar user tidak ketik ulang
                ->withErrors([
                    'amount_paid' => 'Pembayaran ditolak! Nominal angsuran (Rp ' . number_format($cleanAmountPaid, 0, ',', '.') . ') melebihi sisa sisa tagihan utang (Rp ' . number_format($realRemainingDebt, 0, ',', '.') . ').'
                ]);
        }

        // 6. Eksekusi simpan ke database jika lolos validasi
        DebtInstallment::create([
            'third_party_debt_id' => $debt->id,
            'user_id'             => auth()->id(),
            'amount_paid'         => $cleanAmountPaid,
            'payment_date'        => $request->payment_date,
            'reference_proof'     => $request->reference_proof,
            'note'                => $request->note,
        ]);

        // 7. Hitung akumulasi setelah record baru masuk untuk ganti status utang induk
        $newTotalPaid = $totalPaidSoFar + $cleanAmountPaid;
        if ($newTotalPaid >= $debt->amount) {
            $debt->update(['status' => 'Lunas']);
        } else {
            $debt->update(['status' => 'Belum Lunas']); // Jaga-jaga jika statusnya tertukar
        }

        return redirect()->back()->with('success', 'Angsuran utang sebesar Rp ' . number_format($cleanAmountPaid, 0, ',', '.') . ' berhasil dicatat!');
    }
    
    
   public function exportExcel(Request $request, $id = null)
{
    // 🔥 TRICK: Jika $id kosong di parameter, ambil dari query string pertama (?1=) atau (?id=)
    if (!$id) {
        $id = $request->id ?? key($request->query()); 
    }

    // Ambil data utang induk sekaligus relasi angsurannya
    $debt = ThirdPartyDebt::with(['user', 'installments' => function($q) {
        $q->orderBy('payment_date', 'asc');
    }])->findOrFail($id);

    // 1. Header Informasi Utama Utang
    $rows = [
        ['<bold><size=14>LAPORAN RIWAYAT ANGSURAN UTANG PIHAK KETIGA</size></bold>'],
        ['Dicetak pada: ' . date('d/m/Y H:i')],
        [],
        ['<bold>Pemberi Pinjaman:</bold>', $debt->creditor_name, '', '<bold>Tanggal Pinjam:</bold>', date('d-m-Y', strtotime($debt->date))],
        ['<bold>Pokok Utang:</bold>', '<style format="#,##0">' . (float)$debt->amount . '</style>', '', '<bold>Jatuh Tempo:</bold>', $debt->due_date ? date('d-m-Y', strtotime($debt->due_date)) : '-'],
        ['<bold>Total Dibayar:</bold>', '<style format="#,##0">' . (float)$debt->total_paid . '</style>', '', '<bold>Status Pembayaran:</bold>', $debt->status],
        ['<bold>Sisa Tagihan:</bold>', '<style format="#,##0"><color="#dc3545"><bold>' . (float)$debt->remaining_debt . '</bold></color></style>'],
        [],
        ['<bold><size=11>TABEL RIWAYAT ANGSURAN MASUK</size></bold>'],
        [
            '<style bgcolor="#343a40" color="#ffffff"><bold>No</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Tanggal Bayar</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Referensi / No. Bukti</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Catatan / Keterangan</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff" align="right"><bold>Nominal Angsuran (Rp)</bold></style>'
        ]
    ];

    // 2. Loop Mengisi Data Angsuran
    $totalAngsuran = 0;
    foreach ($debt->installments as $index => $ins) {
        $rows[] = [
            $index + 1,
            date('d-m-Y', strtotime($ins->payment_date)),
            $ins->reference_proof ?? '-',
            $ins->note ?? '-',
            '<style format="#,##0">' . (float)$ins->amount_paid . '</style>'
        ];
        $totalAngsuran += $ins->amount_paid;
    }

    // 3. Baris Total Angsuran
    $rows[] = ['', '', '', '<bold>TOTAL TERBAYAR</bold>', '<style format="#,##0"><bold>' . (float)$totalAngsuran . '</bold></style>'];

    $safeLenderName = str_replace(' ', '_', $debt->creditor_name);
    SimpleXLSXGen::fromArray($rows)
        ->setColWidth(1, 10)
        ->setColWidth(2, 20)
        ->setColWidth(3, 25)
        ->setColWidth(4, 40)
        ->setColWidth(5, 25)
        ->downloadAs('Laporan_Angsuran_Utang_' . $safeLenderName . '_' . date('Ymd_His') . '.xlsx');
    
    exit;
}

// 📄 EXPORT PDF (Amis / Anti-Error Argumen)
public function exportPdf(Request $request, $id = null)
{
    // 🔥 TRICK YANG SAMA UNTUK PDF
    if (!$id) {
        $id = $request->id ?? key($request->query());
    }

    $debt = ThirdPartyDebt::with(['user', 'installments' => function($q) {
        $q->orderBy('payment_date', 'asc');
    }])->findOrFail($id);

    return view('admin.debts.print_pdf', compact('debt'));
}
}
