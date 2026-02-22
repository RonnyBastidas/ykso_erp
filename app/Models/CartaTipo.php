<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartaTipo extends Model
{
    protected $table = 'carta_tipos';

    protected $fillable = [
        'nombre',
    ];

    public function cartas()
    {
        return $this->hasMany(Carta::class, 'tipo_id')
            ->orderBy('nombre', 'asc');
    }

    public function cartasActivas()
    {
        return $this->hasMany(Carta::class, 'tipo_id')
            ->where('activo', true)
            ->orderBy('nombre', 'asc');
    }
}
