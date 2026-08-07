<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Payable extends Model
{
    //
    protected $fillable = [
        'purchase_id', 'reference_number', 'supplier_name', 
        'total_amount', 'paid_amount', 'remaining_amount', 'due_date', 'status', 'notes'
    ];

    public function payments()
    {
        return $this->hasMany(PayablePayment::class);
    }
   public function purchase(): BelongsTo
    {
        // Karena kolomnya pas bernama 'purchase_id', Laravel otomatis tahu.
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    /**
     * Fungsi Otomatis Bayar Utang ke Supplier
     */
    public function payDebt($amount, $method, $notes = null)
    {
        $newPaidAmount = $this->paid_amount + $amount;
        $newRemaining = $this->total_amount - $newPaidAmount;

        $newStatus = 'dicicil';
        if ($newRemaining <= 0) {
            $newRemaining = 0;
            $newStatus = 'lunas';
        }

        $this->update([
            'paid_amount'      => $newPaidAmount,
            'remaining_amount' => $newRemaining,
            'status'           => $newStatus
        ]);

        $payCode = 'PAY-OUT-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4));

        return $this->payments()->create([
            'payment_code'   => $payCode,
            'amount_paid'    => $amount,
            'payment_date'   => now()->format('Y-m-d'),
            'payment_method' => $method,
            'notes'          => $notes ?? 'Pelunasan cicilan utang pembelian nota: ' . $this->reference_number
        ]);
    }
}
