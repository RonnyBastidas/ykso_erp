<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'facturas';
    protected $fillable = [
        'numero_factura',
        'fecha_emision',
        'nombre_emisor',
        'cifnif_emisor',
        'domicilio_emisor',
        'nombre_cliente',
        'cifnif_cliente',
        'domicilio_cliente',
        'importe_base',
        'importe_total',
        'impuestos',
        'metodo_pago',
        'moneda',
        'estado',
        'tipo'
    ];

    public function setMonedaAttribute($value)
    {
        $this->attributes['moneda'] = strtoupper($value);
    }

    public function lineas(){
        return $this->hasMany(Linea::class, 'factura_id');
    }
}
