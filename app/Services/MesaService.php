<?php

namespace App\Services;

use App\Models\Mesa;
use App\Models\MesaSesion;

class MesaService
{
    private $response;

    private $pedidoService;

    public function __construct(PedidoService $pedidoService)
    {
        $this->pedidoService = $pedidoService;
    }

    public function getAll()
    {
        $this->_getAll();
        return $this->response;
    }

    public function store(array $data)
    {
        $this->_exists($data['nombre']);
        $this->_store($data);
    }

    public function ocupar(Mesa $mesa, $userId)
    {
        $this->_createSesion($mesa->id, $userId);
        $mesa = $this->_ocupar($mesa);

        return $mesa;
    }

    public function destroySesion(Mesa $mesa)
    {
        $this->_destroySesion($mesa->sesionActiva);
        $this->_desocupar($mesa);
        $this->pedidoService->destroySession($mesa->sesionActiva->id);
    }

    public function desocupar(Mesa $mesa)
    {
        $this->_updateSesion($mesa->sesionActiva);
        $this->_desocupar($mesa);
    }

    public function destroy(Mesa $mesa)
    {
        $mesa->delete();
    }

    //
    private function _updateSesion(MesaSesion $mesaSesionActiva)
    {
        $update = $mesaSesionActiva->update([
            'hora_fin' => now(),
            'finalizado' => true,
            'total_consumido' => $mesaSesionActiva->pedidos->sum('importe_total'),
        ]);

        if (! $update) {
            throw new \Exception('Error al actualizar la sesión de mesa al finalizar.');
        }
    }

    private function _getAll()
    {
        $this->response = Mesa::all();
    }

    private function _exists($nombre)
    {
        if (Mesa::where('nombre', $nombre)->exists()) {
            throw new \Exception('Ya tiene una mesa llamada '.$nombre.'.');
        }
    }

    private function _store($data)
    {
        if (! Mesa::create($data)) {
            throw new \Exception('Error al crear la mesa.');
        }
    }

    private function _createSesion($mesaId, $userId)
    {
        $sesion = MesaSesion::create([
            'mesa_id' => $mesaId,
            'user_id' => $userId,
            'hora_inicio' => now(),
        ]);

        if (! $sesion) {
            throw new \Exception('Error al crear la sesión de mesa.');
        }
    }

    private function _ocupar($mesa)
    {
        $mesa->disponible = false;
        $mesa->save();

        return $mesa;
    }

    private function _desocupar($mesa)
    {
        $mesa->disponible = true;
        $mesa->save();
    }

    private function _destroySesion($sesion)
    {
        $sesion->delete();
    }
}
