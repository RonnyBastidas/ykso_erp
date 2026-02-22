<?php

namespace App\Services;

use App\Models\EstadoFactura;

class EstadoFacturaService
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
        $this->response = EstadoFactura::all();
        if ($this->response->isEmpty()) {
            throw new \Exception("No tienes ningún estado de factura en la base de datos.");
        }
    }
}
