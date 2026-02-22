<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoFactura extends Model
{
    protected $table = 'estados_factura';
    protected $fillable = [
        'nombre',
    ];
}
