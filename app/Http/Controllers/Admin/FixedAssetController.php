<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FixedAsset;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Shuchkin\SimpleXLSXGen;

class FixedAssetController extends Controller
{
    //
    public function index(Request $request)
    {
        // 1. Tangkap parameter filter (Default ke awal bulan ini s/d hari ini jika kosong untuk efisiensi laporan)
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate   = $request->get('end_date', date('Y-m-d'));
        $userId    = $request->user_id;

        $query = FixedAsset::with('user');

        // Filter Petugas jika dipilih
        if ($request->filled('user_id')) {
            $query->where('user_id', $userId);
        }

        // Ambil data aset tetap yang dibeli sebelum atau sama dengan tanggal akhir filter
        // Aset yang dibeli setelah endDate tidak dimasukkan karena belum ada di periode laporan ini
        $query->where('purchase_date', '<=', $endDate);

        // Menggunakan paginate sesuai kode awal Anda
        $assetsPaginated = $query->orderBy('purchase_date', 'desc')->paginate(10)->withQueryString();
        $users = User::orderBy('name', 'asc')->get();

        // 2. Logika Hitung Penyusutan Dinamis untuk setiap item di halaman aktif (Pagination)
        // Kita gunakan ->through() agar data pagination bawaan Laravel tidak rusak/pecah
        $assets = $assetsPaginated->through(function ($asset) use ($startDate, $endDate) {
            $datePerolehan = Carbon::parse($asset->purchase_date);
            $dateFilterMulai = Carbon::parse($startDate);
            $dateFilterSelesai = Carbon::parse($endDate);

            // Tentukan masa manfaat (fallback ke 48 bulan jika kolom estimated_life kosong di DB)
            $estimatedLife = $asset->estimated_life ?? 48;

            // Perhitungan total bulan berjalan dari tanggal beli sampai batas akhir filter tanggal
            $totalBulanBerjalan = $datePerolehan->diffInMonths($dateFilterSelesai) + 1;

            $depreciationPerMonth = $asset->purchase_cost / $estimatedLife;

            // Jika umur aset sudah melewati masa manfaatnya (Aset Habis Susut)
            if ($totalBulanBerjalan > $estimatedLife) {
                $penyusutanPeriodeIni = 0;
                $nilaiBuku = 0;
            } else {
                // Hitung berapa bulan aset ini menyusut khusus DI DALAM rentang filter tanggal saja
                $startSusu = $datePerolehan->max($dateFilterMulai);
                $jumlahBulanDiFilter = $startSusu->diffInMonths($dateFilterSelesai) + 1;
                
                if ($startSusu > $dateFilterSelesai) {
                    $jumlahBulanDiFilter = 0;
                }

                $penyusutanPeriodeIni = $depreciationPerMonth * $jumlahBulanDiFilter;
                $nilaiBuku = $asset->purchase_cost - ($depreciationPerMonth * $totalBulanBerjalan);
            }

            // Tempelkan hasil perhitungan ke objek asset sebagai atribut dinamis
            $asset->penyusutan_periode_ini = round($penyusutanPeriodeIni);
            $asset->nilai_buku_akhir = round($nilaiBuku < 0 ? 0 : $nilaiBuku);

            return $asset;
        });

        return view('admin.fixed_assets.index', compact('assets', 'users', 'startDate', 'endDate', 'userId'));
    }
    

    public function store(Request $request)
    {
        $request->merge(['purchase_cost' => str_replace('.', '', $request->purchase_cost)]);
        $request->validate([
            'name' => 'required|string|max:255',
            'purchase_cost' => 'required|numeric|min:1',
            'purchase_date' => 'required|date',
            'description' => 'nullable|string',
            'estimated_life' => 'required|min:1',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        FixedAsset::create($data);
        return redirect()->back()->with('success', 'Aset tetap berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->merge(['purchase_cost' => str_replace('.', '', $request->purchase_cost)]);
        $request->validate([
            'name' => 'required|string|max:255',
            'purchase_cost' => 'required|numeric|min:1',
            'estimated_life' => 'required:min:1',
            'purchase_date' => 'required|date',
            
            'description' => 'nullable|string',
        ]);

        $asset = FixedAsset::findOrFail($id);
        $asset->update($request->all());
        return redirect()->back()->with('success', 'Aset tetap berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $asset = FixedAsset::findOrFail($id);
        $asset->delete();
        return redirect()->back()->with('success', 'Aset tetap berhasil dihapus!');
    }

    public function exportExcel(Request $request)
    {
        $query = FixedAsset::with('user');
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('purchase_date', [$request->start_date, $request->end_date]);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        $data = $query->orderBy('purchase_date', 'desc')->get();

        $rows = [
            ['<bold><size=14>LAPORAN DAFTAR ASET TETAP BUMDES BRAWI JAYA</size></bold>'],
            [$request->filled('start_date') ? "Periode Pembelian: " . date('d/m/Y', strtotime($request->start_date)) . " s/d " . date('d/m/Y', strtotime($request->end_date)) : 'Periode: Semua Data Aset'],
            [],
            [
                '<style bgcolor="#343a40" color="#ffffff"><bold>No</bold></style>',
                '<style bgcolor="#343a40" color="#ffffff"><bold>Tanggal Beli</bold></style>',
                '<style bgcolor="#343a40" color="#ffffff"><bold>Nama Aset Tetap</bold></style>',
                '<style bgcolor="#343a40" color="#ffffff"><bold>Estimasi Pemakaian</bold></style>',
                '<style bgcolor="#343a40" color="#ffffff"><bold>Keterangan</bold></style>',
                '<style bgcolor="#343a40" color="#ffffff"><bold>Oleh</bold></style>',
                '<style bgcolor="#343a40" color="#ffffff" align="right"><bold>Harga Perolehan (Rp)</bold></style>'
            ]
        ];

        $total = 0;
        foreach ($data as $index => $item) {
            $rows[] = [
                $index + 1,
                date('d-m-Y', strtotime($item->purchase_date)),
                $item->name,
                $item->estimated_life,
                $item->description ?? '-',
                $item->user->name ?? 'Sistem',
                '<style format="#,##0">' . (float)$item->purchase_cost . '</style>'
            ];
            $total += $item->purchase_cost;
        }
        $rows[] = ['', '', '', '', '<bold>TOTAL ASET TETAP</bold>', '<style format="#,##0"><bold>' . (float)$total . '</bold></style>'];

        SimpleXLSXGen::fromArray($rows)->setColWidth(3, 40)->setColWidth(4, 30)->setColWidth(6, 25)->downloadAs('Laporan_Aset_Tetap_' . date('Ymd_His') . '.xlsx');
        exit;
    }

    public function exportPdf(Request $request)
    {
        $query = FixedAsset::with('user');
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('purchase_date', [$request->start_date, $request->end_date]);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        $assets = $query->orderBy('purchase_date', 'desc')->get();
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        return view('admin.fixed_assets.print_pdf', compact('assets', 'startDate', 'endDate'));
    }
}
