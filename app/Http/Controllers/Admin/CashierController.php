<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CashierController extends Controller
{
    //
    public function index(Request $request)
    {
        // Ambil keyword dari request
        $search = $request->search;

        // Query kasir dengan filter pencarian
        $cashiers = User::role('kasir')
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->get();

           $menus = Menu::orderBy('grouping')
            ->orderBy('sort_order')
            ->get();
        return view('admin.cashiers.index', compact('cashiers','menus'));
    }

    public function create()
    {
        return view('admin.cashiers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        // Buat User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Langsung tetapkan role kasir menggunakan Spatie
        $user->assignRole('kasir');
        $user->menus()->sync($request->menus ?? []);

        return redirect()->route('admin.cashiers.index')->with('success', 'Kasir berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $cashier = User::findOrFail($id);
        return view('admin.cashiers.edit', compact('cashier'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->menus()->sync(
                $request->menus ?? []
            );
        return redirect()->route('admin.cashiers.index')->with('success', 'Data Kasir diupdate!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.cashiers.index')->with('success', 'Kasir dihapus!');
    }
}
