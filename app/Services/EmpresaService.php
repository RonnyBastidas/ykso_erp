<?php

namespace App\Services;

use App\Models\Empresa;
use App\Models\Liquidacion;

class EmpresaService
{
    private $response;

    public function getDatosGenerales()
    {
        $this->_getDatosGenerales();
        return $this->response;
    }

    public function getDatosLiquidacion()
    {
        $this->_getDatosLiquidacion();
        return $this->response;
    }

    public function update(array $data, Empresa $empresa)
    {
        $this->_update($data, $empresa);
        return $empresa->refresh();
    }

    //
    private function _getDatosGenerales()
    {
        $this->response = Empresa::where('tipo', 'empresa')->first();
        if (!$this->response) {
            throw new \Exception("Error al cargar tu empresa.");
        }
    }

    private function _getDatosLiquidacion()
    {
        $this->response = Liquidacion::where('cerrado', false)->first();
        if (!$this->response) {
            throw new \Exception("Error al cargar tu liquidación.");
        }
    }

    private function _update($data, $empresa)
    {
        if (!$empresa->update($data)) {
            throw new \Exception("Error al actualizar tus datos generales.");
        }
    }
}
