<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    protected $table = 'recetas';
    protected $fillable = [
        'nombre',
    ];

    public function receta_productos()
    {
        return $this->hasMany(RecetaProducto::class, 'receta_id');
    }

    public function receta_preparaciones()
    {
        return $this->hasMany(RecetaPreparacion::class, 'receta_id')
            ->orderBy('orden', 'asc');
    }

    public function getPrecioCompraSinImpuestoAttribute()
    {
        $precioCompraSinImpuesto = 0.00;
        foreach ($this->receta_productos as $receta_producto) {
            $precioCompraSinImpuesto += $receta_producto->producto->precio_unitario * $receta_producto->cantidad;
        }
        return round($precioCompraSinImpuesto, 2);
    }

    public function getPrecioCompraConImpuestoAttribute()
    {
        $precioCompraConImpuestos = 0.00;
        foreach ($this->receta_productos as $receta_producto) {
            $precioCompraConImpuestos += ($receta_producto->producto->precio_unitario * $receta_producto->cantidad) * (1 + ($receta_producto->producto->impuesto / 100));
        }
        return round($precioCompraConImpuestos, 2);
    }

    public function getImpuestoSoportadoAttribute()
    {
        return round(($this->precio_compra_con_impuesto - $this->precio_compra_sin_impuesto), 2);
    }
}
