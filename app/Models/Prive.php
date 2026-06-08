<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prive extends Model
{
    //
    protected $fillable = ['prive_code', 'destination', 'amount', 'date', 'description', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
