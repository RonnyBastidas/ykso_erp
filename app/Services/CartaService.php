<?php

namespace App\Services;

use App\Models\Carta;
use App\Models\CartaReceta;
use App\Models\CartaTipo;

class CartaService
{
    public function store1(array $data)
    {
        $this->_exists($data['nombre'], $data['tipo_id']);

        session()->put('carta', [
            'nombre' => $data['nombre'],
            'nombre_comercial' => $data['nombre_comercial'],
            'tipo_id' => $data['tipo_id'],
            'recetas' => [],
        ]);
    }

    public function update1(array $data)
    {
        $this->_checkSession();
        $this->_exists($data['nombre'], $data['tipo_id']);
        $this->_updateSession1($data);
    }

    public function store2(array $data, RecetaService $recetaService)
    {
        $this->_checkSession();

        $recetas = session('carta.recetas');

        if (isset($recetas[$data['receta_id']])) {
            throw new \Exception('Ya tienes esta receta en el elemento de carta.');
        }

        $receta = $recetaService->get($data['receta_id']);

        $recetas[(int) $receta->id] = [
            'nombre' => $receta->nombre,
            'precio_compra_con_impuesto' => $receta->precio_compra_con_impuesto,
            'impuesto_soportado' => $receta->impuesto_soportado,
        ];

        session()->put('carta.recetas', $recetas);
    }

    public function deleteReceta(int $index_id)
    {
        $this->_checkSession();
        $this->_existsRecetaId($index_id);
        $this->_deleteReceta($index_id);
    }

    public function store3(array $data)
    {
        $this->_checkSession();

        $carta = Carta::create([
            'nombre' => session('carta.nombre'),
            'nombre_comercial'=>session('carta.nombre_comercial'),
            'tipo_id' => session('carta.tipo_id'),
            'precio_venta' => $data['precio_venta'],
            'impuesto' => $data['impuesto'],
        ]);

        foreach (session('carta.recetas') as $receta_id => $receta) {
            CartaReceta::create([
                'carta_id' => $carta->id,
                'receta_id' => $receta_id,
            ]);
        }

        session()->forget('carta');
    }

    public function getAll()
    {
        return $this->_getAll();
    }

    public function getAllTipos()
    {
        return CartaTipo::all();
    }

    public function updateNombreTipo(array $data, Carta $carta)
    {
        if (Carta::where('nombre', $data['nombre'])->where('id', '!=', $carta->id)->where('tipo_id', $data['tipo_id'])->exists()) {
            throw new \Exception('Ya tienes un elemento carta con este nombre y tipo.');
        }

        $carta->update([
            'nombre' => $data['nombre'],
            'nombre_comercial' => $data['nombre_comercial'],
            'tipo_id' => $data['tipo_id'],
        ]);
    }

    public function destroy(Carta $carta)
    {
        $this->_destroyCartasRecetas($carta->id);
        $this->_destroy($carta);
    }

    public function activoUpdate(Carta $carta)
    {
        $this->_activoUpdate($carta);
    }

    public function getById($cartaId)
    {
        return Carta::find($cartaId);
    }

    public function getInForeach($mesaSesionId)
    {
        if (count(session("pedido$mesaSesionId.carta")) > 0) {
            $carta = session("pedido$mesaSesionId.carta");
            $ids = array_keys($carta);
            $productosSeleccionados = Carta::whereIn('id', $ids)->get();

            return $productosSeleccionados;
        } else {
            return false;
        }
    }

    //
    private function _activoUpdate($carta)
    {
        if (! $carta->update([
            'activo' => $carta->activo ? false : true,
        ])) {
            throw new \Exception('Error al actualizar elemento carta');
        }
    }

    private function _destroy($carta)
    {
        if (! $carta->delete()) {
            throw new \Exception('Error al eliminar el elemento carta');
        }
    }

    private function _destroyCartasRecetas($carta_id)
    {
        if (! CartaReceta::where('carta_id', $carta_id)->delete()) {
            throw new \Exception('Error al eliminar las recetas de la carta');
        }
    }

    private function _getAll()
    {
        return Carta::all();
    }

    private function _storeCarta($data)
    {
        $carta = Carta::create([
            'nombre' => session('carta.nombre'),
            'tipo_id' => session('carta.tipo_id'),
            'precio_venta' => $data['precio_venta'],
            'impuesto' => $data['impuesto'],
        ]);

        if (! $carta) {
            throw new \Exception('Error al crear la carta.');
        }

        return $carta;
    }

    private function _deleteReceta($index_id)
    {
        $recetas = session('carta.recetas');
        unset($recetas[$index_id]);
        session()->put('carta.recetas', $recetas);
    }

    private function _existsRecetaId($index_id)
    {
        $recetas = session('carta.recetas');
        if (! isset($recetas[$index_id])) {
            throw new \Exception('No existe esta receta en tu elemento carta.');
        }
    }

    private function _checkSession()
    {
        if (! session('carta')) {
            throw new \Exception('Error en la creación de la receta.');
        }
    }

    private function _updateSession1(array $data)
    {
        session()->put('carta.nombre', $data['nombre']);
        session()->put('carta.tipo_id', $data['tipo_id']);
    }

    private function _exists(string $nombre, string $tipoId)
    {
        if (Carta::where('nombre', $nombre)->where('tipo_id', $tipoId)->exists()) {
            throw new \Exception('Ya existe un elemento de carta llamado '.$nombre.' y del mismo tipo.');
        }
    }
}
