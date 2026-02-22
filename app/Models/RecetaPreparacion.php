<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecetaPreparacion extends Model
{
    protected $table = 'recetas_preparacion';
    protected $fillable = [
        'receta_id',
        'orden',
        'nombre',
        'preparacion',
    ];

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'receta_id');
    }
}
