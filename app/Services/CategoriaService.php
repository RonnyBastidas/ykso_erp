<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Producto;

class CategoriaService
{
    private $response;

    public function store(array $data)
    {
        $this->categoriaExists($data['nombre']);
        $this->_store($data);
    }

    public function update(array $data, Categoria $categoria)
    {
        $this->categoriaExistsUpdate($data['nombre'], $categoria->id);
        $this->_update($data, $categoria);
        return $categoria->refresh();
    }

    public function destroy(Categoria $categoria)
    {
        $this->_isInUse($categoria->id);
        $this->_destroy($categoria);
    }

    public function getAll()
    {
        $this->_getAll();
        return $this->response;
    }

    //
    private function categoriaExists($nombre)
    {
        $exists = Categoria::where('nombre', $nombre)->exists();
        if ($exists) {
            throw new \Exception("Ya existe una categoria llamada " . $nombre);
        }
    }

    private function categoriaExistsUpdate($nombre, $id)
    {
        $exists = Categoria::where('nombre', $nombre)->where('id', '!=', $id)->exists();
        if ($exists) {
            throw new \Exception("Ya existe una categoria llamada " . $nombre);
        }
    }

    private function _store(array $data)
    {
        $this->response = Categoria::create($data);
        if (!$this->response) {
            throw new \Exception("Error al crear la categoria.");
        }
    }

    private function _update($data, $categoria)
    {
        $categoria->update([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion']
        ]);
    }
    private function _isInUse($id)
    {
        $inUse = Producto::where('categoria_id', $id)->exists();
        if ($inUse) {
            throw new \Exception("Hay productos que dependen de esta categoría.");
        }
    }

    private function _destroy($categoria)
    {
        $categoria->delete();
    }

    private function _getAll()
    {
        $this->response = Categoria::all();
    }
}
