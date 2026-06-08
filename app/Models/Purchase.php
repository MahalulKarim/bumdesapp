<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    //
    protected $fillable = ['purchase_code', 'supplier_name', 'payment_status', 'total_amount', 'pay_amount', 'debt_amount', 'due_date', 'user_id'];

    public function details() {
        return $this->hasMany(PurchaseDetail::class);
    }

    /**
 * Relasi ke model User (Petugas/Gudang yang menginput data pembelian)
 */
public function user()
{
    // Pastikan nama foreign key di tabel purchases kamu sudah sesuai (biasanya user_id)
    return $this->belongsTo(\App\Models\User::class, 'user_id');
}
}
