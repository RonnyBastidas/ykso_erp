<?php

namespace App\Services;

use App\Models\Receta;
use App\Models\RecetaProducto;

class RecetaProductoService
{
    private $productoService;

    public function __construct(ProductoService $productoService)
    {
        $this->productoService = $productoService;
    }

    public function update(array $data, RecetaProducto $recetaProducto)
    {
        $this->_existsRecetaProducto($data['producto_id'], $recetaProducto->receta->id);
        $this->_update($data, $recetaProducto);
    }

    public function destroy(RecetaProducto $recetaProducto)
    {
        $this->_countRecetaProductos($recetaProducto);
        $this->_destroy($recetaProducto);
    }

    public function store(array $data, Receta $receta)
    {
        $this->_existsRecetaProducto($data['producto_id'], $receta->id);
        $producto = $this->productoService->get($data['producto_id']);
        $this->_store($producto->nombre, $data, $receta->id);
    }

    //
    private function _store($productoNombre, $data, $recetaId)
    {
        $recetaProducto = RecetaProducto::create([
            'nombre' => $productoNombre,
            'receta_id' => $recetaId,
            'producto_id' => $data['producto_id'],
            'cantidad' => $data['cantidad'],
        ]);
        if (!$recetaProducto) {
            throw new \Exception("Error al agregar el prodcuto.");
        }
    }

    private function _existsRecetaProducto($productoId, $recetaId)
    {
        if (RecetaProducto::where('receta_id', $recetaId)->where('producto_id', $productoId)->exists()) {
            throw new \Exception("Ya tienes este producto en esta receta.");
        }
    }

    private function _destroy($recetaProducto)
    {
        $recetaProducto->delete();
    }

    private function _countRecetaProductos($recetaProducto)
    {
        if (count($recetaProducto->receta->receta_productos) == 1) {
            throw new \Exception("Esta receta se quedaria sin productos.");
        }
    }

    private function _update($data, $recetaProducto)
    {
        if (! $recetaProducto->update([
            'producto_id' => $data['producto_id'],
            'cantidad' => $data['cantidad'],
        ])) {
            throw new \Exception("Error al actualizar producto.");
        }
    }
}
