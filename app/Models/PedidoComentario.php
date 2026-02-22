<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoComentario extends Model
{
    protected $table = 'pedidos_comentarios';
    protected $fillable = [
        'pedido_id',
        'comentario',
    ];
}
