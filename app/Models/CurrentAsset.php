<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrentAsset extends Model
{
    //
    protected $fillable = ['user_id', 'name', 'amount', 'date', 'description'];
        
    public function user() 
        { 
        return $this->belongsTo(User::class); 
        }
}
