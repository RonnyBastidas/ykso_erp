<?php

namespace App\Services;

use App\Models\Iso;

class IsoService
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
        $this->response = Iso::all();
        if ($this->response->isEmpty()) {
            throw new \Exception("No tienes ninguna Iso en la base de datos.");
        }
    }
}
