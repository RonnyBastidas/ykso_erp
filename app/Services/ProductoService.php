<?php

namespace App\Services;

use App\Models\Producto;

class ProductoService
{
    private $producto;
    private $productos;

    public function store(array $data)
    {
        $this->_exists($data['nombre'], $data['categoria_id']);
        $this->_store($data);
    }

    public function update(array $data, Producto $producto)
    {
        $this->_existsUpdate($data['nombre'], $producto->id);
        $this->_update($data, $producto);
        return $producto->refresh();
    }

    public function destroy(Producto $producto)
    {
        $this->_destroy($producto);
    }

    public function getAll()
    {
        $this->_getAll();
        return $this->productos;
    }

    public function get($id)
    {
        $this->_get($id);
        return $this->producto;
    }

    //
    private function _get($id)
    {
        $this->producto = Producto::find($id);
        if (!$this->producto) {
            throw new \Exception("Error al buscar producto.");
        }
    }

    private function _existsUpdate($nombre, $id)
    {
        $exists = Producto::where('nombre', $nombre)->where('id', '!=', $id)->exists();
        if ($exists) {
            throw new \Exception("Ya existe un producto llamado " . $nombre);
        }
    }

    private function _update($data, $producto)
    {
        $producto->update($data);
    }

    private function _exists(string $nombre, int $categoriaId)
    {
        $exists = Producto::where('nombre', $nombre)->where('categoria_id', $categoriaId)->exists();
        if ($exists) {
            throw new \Exception("Ya existe un producto con este mismo nombre y en la misma categoria.");
        }
    }

    private function _store(array $data)
    {
        $this->producto = Producto::create($data);
        if (!$this->producto) {
            throw new \Exception("Error al crear el producto.");
        }
    }

    private function _destroy(Producto $producto)
    {
        $producto->delete();
    }

    private function _getAll()
    {
        $this->productos = Producto::all();
    }
}
