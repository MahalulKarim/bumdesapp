<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;

class ThirdPartyDebt extends Model
{
    //
    use HasFactory;

    protected $fillable = ['user_id', 'creditor_name', 'amount', 'due_date', 'status', 'description', 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function installments()
    {
        return $this->hasMany(DebtInstallment::class, 'third_party_debt_id');
    }
    // 🔥 1. ACCESSOR UNTUK $item->total_paid
    public function getTotalPaidAttribute()
    {
        // Menghitung total semua nominal angsuran yang sudah masuk untuk utang ini
        return (int) $this->installments()->sum('amount_paid');
    }

    // 🔥 2. ACCESSOR UNTUK $item->remaining_debt
    public function getRemainingDebtAttribute()
    {
        // Pokok utang dikurangi total yang sudah dibayar
        return (int) ($this->amount - $this->total_paid);
    }
}
