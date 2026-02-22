<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pedido\AddComentarioRequest;
use App\Models\Carta;
use App\Models\CartaTipo;
use App\Models\Mesa;
use App\Services\CartaService;
use App\Services\FacturaService;
use App\Services\MesaService;
use App\Services\PedidoService;
use Illuminate\Support\Facades\Auth;

class PedidoController extends Controller
{
    private $pedidoService;

    private $cartaService;

    private $facturaService;

    private $mesaService;

    public function __construct(PedidoService $pedidoService, CartaService $cartaService, FacturaService $facturaService, MesaService $mesaService)
    {
        $this->cartaService = $cartaService;
        $this->pedidoService = $pedidoService;
        $this->facturaService = $facturaService;
        $this->mesaService = $mesaService;
    }

    public function create(Mesa $mesa)
    {
        try {
            $this->pedidoService->putPedidoSession($mesa->sesionActiva->id);

            return view('pedido.create', [
                'carta_tipos' => $this->cartaService->getAllTipos(),
                'mesa' => $mesa,
                'mesaSesionId' => $mesa->sesionActiva->id,
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function create2(Mesa $mesa, CartaTipo $tipo)
    {
        try {

            return view('pedido.create2', [
                'mesa' => $mesa,
                'mesaSesionId' => $mesa->sesionActiva->id,
                'tipo' => $tipo,
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function addLine2(Mesa $mesa, Carta $carta)
    {
        try {
            $this->pedidoService->addLine($carta, $mesa->sesionActiva->id);

            return redirect()
                ->route('pedido.create.2', ['mesa' => $mesa, 'tipo' => $carta->carta_tipo]);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function addLine(Mesa $mesa, Carta $carta)
    {
        try {
            $this->pedidoService->addLine($carta, $mesa->sesionActiva->id);

            return redirect()
                ->route('pedido.create', $mesa);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function deleteLine(Mesa $mesa, Carta $carta)
    {
        try {
            $this->pedidoService->deleteLine($carta, $mesa->sesionActiva->id);

            return redirect()
                ->route('pedido.create', $mesa);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function deleteLine2(Mesa $mesa, Carta $carta)
    {
        try {
            $this->pedidoService->deleteLine($carta, $mesa->sesionActiva->id);

            return redirect()
                ->route('pedido.create.2', ['mesa' => $mesa, 'tipo' => $carta->carta_tipo]);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function deleteLineComplete(Mesa $mesa, Carta $carta)
    {
        try {
            $this->pedidoService->deleteLineComplete($carta, $mesa->sesionActiva->id);

            return redirect()
                ->route('pedido.create.2', ['mesa' => $mesa, 'tipo' => $carta->carta_tipo]);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function addComentario(AddComentarioRequest $request, Mesa $mesa)
    {
        try {
            $this->pedidoService->addComentario($request->validated(), $mesa->sesionActiva->id);

            return redirect()
                ->route('pedido.create', $mesa);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function addComentario2(AddComentarioRequest $request, Mesa $mesa, CartaTipo $tipo)
    {
        try {
            $this->pedidoService->addComentario($request->validated(), $mesa->sesionActiva->id);

            return redirect()
                ->route('pedido.create.2', ['mesa' => $mesa, 'tipo' => $tipo]);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function deleteComentario(Mesa $mesa, $comentario_index)
    {
        try {
            $this->pedidoService->deleteComentario($mesa->sesionActiva->id, $comentario_index);

            return redirect()
                ->route('pedido.create', $mesa);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function deleteComentario2(Mesa $mesa, $comentario_index)
    {
        try {
            $this->pedidoService->deleteComentario($mesa->sesionActiva->id, $comentario_index);

            return redirect()
                ->route('pedido.create.2', $mesa);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(Mesa $mesa)
    {
        try {
            $this->pedidoService->pedidoDestroy($mesa->sesionActiva->id);

            return redirect()
                ->route('mesa.show', $mesa)
                ->with('success', 'Pedido cancelado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store(Mesa $mesa)
    {
        try {
            $this->pedidoService->store($mesa, Auth::user()->name);

            return redirect()
                ->route('mesa.show', $mesa)
                ->with('success', 'Pedido guardado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function pay(Mesa $mesa, $metodo_pago)
    {
        try {
            $this->facturaService->storePedido($mesa->sesionActiva, $metodo_pago, Auth::user()->name);
            $this->pedidoService->pay($mesa);
            $this->mesaService->desocupar($mesa);

            return redirect()
                ->route('mesa.index')
                ->with('success', 'CLiente finalizado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
