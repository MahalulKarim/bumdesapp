<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BiologicalAsset;
use App\Models\BiologicalAssetMutation;
use App\Models\BiologicalAssetPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BiologicalAssetMutationController extends Controller
{
    //
    public function store(Request $request)
    {
            $request->validate([
                'biological_asset_id' => 'required|exists:biological_assets,id',
                'tanggal' => 'required|date',
                'jenis' => 'required|in:masuk,keluar,penyesuaian',
                'jumlah' => 'required|numeric|min:0.01',
                'harga_satuan' => 'nullable|numeric|min:0',
            ]);

            $asset = BiologicalAsset::findOrFail(
                $request->biological_asset_id
            );

            // Cek stok jika keluar
            if ($request->jenis == 'keluar') {

                if ($request->jumlah > $asset->jumlah_saat_ini) {

                    return back()
                        ->withErrors([
                            'jumlah' =>
                            'Jumlah keluar melebihi stok saat ini (' .
                            number_format($asset->jumlah_saat_ini, 2) .
                            ' ' . $asset->satuan . ')'
                        ])
                        ->withInput();
                }
            }

            DB::transaction(function () use ($request, $asset) {

                // Simpan mutasi
                BiologicalAssetMutation::create([
                    'biological_asset_id' => $request->biological_asset_id,
                    'user_id' => auth()->id(),
                    'tanggal' => $request->tanggal,
                    'jenis' => $request->jenis,
                    'jumlah' => $request->jumlah,
                    'keterangan' => $request->keterangan,
                ]);

                // Jika mutasi masuk dan harga diisi
                if (
                    $request->jenis === 'masuk' &&
                    $request->filled('harga_satuan')
                ) {

                    BiologicalAssetPrice::create([
                        'biological_asset_id' => $asset->id,
                        'tanggal' => $request->tanggal,
                        'harga_satuan' => $request->harga_satuan,
                        'keterangan' => 'Perubahan harga dari mutasi masuk',
                    ]);
                }
            });

            return back()->with(
                'success',
                'Mutasi berhasil ditambahkan.'
            );
    }
    public function destroy($id)
    {
        $riwayatAsset = BiologicalAssetMutation::findOrFail($id);
        $riwayatHarga = BiologicalAssetPrice::where('created_at',$riwayatAsset->created_at);
        $riwayatAsset->delete();
        $riwayatHarga->delete();

        return back()->with(
            'success',
            'Mutasi berhasil dihapus.'
        );
    }
}
