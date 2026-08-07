<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    //
    public function update(Request $request)
    {

        dd($request->stock_policy);
    
        Setting::where('key', 'stock_policy')->update([
            'value' => $request->stock_policy
        ]);
        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
