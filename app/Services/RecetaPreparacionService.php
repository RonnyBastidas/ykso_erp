<?php

namespace App\Services;

use App\Models\Receta;
use App\Models\RecetaPreparacion;

class RecetaPreparacionService
{
    public function store(array $data, Receta $receta)
    {
        $this->_exists($data['nombre'], $receta->id);
        $this->_store($data, $receta);
    }

    public function update(array $data, RecetaPreparacion $receta_preparacion)
    {
        $this->_existsUpdate($data['nombre'], $receta_preparacion);
        $this->_checkAndFixOrden($data['orden'], $receta_preparacion);
        $this->_update($data, $receta_preparacion);
    }

    public function destroy(RecetaPreparacion $receta_preparacion)
    {
        $this->_destroy($receta_preparacion);
    }

    //
    private function _destroy($receta_preparacion)
    {
        if (!$receta_preparacion->delete()) {
            throw new \Exception("Error al borrar la preparación de la receta.");
        }
    }

    private function _update($data, $receta_preparacion)
    {
        $update = $receta_preparacion->update([
            'orden' => $data['orden'],
            'nombre' => $data['nombre'],
            'preparacion' => $data['preparacion'],
        ]);

        if (!$update) {
            throw new \Exception("Error al actualizar la preparación de la receta.");
        }
    }

    private function _checkAndFixOrden($orden, $receta_preparacion)
    {
        $get = RecetaPreparacion::where('orden', $orden)->where('receta_id', $receta_preparacion->receta->id)->where('id', '!=', $receta_preparacion->id)->first();

        if ($get) {
            $get->orden = $receta_preparacion->orden;
            $get->save();
        }
    }

    private function _existsUpdate($nombre, $receta_preparacion)
    {
        if (RecetaPreparacion::where('nombre', $nombre)->where('receta_id', $receta_preparacion->receta->id)->where('id', '!=', $receta_preparacion->id)->exists()) {
            throw new \Exception("Ya existe una preparación para esta receta llamada " . $nombre);
        }
    }

    private function _store($data, $receta)
    {
        $recetaPreparacion = RecetaPreparacion::create([
            'receta_id' => $receta->id,
            'orden' => $receta->receta_preparaciones->count() + 1,
            'nombre' => $data['nombre'],
            'preparacion' => $data['preparacion'],
        ]);

        if (!$recetaPreparacion) {
            throw new \Exception("Error al crear la preparación de la receta.");
        }
    }

    private function _exists($nombre, $receta_id)
    {
        if (RecetaPreparacion::where('nombre', $nombre)->where('receta_id', $receta_id)->exists()) {
            throw new \Exception("Ya existe una preparación para esta receta llamada " . $nombre);
        }
    }
}
