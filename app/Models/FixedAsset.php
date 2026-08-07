<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FixedAsset extends Model
{
    //
    protected $fillable = ['user_id', 'name', 'purchase_cost', 'purchase_date', 'description','estimated_life'];
    
    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }
}
