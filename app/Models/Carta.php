<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carta extends Model
{
    protected $table = 'carta';
    protected $fillable = [
        'nombre',
        'nombre_comercial',
        'tipo_id',
        'precio_venta',
        'impuesto',
        'activo'
    ];

    public function carta_tipo()
    {
        return $this->belongsTo(CartaTipo::class, 'tipo_id');
    }

    public function carta_recetas()
    {
        return $this->hasMany(CartaReceta::class, 'carta_id');
    }

    public function getEsActivoAttribute()
    {
        return $this->activo ? 'Si' : 'No';
    }

    public function getPrecioVentaConImpuestoAttribute()
    {
        return round($this->precio_venta * (1 + ($this->impuesto / 100)), 2);
    }

    public function getPrecioCompraConImpuestoAttribute()
    {
        $precioCompraConImpuesto = 0.00;
        foreach ($this->carta_recetas as $carta_receta) {
            $precioCompraConImpuesto += $carta_receta->receta->precio_compra_con_impuesto;
        }
        return round($precioCompraConImpuesto, 2);
    }

    public function getGananciaNetaAttribute()
    {
        return round($this->precio_venta - $this->precio_compra_con_impuesto, 2);
    }

    public function getPrecioImpuestoAttribute()
    {
        return round($this->precio_venta_con_impuesto - $this->precio_venta, 2);
    }

    public function  getImpuestoSoportadoAttribute()
    {
        $impuetoSoportado = 0.00;
        foreach ($this->carta_recetas as $carta_receta) {
            $impuetoSoportado += $carta_receta->receta->impuesto_soportado;
        }
        return round($impuetoSoportado, 2);
    }
}
