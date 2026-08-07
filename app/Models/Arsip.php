<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    //
    protected $fillable = [
        'nama',
        'file',
        'keterangan',
        'tanggal',
    ];
}
