<?php

namespace App\Services;

use App\Models\MetodoPago;

class MetodoPagoService
{
    private $response;

    public function getAll()
    {
        $this->_getAll();
        return $this->response;
    }

    //
    private function _getAll()
    {
        $this->response = MetodoPago::all();
        if ($this->response->isEmpty()) {
            throw new \Exception("No tienes ningún método de pago en la base de datos.");
        }
    }
}
