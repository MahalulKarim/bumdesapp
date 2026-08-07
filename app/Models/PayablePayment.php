<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class PayablePayment extends Model
{
    //
    protected $fillable = ['payable_id', 'payment_code', 'amount_paid', 'payment_date', 'payment_method', 'notes'];

    public function payments(): HasMany
    {
        // Asumsi: Satu pembelian bisa dicicil beberapa kali (Hutang)
        return $this->hasMany(Payment::class, 'purchase_id'); 
    }
    public function payable(): BelongsTo
    {
        // Parameter kedua adalah nama kolom foreign key di tabel payable_payments kamu.
        // Berdasarkan struktur, umumnya bernama 'payable_id'
        return $this->belongsTo(Payable::class, 'payable_id');
    }
    }
