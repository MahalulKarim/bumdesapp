<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Capital;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Shuchkin\SimpleXLSXGen;

class CapitalController extends Controller
{
    //
    public function index(Request $request)
    {
        // Menginisialisasi query data modal awal
        $query = Capital::with('user')->where('user_id',auth()->id());

        // Menerapkan filter range tanggal jika diinput oleh user
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        // Hitung total akumulasi modal sesuai dengan filter aktif atau keseluruhan
        $totalCapital = $query->sum('amount');

        // Ambil data dengan pagination (Sertakan parameter pencarian dalam link halaman)
        $capitals = $query->latest()->paginate(10)->withQueryString();

        return view('kasir..capitals.index', compact('capitals', 'totalCapital'));
    }
    public function store(Request $request)
    {
        $request->merge([
            'amount' => str_replace('.', '', $request->amount)
        ]);

        $request->validate([
            'source' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        // Auto-generate kode modal: MDL-YYYYMMDD-001
        $today = Carbon::now()->format('Ymd');
        $countToday = Capital::whereDate('created_at', Carbon::today())->count();
        $code = 'MDL-' . $today . '-' . str_pad($countToday + 1, 3, '0', STR_PAD_LEFT);

      

        Capital::create([
            'capital_code' => $code,
            'source' => $request->source,
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Modal awal berhasil ditambahkan ke kas ekuitas BUMDes!');
    }
    public function update(Request $request, $id)
    {
        $request->merge([
            'amount' => str_replace('.', '', $request->amount)
        ]);

        $request->validate([
            'source' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $capital = Capital::findOrFail($id);
        
        $capital->update([
            'source' => $request->source,
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
            // user_id opsional, bisa tetap user lama atau ditimpa id pengubah (auth()->id())
        ]);

        return redirect()->back()->with('success', 'Data pencatatan modal ' . $capital->capital_code . ' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $capital = Capital::findOrFail($id);
        $capital->delete();

        return redirect()->back()->with('success', 'Data pencatatan modal berhasil dihapus.');
    }


    public function exportExcel(Request $request) 
    {
        // 1. Tarik data sesuai filter tanggal aktif
        $query = Capital::with('user')->where('user_id',auth()->id());
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }
        $capitals = $query->latest()->get();
        $totalCapital = $query->sum('amount');

        // 2. Siapkan Array untuk baris-baris Excel (Sesuai cara kerja SimpleXLSXGen)
        $rows = [];

        // Judul Besar Laporan (Gabung kolom / Merge dilakukan otomatis atau via styling jika didukung)
        $rows[] = ['<bold><size=14>LAPORAN ALIRAN MASUK MODAL AWAL BUMDES TEGALSARI</size></bold>'];
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $rows[] = ['Periode: ' . date('d/m/Y', strtotime($request->start_date)) . ' s/d ' . date('d/m/Y', strtotime($request->end_date))];
        } else {
            $rows[] = ['Periode: Semua Data'];
        }
        
        $rows[] = []; // Baris kosong untuk space/jarak

        // 3. Header Tabel (Row ke-4) + Beri Background Dark Grey & Teks Putih Tebal
        $rows[] = [
            '<style bgcolor="#343a40" color="#ffffff"><bold>No</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Kode Registrasi</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Asal Sumber Modal</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Tanggal</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Jumlah Modal (Rp)</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Pencatat</bold></style>'
        ];
        // 4. Perulangan Data ke dalam baris Array
        foreach ($capitals as $index => $c) {
            $rows[] = [
                $index + 1,
                $c->capital_code,
                $c->source,
                date('d-m-Y', strtotime($c->date)),
                // SUNTIKKAN FORMAT NOMOR RUPIAH (INDONESIA STANDARD) DISINI BREE
                '<style format="#,##0">' . (float)$c->amount . '</style>', 
                $c->user->name ?? 'kasir.'
            ];
        }

        // 5. Baris Total Akumulasi di Paling Bawah
        $rows[] = [
            '<style bgcolor="#e9ecef"><bold>TOTAL AKUMULASI MODAL DASAR USAHA</bold></style>',
            '<style bgcolor="#e9ecef"></style>',
            '<style bgcolor="#e9ecef"></style>',
            '<style bgcolor="#e9ecef"></style>',
            // PASANG JUGA FORMAT RUPIAH DI BARIS TOTALNYA AGAR SERAGAM
            '<style bgcolor="#e9ecef" format="#,##0"><bold>' . (float)$totalCapital . '</bold></style>',
            '<style bgcolor="#e9ecef"></style>'
        ];

        // 6. Nama File Output .xlsx
        $fileName = 'Laporan_Modal_Awal_Bumdes_' . date('Ymd_His') . '.xlsx';

        // 7. Eksekusi Pembuatan & Auto Download menggunakan Engine SimpleXLSXGen
        SimpleXLSXGen::fromArray($rows)
            ->setDefaultFont('Arial')
            ->setDefaultFontSize(10)
            ->setColWidth(1, 6)   // Lebar Kolom No
            ->setColWidth(2, 20)  // Lebar Kolom Kode
            ->setColWidth(3, 30)  // Lebar Kolom Asal Sumber
            ->setColWidth(4, 15)  // Lebar Kolom Tanggal
            ->setColWidth(5, 20)  // Lebar Kolom Jumlah
            ->setColWidth(6, 18)  // Lebar Kolom Pencatat
            ->downloadAs($fileName);

        exit;
    }

    // 2. FUNGSI EXPORT PDF / VIEW PRINT (Persis pola Cetak Laporan Penjualan)
    public function exportPdf(Request $request)
    {
        $query = Capital::with('user')->where('user_id',auth()->id());
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }
        
        $capitals = $query->latest()->get();
        $totalCapital = $query->sum('amount');
        
        // Memanggil view khusus cetak tanpa layout sidebar/navbar kasir.
        return view('kasir..capitals.print_pdf', compact('capitals', 'totalCapital'));
    }
}
