<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    //
    protected $fillable = [
        'name',
        'route_name',
        'icon',
        'grouping',
        'sort_order',
    ];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_menus',
            'menu_id',
            'user_id'
        );
    }
}
