<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DebtInstallment extends Model
{
    //
    protected $fillable = ['third_party_debt_id', 'user_id', 'amount_paid', 'payment_date', 'reference_proof', 'note'];

    public function debt()
    {
        return $this->belongsTo(ThirdPartyDebt::class, 'third_party_debt_id');
    }
}
