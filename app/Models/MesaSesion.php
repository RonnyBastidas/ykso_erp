<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MesaSesion extends Model
{
    protected $table = 'mesa_sesiones';
    protected $fillable = [
        'mesa_id',
        'user_id',
        'hora_inicio',
        'hora_fin',
        'finalizado',
        'total_consumido',
    ];

    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'mesa_sesion_id');
    }

    public function mesa()
    {
        return $this->belongsTo(Mesa::class, 'mesa_id');
    }
}
