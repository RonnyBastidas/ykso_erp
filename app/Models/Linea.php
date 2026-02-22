<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Linea extends Model
{
    protected $table = 'lineas';

    protected $fillable = [
        'factura_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'descuento',
        'impuesto',
        'subtotal',
        'total',
    ];

    public function factura()
    {
        return $this->belongsTo(Factura::class, 'factura_id');
    }

    public function producto()
    {
        if ($this->factura->tipo == 'compra') {
            return $this->belongsTo(Producto::class, 'producto_id');
        }

        return $this->belongsTo(Carta::class, 'producto_id');
    }
}
