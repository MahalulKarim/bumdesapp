<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receivable extends Model
{
    //
protected $fillable = [
        'transaction_id', 'reference_invoice', 'total_amount', 
        'paid_amount', 'remaining_amount', 'due_date', 'status', 'notes'
    ];

    // Relasi ke transaksi induk
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    // Relasi ke riwayat angsuran
    public function payments()
    {
        return $this->hasMany(ReceivablePayment::class);
    }

    /**
     * Fungsi Otomatis Bayar Angsuran
     */
    public function payInstallment($amount, $method, $notes = null)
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

        $payCode = 'PAY-REC-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4));

        return $this->payments()->create([
            'payment_code'   => $payCode,
            'amount_paid'    => $amount,
            'payment_date'   => now()->format('Y-m-d'),
            'payment_method' => $method,
            'notes'          => $notes ?? 'Pembayaran cicilan piutang nota ' . $this->reference_invoice
        ]);
    }
}
