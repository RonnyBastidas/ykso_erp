<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Iso extends Model
{
    protected $table = 'isos';
    protected $fillable = [
        'iso',
        'pais',
        'numero'
    ];
}
