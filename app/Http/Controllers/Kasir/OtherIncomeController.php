<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\OtherIncome;
use App\Models\User;
use Illuminate\Http\Request;
use Shuchkin\SimpleXLSXGen;

class OtherIncomeController extends Controller
{
    //
    public function index(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $userId = $request->user_id; // <-- Ambil request user_id

        $query = OtherIncome::with('user')->where('user_id',auth()->id());

        // Filter Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$startDate, $endDate]);
        }

        // Filter User (Baru)
        if ($request->filled('user_id')) {
            $query->where('user_id', $userId);
        }

        $incomes = $query->orderBy('date', 'desc')->paginate(10)->withQueryString();
        
        // Ambil semua user untuk pilihan dropdown di View
        $users = User::orderBy('name', 'asc')->get();

        return view('kasir.other_incomes.index', compact('incomes', 'users', 'startDate', 'endDate', 'userId'));
    }

    public function store(Request $request)
    {
        $request->merge(['amount' => str_replace('.', '', $request->amount)]);

        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        // Ambil semua request, lalu paksa isi user_id dengan ID user yang login saat ini
        $data = $request->all();
        $data['user_id'] = auth()->id(); 

        OtherIncome::create($data);
        return redirect()->back()->with('success', 'Pemasukan lain berhasil ditambahkan!');
    }
    public function update(Request $request, $id)
    {
        $request->merge(['amount' => str_replace('.', '', $request->amount)]);

        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $income = OtherIncome::findOrFail($id);
        $income->update($request->all());
        return redirect()->back()->with('success', 'Pemasukan lain berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $income = OtherIncome::findOrFail($id);
        $income->delete();
        return redirect()->back()->with('success', 'Pemasukan lain berhasil dihapus!');
    }
    public function exportExcel(Request $request)
    {
        $query = OtherIncome::with('user')->where('user_id',auth()->id());
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        $data = $query->orderBy('date', 'desc')->get();

        $rows = [];
        $rows[] = ['<bold><size=14>LAPORAN PEMASUKAN LAIN-LAIN BUMDES TEGALSARI</size></bold>'];
        $rows[] = [$request->filled('start_date') ? "Periode: " . date('d/m/Y', strtotime($request->start_date)) . " s/d " . date('d/m/Y', strtotime($request->end_date)) : 'Periode: Semua Data'];
        $rows[] = [];

        $rows[] = [
            '<style bgcolor="#343a40" color="#ffffff"><bold>No</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Tanggal</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Sumber Pemasukan</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Keterangan</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Oleh</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff" align="right"><bold>Nominal (Rp)</bold></style>'
        ];

        $total = 0;
        foreach ($data as $index => $item) {
            $rows[] = [
                $index + 1,
                date('d-m-Y', strtotime($item->date)),
                $item->title,
                $item->description ?? '-',
                $item->user->name ?? 'Sistem',
                '<style format="#,##0">' . (float)$item->amount . '</style>'
            ];
            $total += $item->amount;
        }

        $rows[] = ['', '', '', '', '<bold>TOTAL PEMASUKAN</bold>', '<style format="#,##0"><bold>' . (float)$total . '</bold></style>'];

        SimpleXLSXGen::fromArray($rows)->setColWidth(3, 40)->setColWidth(4, 30)->setColWidth(6, 20)->downloadAs('Laporan_Pemasukan_Lain_' . date('Ymd_His') . '.xlsx');
        exit;
    }

    public function exportPdf(Request $request)
    {
        $query = OtherIncome::with('user')->where('user_id',auth()->id());
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        $incomes = $query->orderBy('date', 'desc')->get();
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        return view('kasir.other_incomes.print_pdf', compact('incomes', 'startDate', 'endDate'));
    }
}
