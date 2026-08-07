<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\BiologicalAsset;
use App\Models\BiologicalAssetMutation;
use Illuminate\Support\Str;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Shuchkin\SimpleXLSXGen;

class BiologicalAssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */

   public function index(Request $request)
    {
       // 1. Tentukan default rentang tanggal (jika belum di-filter, defaultnya adalah 1 bulan terakhir)
        $tglMulai   = $request->get('tgl_mulai', date('Y-m-01')); // Awal bulan ini
        $tglSelesai = $request->get('tgl_selesai', date('Y-m-d')); // Hari ini

        // Query untuk daftar semua master batch asset di bagian atas
        $assets = BiologicalAsset::latest()->with('user')->where('user_id',auth()->id())->paginate(25);

        // 2. Logika pembuatan laporan akuntansi berdasarkan rentang tanggal
        $laporanBulanan = [];
        
        // Ambil aset yang dibeli sebelum atau sama dengan tanggal akhir filter
        $activeAssets = BiologicalAsset::where('purchase_date', '<=', $tglSelesai)->where('user_id',auth()->id())
                                        ->whereIn('status', ['aktif', 'habis'])
                                        ->get();

        foreach ($activeAssets as $asset) {
            $datePerolehan = \Carbon\Carbon::parse($asset->purchase_date);
            $dateFilterMulai = \Carbon\Carbon::parse($tglMulai);
            $dateFilterSelesai = \Carbon\Carbon::parse($tglSelesai);

            // Hitung masa manfaat yang terpakai hingga akhir rentang filter
            // Menggunakan diffInMonths + 1 agar bulan perolehan tetap dihitung penuh
            $bulanBerjalan = $datePerolehan->diffInMonths($dateFilterSelesai) + 1;

            if ($bulanBerjalan <= 0) continue;

            // Hitung beban penyusutan rutin bulanan
            if ($bulanBerjalan > $asset->estimated_life) {
                $bebanPenyusutanPeriodeIni = 0;
                $akumulasiPenyusutan = $asset->purchase_cost - $asset->salvage_value;
            } else {
                // Hitung berapa bulan aset ini menyusut DI DALAM RENTANG FILTER saja
                // Misal filter 3 bulan, maka penyusutan periode ini = penyusutan_per_bulan * 3
                $startSusu = $datePerolehan->max($dateFilterMulai);
                $jumlahBulanDiFilter = $startSusu->diffInMonths($dateFilterSelesai) + 1;
                
                if ($startSusu > $dateFilterSelesai) $jumlahBulanDiFilter = 0;

                $penyusutanPerBulan = $asset->depreciation_basis / $asset->estimated_life;
                $bebanPenyusutanPeriodeIni = $penyusutanPerBulan * $jumlahBulanDiFilter;
                $akumulasiPenyusutan = $penyusutanPerBulan * $bulanBerjalan;
            }

            // 3. Ambil total kerugian akibat kematian khusus yang terjadi di DALAM RENTANG TANGGAL filter
            $totalMortalitasPeriodeIni = $asset->mutations()
                ->where('type', 'mortalitas')
                ->whereBetween('mutation_date', [$tglMulai, $tglSelesai])
                ->sum('loss_value');

            // 4. Hitung Nilai Buku Akhir pada tanggal akhir filter
            $nilaiAsetSaatIni = $asset->cost_per_unit * $asset->current_quantity;
            $nilaiBukuAkhir   = $nilaiAsetSaatIni - $akumulasiPenyusutan;
            if ($nilaiBukuAkhir < 0) $nilaiBukuAkhir = 0;

            $laporanBulanan[] = [
                'batch_code' => $asset->batch_code,
                'name' => $asset->name,
                'sisa_stok' => $asset->current_quantity . ' ' . $asset->unit,
                'penyusutan' => round($bebanPenyusutanPeriodeIni),
                'mortalitas' => $totalMortalitasPeriodeIni,
                'nilai_buku' => round($nilaiBukuAkhir)
            ];
        }

        return view('kasir.biological_assets.index', compact('assets', 'laporanBulanan', 'tglMulai', 'tglSelesai'));
    }

    /**
     * Menyimpan Batch Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'initial_quantity' => 'required|numeric|min:0.0001',
            'unit' => 'required|string|max:50',
            'purchase_cost' => 'required|numeric|min:0',
            'salvage_value' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'estimated_life' => 'required|integer|min:1',
        ]);

        $batchCode = 'BATCH-' . now()->format('Ymd') . '-' . rand(1000, 9999);

        BiologicalAsset::create([
            'user_id'          => auth()->id() ?? 1,
            'batch_code'       => $batchCode,
            'name'             => $request->name,
            'initial_quantity' => $request->initial_quantity,
            'current_quantity' => $request->initial_quantity,
            'unit'             => strtolower($request->unit),
            'purchase_cost'    => $request->purchase_cost,
            'salvage_value'    => $request->salvage_value,
            'purchase_date'    => $request->purchase_date,
            'estimated_life'   => $request->estimated_life,
            'status'           => 'aktif',
        ]);

        return redirect()->back()->with('success', 'Batch aset biologis baru berhasil disimpan!');
    }

    /**
     * Mengubah Data Batch (Edit)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'purchase_cost' => 'required|numeric|min:0',
            'salvage_value' => 'required|numeric|min:0',
            'estimated_life' => 'required|integer|min:1',
            'status' => 'required|string',
        ]);

        $asset = BiologicalAsset::findOrFail($id);
        $asset->update($request->all());

        return redirect()->back()->with('success', 'Data batch berhasil diperbarui!');
    }

    /**
     * Menghapus Batch Aset
     */
    public function destroy($id)
    {
        $asset = BiologicalAsset::findOrFail($id);
        $asset->delete();

        return redirect()->back()->with('success', 'Batch aset berhasil dihapus dari sistem.');
    }

    /**
     * Mencatat Kematian / Mortalitas Aset Biologis
     */
    public function catatMortalitas(Request $request, $id)
    {
        $request->validate([
            'quantity_mati' => 'required|numeric|min:0.0001',
            'mutation_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $asset = BiologicalAsset::findOrFail($id);
        $jumlahMati = (float) $request->quantity_mati;

        if ($jumlahMati > $asset->current_quantity) {
            return redirect()->back()->with('error', "Gagal! Jumlah yang mati melebihi sisa stok aktual ({$asset->current_quantity} {$asset->unit}).");
        }

        $totalKerugian = round($asset->cost_per_unit * $jumlahMati);

        DB::transaction(function () use ($asset, $jumlahMati, $totalKerugian, $request) {
            $asset->decrement('current_quantity', $jumlahMati);

            BiologicalAssetMutation::create([
                'biological_asset_id' => $asset->id,
                'type'                => 'mortalitas',
                'quantity'            => $jumlahMati,
                'loss_value'          => $totalKerugian,
                'mutation_date'       => $request->mutation_date,
                'note'                => $request->note ?? 'Mortalitas aset biologis.',
            ]);

            if ($asset->fresh()->current_quantity <= 0) {
                $asset->update(['status' => 'habis']);
            }
        });

        return redirect()->back()->with('success', 'Data kematian berhasil dicatat & nilai buku diperbarui.');
    }

    public function exportExcel(Request $request)
{
    // 1. Tentukan rentang tanggal fleksibel dari request (jika kosong, gunakan default rentang bulan berjalan)
    $tglMulai   = $request->get('tgl_mulai', date('Y-m-01'));
    $tglSelesai = $request->get('tgl_selesai', date('Y-m-d'));
    $userId     = $request->get('user_id');

    // 2. Query data aset biologis yang aktif/habis pada periode rentang tanggal akhir filter
    $query = BiologicalAsset::with(['user', 'mutations'])
        ->where('purchase_date', '<=', $tglSelesai)
        ->whereIn('status', ['aktif', 'habis']);

    // Filter petugas (jika ada input filter)
    if ($userId) {
        $query->where('user_id', $userId);
    }

    $activeAssets = $query->get();

    // 3. Susun susunan header file Excel
    $rows = [
        ['<bold><size=14>LAPORAN AKUNTANSI & PENYUSUTAN ASET BIOLOGIS BUMDES BRAWI JAYA</size></bold>'],
        ["Periode Fleksibel: " . date('d/m/Y', strtotime($tglMulai)) . " s/d " . date('d/m/Y', strtotime($tglSelesai))],
        [],
        [
            '<style bgcolor="#212529" color="#ffffff"><bold>No</bold></style>',
            '<style bgcolor="#212529" color="#ffffff"><bold>Kode Batch</bold></style>',
            '<style bgcolor="#212529" color="#ffffff"><bold>Nama Komoditas</bold></style>',
            '<style bgcolor="#212529" color="#ffffff"><bold>Tanggal Tebar/Mulai</bold></style>',
            '<style bgcolor="#212529" color="#ffffff"><bold>Sisa Stok Aktual</bold></style>',
            '<style bgcolor="#212529" color="#ffffff" align="right"><bold>Penyusutan Rutin (Rp)</bold></style>',
            '<style bgcolor="#212529" color="#ffffff" align="right"><bold>Rugi Kematian (Rp)</bold></style>',
            '<style bgcolor="#212529" color="#ffffff" align="right"><bold>Nilai Buku Akhir (Rp)</bold></style>',
            '<style bgcolor="#212529" color="#ffffff"><bold>Petugas Kontrol</bold></style>'
        ]
    ];

    $totalPenyusutan = 0;
    $totalMortalitas = 0;
    $totalNilaiBuku  = 0;
    $index = 1;

    // 4. Lakukan looping kalkulasi desimal akuntansi
    foreach ($activeAssets as $asset) {
        $datePerolehan = \Carbon\Carbon::parse($asset->purchase_date);
        $dateFilterMulai = \Carbon\Carbon::parse($tglMulai);
        $dateFilterSelesai = \Carbon\Carbon::parse($tglSelesai);

        // Hitung masa manfaat yang terpakai hingga akhir rentang filter
        $bulanBerjalan = $datePerolehan->diffInMonths($dateFilterSelesai) + 1;

        if ($bulanBerjalan <= 0) continue;

        // Hitung beban penyusutan rutin berjalan
        if ($bulanBerjalan > $asset->estimated_life) {
            $bebanPenyusutanPeriodeIni = 0;
            $akumulasiPenyusutan = $asset->purchase_cost - $asset->salvage_value;
        } else {
            // Hitung berapa bulan aset ini menyusut DI DALAM RENTANG FILTER saja
            $startSusu = $datePerolehan->max($dateFilterMulai);
            $jumlahBulanDiFilter = $startSusu->diffInMonths($dateFilterSelesai) + 1;
            
            if ($startSusu > $dateFilterSelesai) $jumlahBulanDiFilter = 0;

            $penyusutanPerBulan = $asset->depreciation_basis / $asset->estimated_life;
            $bebanPenyusutanPeriodeIni = $penyusutanPerBulan * $jumlahBulanDiFilter;
            $akumulasiPenyusutan = $penyusutanPerBulan * $bulanBerjalan;
        }

        // Ambil total kerugian akibat kematian khusus yang terjadi di DALAM RENTANG TANGGAL filter
        $totalMortalitasPeriodeIni = $asset->mutations()
            ->where('type', 'mortalitas')
            ->whereBetween('mutation_date', [$tglMulai, $tglSelesai])
            ->sum('loss_value');

        // Hitung Nilai Buku Akhir pada tanggal akhir filter
        $nilaiAsetSaatIni = $asset->cost_per_unit * $asset->current_quantity;
        $nilaiBukuAkhir   = $nilaiAsetSaatIni - $akumulasiPenyusutan;
        if ($nilaiBukuAkhir < 0) $nilaiBukuAkhir = 0;

        // Bulatkan nilai nominal rupiah
        $penyusutanFix = round($bebanPenyusutanPeriodeIni);
        $nilaiBukuFix  = round($nilaiBukuAkhir);

        // Masukkan data baris ke dalam array excel
        $rows[] = [
            $index++,
            $asset->batch_code,
            $asset->name,
            date('d-m-Y', strtotime($asset->purchase_date)),
            $asset->current_quantity . ' ' . $asset->unit, // Output desimal aman ex: 3.5 ton
            '<style format="#,##0">' . (float)$penyusutanFix . '</style>',
            '<style format="#,##0">' . (float)$totalMortalitasPeriodeIni . '</style>',
            '<style format="#,##0">' . (float)$nilaiBukuFix . '</style>',
            $asset->user->name ?? 'Admin / Petugas'
        ];

        // Akumulasi total bawah tabel
        $totalPenyusutan += $penyusutanFix;
        $totalMortalitas += $totalMortalitasPeriodeIni;
        $totalNilaiBuku  += $nilaiBukuFix;
    }

    // 5. Tambahkan baris total akumulasi keseluruhan di bagian paling bawah
    $rows[] = [
        '<bold>TOTAL</bold>', '', '', '', '',
        '<style format="#,##0"><bold>' . (float)$totalPenyusutan . '</bold></style>',
        '<style format="#,##0"><bold>' . (float)$totalMortalitas . '</bold></style>',
        '<style format="#,##0"><bold>' . (float)$totalNilaiBuku . '</bold></style>',
        ''
    ];

    // 6. Jalankan fungsi download menggunakan SimpleXLSXGen dengan auto-width kolom tertentu
    SimpleXLSXGen::fromArray($rows)
        ->setColWidth(1, 18) // Lebar kolom Kode Batch
        ->setColWidth(2, 35) // Lebar kolom Nama Komoditas
        ->setColWidth(4, 20) // Lebar kolom Sisa Stok Aktual
        ->setColWidth(5, 22) // Lebar kolom Penyusutan
        ->setColWidth(6, 22) // Lebar kolom Mortalitas
        ->setColWidth(7, 22) // Lebar kolom Nilai Buku
        ->downloadAs('Laporan_Akuntansi_Biologis_' . date('Ymd_His') . '.xlsx');
        
    exit;
}
     public function exportExcels($id)

        {
        $asset = BiologicalAsset::with([
        'user',
        'prices',
        'mutations.user'
    ])->findOrFail($id);

    $events = collect();

    /*
    |--------------------------------------------------------------------------
    | Asset Awal
    |--------------------------------------------------------------------------
    */
    $events->push([
        'created_at' => $asset->created_at,
        'type' => 'asset_awal',
        'tanggal' => $asset->tanggal_masuk,
        'jumlah' => $asset->jumlah_awal,
        'harga' => $asset->harga_satuan,
        'keterangan' => $asset->keterangan,
        'user' => $asset->user?->name,
    ]);

    /*
    |--------------------------------------------------------------------------
    | Mutasi
    |--------------------------------------------------------------------------
    */
    foreach ($asset->mutations as $mutation) {

        $events->push([
            'created_at' => $mutation->created_at,
            'type' => 'mutasi',
            'tanggal' => $mutation->tanggal,
            'jenis' => $mutation->jenis,
            'jumlah' => $mutation->jumlah,
            'keterangan' => $mutation->keterangan,
            'user' => $mutation->user?->name,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Perubahan Harga
    |--------------------------------------------------------------------------
    */
    foreach ($asset->prices as $price) {

        $events->push([
            'created_at' => $price->created_at,
            'type' => 'harga',
            'tanggal' => $price->tanggal,
            'harga' => $price->harga_satuan,
            'keterangan' => $price->keterangan,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Urutkan berdasarkan waktu input
    |--------------------------------------------------------------------------
    */
    $events = $events
        ->sortBy('created_at')
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Bangun histori dengan harga aktif
    |--------------------------------------------------------------------------
    */
    $hargaAktif = $asset->harga_satuan;

    $histories = collect();

    foreach ($events as $event) {

        /*
        |--------------------------------------------------------------------------
        | Jika event perubahan harga
        |--------------------------------------------------------------------------
        */
        if ($event['type'] === 'harga') {

            $hargaAktif = $event['harga'];

            continue;
        }

        /*
        |--------------------------------------------------------------------------
        | Asset Awal
        |--------------------------------------------------------------------------
        */
        if ($event['type'] === 'asset_awal') {

            $histories->push([
                'tanggal' => $event['tanggal'],
                'jenis' => 'Asset Awal',
                'jumlah' => $event['jumlah'],
                'harga' => $hargaAktif,
                'keterangan' => $event['keterangan'],
                'user' => $event['user'],
            ]);

            continue;
        }

        /*
        |--------------------------------------------------------------------------
        | Mutasi
        |--------------------------------------------------------------------------
        */
        if ($event['type'] === 'mutasi') {

            $histories->push([
                'tanggal' => $event['tanggal'],
                'jenis' => ucfirst($event['jenis']),
                'jumlah' => $event['jumlah'],
                'harga' => $hargaAktif,
                'keterangan' => $event['keterangan'],
                'user' => $event['user'],
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Cek hasil
    |--------------------------------------------------------------------------
    */
    dd($histories->toArray());

    // Untuk cek hasilnya


            
           




            $rows = [
                ['<bold><size=14>LAPORAN RIWAYAT MUTASI ASET BIOLIGIS BUMDES BRAWI JAYA</size></bold>'],
                ['KODE | NAMA ASSET : '.$asset->nama_asset.' | '.$asset->nama_asset],
                [],
                [
                
                    '<style bgcolor="#343a40" color="#ffffff"><bold>No</bold></style>',
                    '<style bgcolor="#343a40" color="#ffffff"><bold>Tanggal Catat</bold></style>',
                    '<style bgcolor="#343a40" color="#ffffff"><bold>Jenis</bold></style>',
                    '<style bgcolor="#343a40" color="#ffffff"><bold>Jumlah</bold></style>',
                    '<style bgcolor="#343a40" color="#ffffff"><bold>Harga (Rp)</bold></style>',
                    '<style bgcolor="#343a40" color="#ffffff"><bold>Keterangan</bold></style>',
                    '<style bgcolor="#343a40" color="#ffffff"><bold>Oleh</bold></style>',
                    '<style bgcolor="#343a40" color="#ffffff" align="right"><bold>Nilai Nominal (Rp)</bold></style>'
                ]
            ];


                foreach ($histories as $history) {

        dump([
            
            'tanggal' => $history['tanggal'],
            'jenis' => $history['jenis'],
            'jumlah' => $history['jumlah'],
            'harga' => $history['harga'],
            'keterangan' => $history['keterangan'],
            'user' => $history['user'],
        ]);
    }

    dd('Selesai',$asset->nama_asset);


            $total = 0;
            foreach ($histories as $index => $item) {
                $rows[] = [
                    $index + 1,
                    date('d-m-Y', strtotime($item['tanggal'])),
                    $item['jenis'],
                    $item['jumlah'],
                    $item['harga'],
                    $item['keterangan'] ?? '-',
                    $item['user'] ?? 'Admin',
                    '<style format="#,##0">' . (float)$item['harga'] * $item['jumlah'] . '</style>'
                ];
                $total += ($item['jumlah']*$item['harga']);
            }
            $rows[] = ['','','','','', '', '', '<bold>TOTAL RIWAYAT ASET BIOLOGIS</bold>', '<style format="#,##0"><bold>' . (float)$total . '</bold></style>'];

            SimpleXLSXGen::fromArray($rows)->setColWidth(3, 40)->setColWidth(4, 30)->setColWidth(6, 25)->downloadAs('Laporan_Aset_Biologis_Mutasi' . date('Ymd_His') . '.xlsx');
            exit;
        }
     public function exportPdf(Request $request)
        {
            
            $startDate = $request->start_date;
            $endDate = $request->end_date;
            $userId = $request->user_id;

            $query = BiologicalAsset::with([
                'user',
                'prices',
                'mutations' => function ($q) {
                    $q->latest('tanggal');
                }
            ]);

            // Filter tanggal masuk
            if ($startDate) {
                $query->whereDate(
                    'tanggal_masuk',
                    '>=',
                    $startDate
                );
            }

            if ($endDate) {
                $query->whereDate(
                    'tanggal_masuk',
                    '<=',
                    $endDate
                );
            }

            // Filter petugas
            if ($userId) {
                $query->where(
                    'user_id',
                    $userId
                );
            }

            $assets = $query
            ->get();

            return view('kasir.kasir.biological_assets.print_pdf', compact('assets', 'startDate', 'endDate'));
        }
}
