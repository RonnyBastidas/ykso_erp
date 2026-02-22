<?php

namespace App\Services;

use App\Models\Carta;
use App\Models\CartaTipo;

class CartaTipoService
{
    public function getAll()
    {
        return CartaTipo::all();
    }

    public function store(array $data)
    {
        if (CartaTipo::where('nombre', $data['nombre'])->exists()) {
            throw new \Exception('Ya existe un tipo de elemento carta con este nombre.');
        }

        CartaTipo::create($data);
    }

    public function destroy(CartaTipo $cartaTipo)
    {
        if (Carta::where('tipo_id', $cartaTipo->id)->exists()) {
            throw new \Exception('Hay elementos carta que dependen de este tipo.');
        }

        $cartaTipo->delete();
    }
}
