<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Payable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PayableController extends Controller
{
    //
    public function index(Request $request)
    {
        // Hanya me-load 'purchase' karena data supplier & total nominal sudah ada di tabel payables itu sendiri
    $query = Payable::with('purchase');

    // Filter berdasarkan user_id yang login via transaksi pembelian induk
    $query->whereHas('purchase', function($q) {
        $q->where('user_id', Auth::id());
    });

    // Filter search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('reference_number', 'like', "%{$search}%")
              ->orWhere('supplier_name', 'like', "%{$search}%");
        });
    }

    // Filter status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $payables = $query->latest()->paginate(10);
    return view('kasir.payables.index', compact('payables'));
    }

    public function pay(Request $request, $id)
    {
        $request->validate([
            'amount_paid' => 'required|numeric|min:1',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $payable = Payable::findOrFail($id);
        $amount = (int) $request->amount_paid;

        if ($amount > $payable->remaining_amount) {
            return redirect()->back()->with('error', 'Gagal! Uang yang dibayarkan melebihi sisa utang toko.');
        }

        DB::beginTransaction();
        try {
            $payable->payDebt($amount, $request->payment_method, $request->notes);
            DB::commit();
            return redirect()->back()->with('success', 'Pembayaran utang usaha sukses dicatat!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $payable = Payable::with('payments')->findOrFail($id);
        return response()->json($payable);
    }
    public function printPDF($id)
    {
        // Tarik data utang beserta riwayat angsuran keluar ke supplier
        $payable = Payable::with('payments')->findOrFail($id);

        return view('kasir.payables.print_pdf', compact('payable'));
    }
}
