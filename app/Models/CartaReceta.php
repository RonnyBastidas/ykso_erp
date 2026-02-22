<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartaReceta extends Model
{
    protected $table = 'carta_receta';
    protected $fillable = [
        'carta_id',
        'receta_id'
    ];

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'receta_id');
    }
}
