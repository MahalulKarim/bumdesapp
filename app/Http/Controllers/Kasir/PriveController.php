<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Prive;
use Illuminate\Http\Request;
use Shuchkin\SimpleXLSXGen;

class PriveController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Prive::with('user')->where('user_id',auth()->id());

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $totalPrive = $query->sum('amount');
        $prives = $query->latest()->paginate(10)->withQueryString();

        return view('kasir.prives.index', compact('prives', 'totalPrive'));
    }

    public function store(Request $request)
    {
        $request->merge(['amount' => str_replace('.', '', $request->amount)]);

        $request->validate([
            'destination' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        // Generate Kode Otomatis: PRV-YYYYMMDD-RANDOM
        $priveCode = 'PRV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        Prive::create([
            'prive_code' => $priveCode,
            'destination' => $request->destination,
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Penarikan prive baru berhasil dicatat!');
    }

    public function update(Request $request, $id)
    {

        $request->merge(['amount' => str_replace('.', '', $request->amount)]);

        $request->validate([
            'destination' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $prive = Prive::findOrFail($id);
        $prive->update([
            'destination' => $request->destination,
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Catatan Prive ' . $prive->prive_code . ' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $prive = Prive::findOrFail($id);
        $prive->delete();

        return redirect()->back()->with('success', 'Data penarikan prive berhasil dihapus!');
    }

    public function exportExcel(Request $request) 
    {
        $query = Prive::with('user')->where('user_id',auth()->id());
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }
        $prives = $query->latest()->get();
        $totalPrive = $query->sum('amount');

        $rows = [];
        $rows[] = ['<bold><size=14>LAPORAN PENARIKAN MODAL (PRIVE) BUMDES TEGALSARI</size></bold>'];
        $rows[] = [$request->filled('start_date') ? 'Periode: ' . date('d/m/Y', strtotime($request->start_date)) . ' s/d ' . date('d/m/Y', strtotime($request->end_date)) : 'Periode: Semua Data'];
        $rows[] = []; 

        $rows[] = [
            '<style bgcolor="#343a40" color="#ffffff"><bold>No</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Kode Prive</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Keperluan / Penarik</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Tanggal</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Nominal Prive (Rp)</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Pencatat</bold></style>'
        ];

        foreach ($prives as $index => $p) {
            $rows[] = [
                $index + 1,
                $p->prive_code,
                $p->destination,
                date('d-m-Y', strtotime($p->date)),
                '<style format="#,##0">' . (float)$p->amount . '</style>', 
                $p->user->name ?? 'Admin'
            ];
        }

        $rows[] = [
            '<style bgcolor="#e9ecef"><bold>TOTAL AKUMULASI PENARIKAN PRIVE</bold></style>',
            '<style bgcolor="#e9ecef"></style>',
            '<style bgcolor="#e9ecef"></style>',
            '<style bgcolor="#e9ecef"></style>',
            '<style bgcolor="#e9ecef" format="#,##0"><bold>' . (float)$totalPrive . '</bold></style>',
            '<style bgcolor="#e9ecef"></style>'
        ];

        $fileName = 'Laporan_Prive_Bumdes_' . date('Ymd_His') . '.xlsx';

        SimpleXLSXGen::fromArray($rows)
            ->setDefaultFont('Arial')
            ->setDefaultFontSize(10)
            ->setColWidth(1, 6)->setColWidth(2, 20)->setColWidth(3, 30)->setColWidth(4, 15)->setColWidth(5, 20)->setColWidth(6, 18)
            ->downloadAs($fileName);
        exit;
    }

    public function exportPdf(Request $request)
    {
        $query = Prive::with('user')->where('user_id',auth()->id());
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }
        $prives = $query->latest()->get();
        $totalPrive = $query->sum('amount');
        
        return view('kasir.prives.print_pdf', compact('prives', 'totalPrive'));
    }
}
