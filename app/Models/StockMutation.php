<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMutation extends Model
{
    //
    protected $fillable = ['product_id', 'type', 'qty_in', 'qty_out', 'stock_snapshot', 'cost_price', 'reference_reference', 'notes',
    'user_id',
    'date'
    // <-- Pastikan ini ADA
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
