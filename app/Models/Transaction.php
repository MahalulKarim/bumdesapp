<?php

namespace App\Models;

use App\Models\Member;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
  
    //
    protected $fillable = [
        'invoice_code',
        'payment_method',
        'payment_status',
        'total_price',
        'discount_amount',
        'grand_total',
        'pay_amount',
        'change_amount',
        'debt_amount',
        'user_id',
        'member_id',
        'points_earned',
        'created_at',
        'updated_at',
    ];
    public function details() {
        return $this->hasMany(TransactionDetail::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }
    public function user()
{
    // Pastikan nama foreign key di tabel transactions kamu sudah sesuai (biasanya user_id)
    return $this->belongsTo(User::class, 'user_id');
}
}
