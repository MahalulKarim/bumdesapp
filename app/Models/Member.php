<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    //
    use HasFactory;

    // KUNCI: Izinkan kolom-kolom ini untuk diisi secara massal
    protected $fillable = [
        'member_code',
        'name',
        'phone',
        'points',
    ];
    public function transactions()
    {
        // Parameter kedua adalah foreign key yang ada di tabel transactions
        return $this->hasMany(Transaction::class, 'member_id');
    }
}
