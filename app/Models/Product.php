<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = [
        'category_id', 
        'name', 
        'unit', 
        'sku', 
        'product_source',
        'product_type', // <-- Tambahkan ini
        'stock', 
        'min_stock', 
        'purchase_price', 
        'price_common', 
        'price_member', 
        'price_wholesale',
        'image', // Tambahkan ini
    ];




    // Relasi: Satu produk memiliki satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke kartu stok
     */
    public function stockMutations()
    {
        return $this->hasMany(StockMutation::class);
    }

    /**
     * Fungsi hitung Moving Average menggunakan kolom purchase_price bawaan Anda
     * Dipanggil saat kulakan/pembelian & saat panen masuk
     */
    public function addStock($user,$date,$qty, $newCostPrice, $mutationType, $referenceCode, $notes = null)
    {
        $currentStock = $this->stock;
        $currentCost  = $this->purchase_price; // Menggunakan kolom purchase_price asli Anda

        // Jika stok lama kosong/minus, pakai harga baru. Jika ada stok, hitung rata-rata berjalan.
        if ($currentStock <= 0) {
            $calculatedCost = $newCostPrice;
        } else {
            $calculatedCost = (($currentStock * $currentCost) + ($qty * $newCostPrice)) / ($currentStock + $qty);
        }

        // Update stok fisik dan update purchase_price (HPP) yang baru
        $this->increment('stock', $qty);
        $this->update([
            'purchase_price' => (int) $calculatedCost
        ]);

        // Catat mutasi kartu stok
        $this->stockMutations()->create([
            'type'                => $mutationType,
            'user_id'             =>$user,
            'date'                =>$date,
            'qty_in'              => $qty,
            'qty_out'             => 0,
            'stock_snapshot'      => $this->stock,
            'cost_price'          => $newCostPrice, // Harga beli pada nota/panen spesifik saat ini
            'reference_reference' => $referenceCode,
            'notes'               => $notes,
        ]);
    }

    /**
     * Fungsi Potong Stok Otomatis saat Kasir POS Menjual Barang
     */
    public function removeStock($user,$date,$qty, $referenceCode )
    {
        $this->decrement('stock', $qty);

        
        // Catat mutasi kartu stok keluar
        $this->stockMutations()->create([
            'type'                => 'penjualan',
            'user_id'            =>$user,
            'date'                =>$date,
            'qty_in'              => 0,
            'qty_out'             => $qty,
            'stock_snapshot'      => $this->stock,
            'cost_price'          => $this->purchase_price, // Nilai HPP saat barang terjual
            'reference_reference' => $referenceCode,
            'notes'                => 'Terjual via POS Kasir',
        ]);
    }

   

    public function cancelStock($user,$date,$qty, $biaya, $referenceCode ,$notes = null)
    {
        $this->decrement('stock', $qty);

        // Catat mutasi kartu stok keluar
        $this->stockMutations()->create([
            'type'                => 'batal panen',
            'user_id'               =>$user,
            'date'                =>$date,
            'qty_in'              => 0,
            'qty_out'             => $qty,
            'stock_snapshot'      => $this->stock,
            'cost_price'          => $biaya, 
            'reference_reference' => $referenceCode,
            'notes'               => $notes,
        ]);
    }
    public function useStock($user,$date,$qty, $referenceCode, $notes = null)
    {
        // 1. Potong stok fisik produk di database
        $this->decrement('stock', $qty);

        // 2. Catat mutasi kartu stok keluar dengan tipe 'pemakaian'
        return $this->stockMutations()->create([
            'type'                => 'pemakaian',
             'user_id'            =>$user,
            'date'                =>$date,
            'qty_in'              => 0,
            'qty_out'             => $qty,
            'stock_snapshot'      => $this->stock,
            'cost_price'          => $this->purchase_price, // Nilai modal pakan/bahan saat ini
            'reference_reference' => $referenceCode,
            'notes'               => $notes ?? 'Dipakai untuk keperluan internal/produksi',
        ]);
    }

    // Di dalam file App\Models\Product.php
    public function transactionDetails()
    {
        // Sesuaikan 'product_id' dengan foreign key yang ada di tabel transaction_details
        return $this->hasMany(TransactionDetail::class, 'product_id'); 
    }
}
