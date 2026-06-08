<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capital extends Model
{
    //
    protected $fillable = ['capital_code', 'source', 'amount', 'date', 'description', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
