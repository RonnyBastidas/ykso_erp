<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    protected $fillable = [
        'mesa_sesion_id',
        'importe_base',
        'importe_total',
        'impuestos',
        'estado',
    ];

    public function pedidos_linea()
    {
        return $this->hasMany(PedidoLinea::class, 'pedido_id');
    }

    public function mesa_sesion()
    {
        return $this->belongsTo(MesaSesion::class, 'mesa_sesion_id');
    }
}
