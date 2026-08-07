<?php

namespace App\Models;

use App\Models\PurchaseDetail;
use App\Models\Product; // Pastikan Product di-import
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
   
    protected $fillable = ['purchase_code', 'supplier_name', 'payment_status', 'total_amount', 'pay_amount', 'debt_amount','date', 'due_date', 'user_id'];

    public function details(): HasMany
    {
        return $this->hasMany(PurchaseDetail::class, 'purchase_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}