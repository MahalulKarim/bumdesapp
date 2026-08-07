<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\ThirdPartyDebt;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Writer\Pdf;
use Shuchkin\SimpleXLSXGen;

class ThirdPartyDebtController extends Controller
{
    //
    public function index(Request $request)
{
    // KUNCI PERBAIKAN: Gunakan user_id dan hapus method ->query() di ekornya
    $query = ThirdPartyDebt::where('user_id', auth()->id());

    // Filter berdasarkan Nama Pemberi Pinjaman (Lender)
    if ($request->filled('search')) {
        $query->where('lender_name', 'like', '%' . $request->search . '%');
    }

    // Filter berdasarkan Status Utang Pihak Ketiga
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Load relasi cicilan (installments), urutkan dari yang terbaru, lalu bagi per 10 data
    $debts = $query->with('installments')->latest()->paginate(10);

    return view('kasir.debts.index', compact('debts'));
}

    public function store(Request $request)
    {
        $request->validate([
            'lender_name' => 'required|string|max:255',
            'amount'      => 'required|string', // Kita tangkap string dulu karena ada format Rupiah titik/koma
            'date'        => 'required|date',
            'due_date'    => 'nullable|date|after_or_equal:date',
            'description' => 'nullable|string',
        ]);

        // Bersihkan format Rupiah (hilangkan titik) sebelum disimpan ke database murni berupa angka/numeric
        $cleanAmount = (int) preg_replace('/[^0-9]/', '', $request->amount);

        ThirdPartyDebt::create([
            'user_id'     => auth()->id(), // 🔥 SOLUSI EROR: Masukkan ID admin yang sedang login!
            'creditor_name' => $request->lender_name,
            'amount'      => $cleanAmount,
            'date'        => $request->date,
            'due_date'    => $request->due_date,
            'status'      => 'Belum Lunas',
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Catatan utang baru berhasil ditambahkan!');
    }

    public function update(Request $request, ThirdPartyDebt $debt)
    {
        $request->validate([
            'lender_name' => 'required|string|max:255',
            'amount'      => 'required|string',
            'date'        => 'required|date',
            'due_date'    => 'nullable|date|after_or_equal:date',
            'status'      => 'required|in:Belum Lunas,Lunas',
            'description' => 'nullable|string',
        ]);

        $cleanAmount = (int) preg_replace('/[^0-9]/', '', $request->amount);

        $debt->update([
            'creditor_name' => $request->lender_name,
            'amount'      => $cleanAmount,
            'date'        => $request->date,
            'due_date'    => $request->due_date,
            'status'      => $request->status,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Data utang berhasil diperbarui!');
    }

    public function destroy($id) // 💡 Tangkap id murninya saja, bree!
{
    // Cari datanya secara manual ke database
    $debt = ThirdPartyDebt::findOrFail($id);

    // dd($debt); // <--- Buka ini untuk memastikan datanya sekarang sudah dapet 100%

    // Eksekusi hapus
    $debt->delete();

    return redirect()->back()->with('success', 'Data utang berhasil dihapus!');
}
    // ==================== FEATURE: EXPORT EXCEL ====================
    public function exportExcel(Request $request)
    {
        $query = ThirdPartyDebt::query();
         if ($request->filled('search')) $query->where('creditor_name', 'like', '%' . $request->search . '%');
        if ($request->filled('status')) $query->where('status', $request->status);
        $debts = $query->latest()->get();

        $rows = [];
        $rows[] = ['<bold><size=14>DAFTAR UTANG PIHAK KETIGA BUMDES TEGALSARI</size></bold>'];
        $rows[] = ['Unduh Tanggal: ' . date('d/m/Y H:i')];
        $rows[] = [];

        $rows[] = [
            '<style bgcolor="#343a40" color="#ffffff"><bold>No</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Pemberi Pinjaman</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff" align="right"><bold>Nominal Utang (Rp)</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Tanggal Pinjam</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Jatuh Tempo</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff" align="center"><bold>Status</bold></style>',
            '<style bgcolor="#343a40" color="#ffffff"><bold>Keterangan</bold></style>'
        ];

        foreach($debts as $idx => $item) {
            $rows[] = [
                $idx + 1,
               

                // Ganti saat looping baris excel:
                $item->creditor_name, // menggantikan $item->lender_name
                '<style format="#,##0">' . (float)$item->amount . '</style>',
                date('d/m/Y', strtotime($item->date)),
                $item->due_date ? date('d/m/Y', strtotime($item->due_date)) : '-',
                $item->status,
                $item->description ?? '-'
            ];
        }

        $fileName = 'Laporan_Utang_Pihak_Ketiga_' . date('Ymd_His') . '.xlsx';
        SimpleXLSXGen::fromArray($rows)->setColWidth(2, 30)->setColWidth(3, 20)->downloadAs($fileName);
        exit;
    }

    // ==================== FEATURE: EXPORT PDF ====================
    public function exportPdf(Request $request)
    {
        $query = ThirdPartyDebt::query();
        if ($request->filled('search')) $query->where('creditor_name', 'like', '%' . $request->search . '%');
        if ($request->filled('status')) $query->where('status', $request->status);
        $debts = $query->latest()->get();

        // Menggunakan standard Blade View untuk PDF, silakan buat file 'kasir.debts.print_pdf' nanti jika diperlukan
        $pdf = Pdf::loadView('kasir.debts.print_pdf', compact('debts'))->setPaper('a4', 'landscape');
        return $pdf->download('Laporan_Utang_Pihak_Ketiga_' . date('Ymd_His') . '.pdf');
    }
}
