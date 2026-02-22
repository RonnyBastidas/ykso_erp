<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecetaProducto extends Model
{
    protected $table = 'receta_productos';

    protected $fillable = [
        'nombre',
        'receta_id',
        'producto_id',
        'cantidad',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'receta_id');
    }
}
