<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayablePayment extends Model
{
    //
    protected $fillable = ['payable_id', 'payment_code', 'amount_paid', 'payment_date', 'payment_method', 'notes'];
}
