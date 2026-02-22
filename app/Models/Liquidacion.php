<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Liquidacion extends Model
{
    protected $table = 'liquidaciones';
    protected $fillable = [
        'ano',
        'trimestre',
        'fecha_inicio',
        'fecha_fin',
        'cerrado',
        'repercutido',
        'soportado',
        'total'
    ];

    private $trimestre_escrito = [
        1 => 'primero',
        2 => 'segundo',
        3 => 'tercero',
        4 => 'cuarto'
    ];

    public function getTrimestreEscritoAttribute()
    {
        return $this->trimestre_escrito[$this->trimestre];
    }
}
