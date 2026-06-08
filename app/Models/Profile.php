<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    //
    protected $fillable = [
        'instansi_name', 'description', 'address', 'phone', 'facebook', 'instagram', 'gmap_embed', 'logo'
    ];
}
