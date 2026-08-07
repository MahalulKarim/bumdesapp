<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    //
    public function index()
    {
        // Ambil data pertama, jika belum ada buat objek kosong
        $profile = Profile::first() ?? new Profile();
        $settings = \App\Models\Setting::all();
    
        // Kita buat array helper agar mudah dipanggil: $dataSetting[1] untuk id 1
        $dataSetting = $settings->pluck('value', 'id');
        // dd($setting);
        return view('admin.profiles.index', compact('profile', 'dataSetting'));
    }

    public function update(Request $request)
    {
        // Validasi input
        $request->validate([
            'instansi_name' => 'required|max:255',
            'description'   => 'nullable',
            'address'       => 'required',
            'phone'         => 'required|max:20',
            'logo' => 'image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);
        // 2. Ambil semua input kecuali logo (untuk data teks)
            $data = $request->except(['_token', '_method', 'logo']);

            // 3. Proses upload jika ada file baru
            // if ($request->hasFile('logo')) {
            //     $file = $request->file('logo');
            //     $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            //     $file->move(public_path('assets/logos'), $filename);
                
            //     // Simpan nama file ke array $data
            //     $data['logo'] = $filename;
            // }
            if ($request->hasFile('logo')) {
                $logo = $request->file('logo');
                
                // Bersihkan nama file dari spasi agar aman di URL
                $namaOriginal = str_replace(' ', '_', $logo->getClientOriginalName());
                $namelogo = time() . '_' . $namaOriginal;
                
                // Pindahkan file langsung ke folder public/logo_pegawai
                $logo->move(public_path('logo'), $namelogo);
                $data['logo']=$namelogo;
                
            }

            // --- PERBAIKANNYA DI SINI ---
            // Gunakan variabel $data, JANGAN pakai $request->except lagi
            Profile::updateOrCreate(
                ['id' => 1], 
                $data 
            );
        
        return back()->with('success', 'Profil instansi berhasil diperbarui!');
    }
    public function updateAccount(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'required',
            'password' => 'nullable|confirmed|min:6',
        ]);

        // Verifikasi password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak cocok.']);
        }

        // Update Email
        $user->email = $request->email;

        // Update Password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Akun berhasil diperbarui!');
    }
   
    public function posSetting(Request $request)
    {

        // dd($request);

        $request->validate([
            'stock_policy' => 'required|in:1,2,3',
            'pos_view' => 'required|in:1,2',
            'point_member' => 'required|numeric|min:0',
        ]);

        // Update berdasarkan ID
        Setting::find(1)->update(['value' => $request->stock_policy]);
        Setting::find(2)->update(['value' => $request->pos_view]);
        Setting::find(3)->update(['value' => $request->point_member]);

        return back()->with('success', 'Pengaturan POS berhasil diperbarui!');
    }
}
