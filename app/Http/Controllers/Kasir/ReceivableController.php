<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Receivable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReceivableController extends Controller
{
    //
    // Tampilkan Daftar Semua Piutang
    public function index(Request $request)
    {
        // 1. Inisialisasi query dengan relasi terkait
        $query = Receivable::with(['transaction.member', 'payments']);

        // 2. KUNCI PERBAIKAN: Filter piutang hanya berdasarkan transaksi milik user_id yang sedang login
        $query->whereHas('transaction', function($q) {
            $q->where('user_id', Auth::id());
        });

        // Filter berdasarkan pencarian Nota / Nama Member
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_invoice', 'like', "%{$search}%")
                ->orWhereHas('transaction.member', function($m) use ($search) {
                    $m->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter berdasarkan Status Piutang
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Mengambil data dengan pagination
        $receivables = $query->latest()->paginate(10);

        return view('kasir.receivables.index', compact('receivables'));
    }

    // Proses Pembayaran Angsuran / Cicilan
    public function pay(Request $request, $id)
    {
        $request->validate([
            'amount_paid' => 'required|numeric|min:1',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $receivable = Receivable::findOrFail($id);
        $amount = (int) $request->amount_paid;

        // Validasi agar uang angsuran tidak melebihi sisa utang
        if ($amount > $receivable->remaining_amount) {
            return redirect()->back()->with('error', 'Gagal! Jumlah bayar melebihi sisa utang yang ada.');
        }

        DB::beginTransaction();
        try {
            // Panggil fungsi otomatis yang sudah kita buat di Model Receivable sebelumnya
            $receivable->payInstallment($amount, $request->payment_method, $request->notes);

            DB::commit();
            return redirect()->back()->with('success', 'Angsuran piutang sukses dicatat!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    // Tampilkan Riwayat Detail Angsuran (Opsional untuk cek histori cicilan)
    public function show($id)
    {
        $receivable = Receivable::with(['transaction.member', 'payments'])->findOrFail($id);
        return response()->json($receivable);
    }
    // Fungsi untuk cetak riwayat cicilan piutang ke PDF / Print Thermal-A4
    public function printPDF($id)
    {
        // Tarik data piutang, transaksi, member, dan semua riwayat pembayaran angsuran
        $receivable = Receivable::with(['transaction.member', 'payments'])->findOrFail($id);

        return view('kasir.receivables.print_pdf', compact('receivable'));
    }
}
