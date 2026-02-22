<?php

namespace App\Services;

use App\Models\Producto;
use App\Models\UnidadMedida;

class UnidadMedidaService
{
    private $response;

    public function getAll()
    {
        $this->_getAll();
        return $this->response;
    }

    public function store(array $data){
        $this->_exists($data['nombre']);
        $this->_store($data);
        return $this->response;
    }

    public function update(array $data, UnidadMedida $unidad_medida)
    {
        $this->_existsUpdate($data['nombre'], $unidad_medida->id);
        $this->_update($data['nombre'], $unidad_medida);
        return $unidad_medida->refresh();
    }

    public function destroy(UnidadMedida $unidad_medida)
    {
        $this->_isInUse($unidad_medida->id);
        $this->_destroy($unidad_medida);
    }

    //
    private function _getAll()
    {
        $this->response = UnidadMedida::all();
        if ($this->response->isEmpty()) {
            throw new \Exception("No hay unidades de medida.");
        }
    }

    public function _exists($nombre){
        $exists = UnidadMedida::where('nombre', $nombre)->exists();
        if ($exists) {
            throw new \Exception("Ya existe una unidad de medida llamada " . $nombre);
        }
    }

    private function _existsUpdate($nombre, $id)
    {
        $exists = UnidadMedida::where('nombre', $nombre)->where('id', '!=', $id)->exists();
        if ($exists) {
            throw new \Exception("Ya existe una unidad de medida llamada " . $nombre);
        }
    }

    private function _store($data){
        $this->response = UnidadMedida::create($data);
        if (!$this->response) {
            throw new \Exception("Error al crear la unidad de medida.");
        }
    }

    private function _update($nombre, $unidad_medida)
    {
        $unidad_medida->update([
            'nombre' => $nombre
        ]);
    }

    private function _isInUse($id)
    {
        $inUse = Producto::where('unidad_medida_id', $id)->exists();
        if ($inUse) {
            throw new \Exception("Hay productos que dependen de esta unidad de medida.");
        }
    }

    private function _destroy($unidad_medida)
    {
        $unidad_medida->delete();
    }
}
