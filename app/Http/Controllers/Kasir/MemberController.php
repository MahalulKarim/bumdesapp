<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MemberController extends Controller
{
    //
    public function index(Request $request)
    {
        // Mengambil keyword dari input pencarian
        $search = $request->search;

        $members = Member::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('member_code', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10); // Menampilkan 10 data per halaman

        return view('kasir.members.index', compact('members', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

         // 2. Generate Kode Member Otomatis (Contoh: MBR-202605-0001)
            $dateCode = now()->format('Ym'); // Mengambil Tahun dan Bulan saat ini
            
            // Cari member terakhir yang didaftarkan pada bulan ini
            $lastMember = Member::where('member_code', 'like', "MBR-{$dateCode}-%")
                                ->latest()
                                ->first();
            
            $nextNumber = 1;
            if ($lastMember) {
                // Mengambil 4 digit angka terakhir dari kode member sebelumnya, lalu ditambah 1
                $lastNumber = (int) substr($lastMember->member_code, -4);
                $nextNumber = $lastNumber + 1;
            }
            
            // Satukan format kodenya dengan padding 4 digit (0001, 0002, dst)
            $memberCode = 'MBR-' . $dateCode . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        Member::create([
            'member_code' => $memberCode,
            'name' => $request->name,
            'phone' => $request->phone,
            'points' => 0,
        ]);

        return redirect()->route('kasir.members.index')->with('success', 'Member berhasil ditambah!');
    }

    public function update(Request $request, Member $member)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $member->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return redirect()->route('kasir.members.index')->with('success', 'Member berhasil diupdate!');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('kasir.members.index')->with('success', 'Member berhasil dihapus!');
    }

    public function printCard(Request $request, $id)
    {
        // Mengambil data member berdasarkan ID
        $member = Member::findOrFail($id);

        // Mengirim data ke view
        return view('kasir.members.print_pdf', compact('member'));
    }

    public function storeFromPOS(Request $request)
    {
        // 1. Validasi Input Data
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            // 2. Generate Kode Member Otomatis (Contoh: MBR-202605-0001)
            $dateCode = now()->format('Ym'); // Mengambil Tahun dan Bulan saat ini
            
            // Cari member terakhir yang didaftarkan pada bulan ini
            $lastMember = Member::where('member_code', 'like', "MBR-{$dateCode}-%")
                                ->latest()
                                ->first();
            
            $nextNumber = 1;
            if ($lastMember) {
                // Mengambil 4 digit angka terakhir dari kode member sebelumnya, lalu ditambah 1
                $lastNumber = (int) substr($lastMember->member_code, -4);
                $nextNumber = $lastNumber + 1;
            }
            
            // Satukan format kodenya dengan padding 4 digit (0001, 0002, dst)
            $memberCode = 'MBR-' . $dateCode . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // 3. Simpan ke Database
            $member = Member::create([
                'member_code' => $memberCode,
                'name'        => strip_tags($request->name),
                'phone'       => $request->phone,
                'points'      => 0 // Default awal poin adalah 0
            ]);

            // 4. Kembalikan respons sukses berupa JSON untuk dibaca jQuery
            return response()->json([
                'success' => true,
                'message' => 'Member berhasil didaftarkan!',
                'data'    => $member
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan ke database: ' . $e->getMessage()
            ], 500);
        }
    }
}
