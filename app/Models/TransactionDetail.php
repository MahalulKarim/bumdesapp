<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class TransactionDetail extends Model
{
    //
   
    protected $fillable = ['transaction_id', 'product_id', 'qty', 'price_type', 'price_at_transaction', 'subtotal'];

    public function product() {
        return $this->belongsTo(Product::class);
    }
    public function trasaction() {
        return $this->belongsTo(Transaction::class);
    }
}
