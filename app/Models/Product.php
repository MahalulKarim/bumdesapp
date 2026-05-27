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
}
