<?php

namespace App\Http\Controllers;

use App\Http\Requests\carta\CartaStore1Request;
use App\Http\Requests\carta\CartaStore2Request;
use App\Http\Requests\carta\CartaStore3Request;
use App\Models\Carta;
use App\Services\CartaService;
use App\Services\CartaTipoService;
use App\Services\RecetaService;

class CartaController extends Controller
{
    private $cartaService;
    private $cartaTipoService;
    private $recetaService;

    public function __construct(CartaService $cartaService, CartaTipoService $cartaTipoService, RecetaService $recetaService)
    {
        $this->cartaService = $cartaService;
        $this->cartaTipoService = $cartaTipoService;
        $this->recetaService = $recetaService;
    }

    public function index()
    {
        try {
            return view('carta.index', [
                'tipos' => $this->cartaTipoService->getAll(),
                'carta' => $this->cartaService->getAll(),
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store1(CartaStore1Request $request)
    {
        try {
            $this->cartaService->store1($request->validated());

            return redirect()
                ->route('carta.create.1');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function update1(CartaStore1Request $request)
    {
        try {
            $this->cartaService->update1($request->validated());

            return redirect()
                ->route('carta.create.1')
                ->with('success', 'Nombre y tipo actualizados.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function create1()
    {
        try {
            return view('carta.create1', [
                'recetas' => $this->recetaService->getAll(),
                'tipos' => $this->cartaTipoService->getAll(),
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store2(CartaStore2Request $request)
    {
        try {
            $this->cartaService->store2($request->validated(), $this->recetaService);

            return redirect()
                ->route('carta.create.1')
                ->with('success', 'Receta añadida.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function deleteReceta(int $index_id)
    {
        try {
            $this->cartaService->deleteReceta($index_id);

            return redirect()
                ->route('carta.create.1')
                ->with('success', 'Receta borrada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function create2()
    {
        try {
            return view('carta.create2');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store3(CartaStore3Request $request)
    {
        try {
            $this->cartaService->store3($request->validated());

            return redirect()
                ->route('carta.index')
                ->with('success', 'Elemento carta creado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(Carta $carta)
    {
        try {
            return view('carta.edit', [
                'carta' => $carta,
                'tipos' => $this->cartaTipoService->getAll(),
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function editNombreTipo(CartaStore1Request $request, Carta $carta)
    {
        try {
            $this->cartaService->updateNombreTipo($request->validated(), $carta);

            return redirect()
                ->route('carta.edit', $carta)
                ->with('success', 'Elemento carta actualizado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(Carta $carta)
    {
        try {
            $this->cartaService->destroy($carta);

            return redirect()
                ->route('carta.index')
                ->with('success', 'Elemento carta borrado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function activoUpdate(Carta $carta)
    {
        try {
            $this->cartaService->activoUpdate($carta);
            $mensaje = $carta->activo ? 'activado' : 'desactivado';

            return redirect()
                ->route('carta.edit', $carta)
                ->with('success', 'Elemento carta '.$mensaje.'.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
