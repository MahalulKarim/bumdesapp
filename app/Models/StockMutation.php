<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMutation extends Model
{
    //
    protected $fillable = ['product_id', 'type', 'qty_in', 'qty_out', 'stock_snapshot', 'cost_price', 'reference_reference', 'notes'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
