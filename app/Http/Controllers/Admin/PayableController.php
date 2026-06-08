<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayableController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Payable::with('payments');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('supplier_name', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payables = $query->latest()->paginate(10);
        return view('admin.payables.index', compact('payables'));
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

        return view('admin.payables.print_pdf', compact('payable'));
    }
}
