<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceivablePayment extends Model
{
    //
    protected $fillable = ['receivable_id', 'payment_code', 'amount_paid', 'payment_date', 'payment_method', 'notes'];

    public function receivable()
    {
        return $this->belongsTo(Receivable::class);
    }
}
