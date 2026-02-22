<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $fillable = [
        'nombre',
        'descripcion',
        'categoria_id',
        'unidad_medida_id',
        'cantidad',
        'cantidad_min',
        'precio_unitario',
        'impuesto'
    ];

    public function getPrecioUnitarioConImpuestoAttribute()
    {
        return $this->precio_unitario * (1 + ($this->impuesto / 100));
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function unidad_medida()
    {
        return $this->belongsTo(UnidadMedida::class, 'unidad_medida_id');
    }

    public function getNombreUnidadMedidaAttribute()
    {
        return $this->unidad_medida->nombre;
    }

    public function getCantidadExpresadaAttribute()
    {
        return (string)$this->cantidad . ' ' . $this->nombre_unidad_medida;
    }

    public function getCantidadExpresadaMinAttribute()
    {
        return (string)$this->cantidad_min . ' ' . $this->nombre_unidad_medida;
    }

    public function getEstadoAttribute()
    {
        if ($this->cantidad <= $this->cantidad_min) {
            return false;
        }
        return true;
    }

    public function getMedidaNombreAttribute()
    {
        return $this->nombre_unidad_medida . ' de ' . $this->nombre;
    }

    public function getReposicionAttribute()
    {
        $faltante = max(0, $this->cantidad_min - $this->cantidad);
        return round($faltante * $this->precio_unitario, 2);
    }
}
