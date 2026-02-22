<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoLinea extends Model
{
    protected $table = 'pedidos_lineas';

    protected $fillable = [
        'pedido_id',
        'carta_id',
        'cantidad',
        'precio_unitario',
        'descuento',
        'impuesto',
        'subtotal',
        'total',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function carta()
    {
        return $this->belongsTo(Carta::class, 'carta_id');
    }
}
