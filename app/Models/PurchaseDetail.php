<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    //
   
    protected $fillable = ['purchase_id', 'product_id', 'qty', 'cost_price', 'subtotal'];

    
    public function product()
    {
        // Pastikan foreign key di tabel purchase_details kamu sesuai (biasanya product_id)
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }
}
