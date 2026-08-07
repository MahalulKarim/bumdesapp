<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockReturn extends Model
{
    //
    protected $fillable = [
        'transaction_id', 
        'purchase_id', 
        'type', 
        'qty', 
        'reason', 
        'return_date' // <--- Tambahkan di sini
    ];

    public function transaction() { 
         return $this->belongsTo(Transaction::class, 'transaction_id'); 
    }
    
    public function purchase() { 
        return $this->belongsTo(Purchase::class, 'purchase_id'); 
    }
}
