<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherExpense extends Model
{
    //
    use HasFactory;
    protected $fillable = ['user_id', 'title', 'amount', 'date', 'description'];

    // Relasi ke User / Pegawai yang input
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
