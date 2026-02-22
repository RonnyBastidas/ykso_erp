<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartaTipo\StoreRequest;
use App\Models\CartaTipo;
use App\Services\CartaTipoService;

class CartaTipoController extends Controller
{
    private $cartaTipoService;

    public function __construct(CartaTipoService $cartaTipoService)
    {
        $this->cartaTipoService = $cartaTipoService;
    }

    public function index()
    {
        try {
            return view('carta_tipo.index', [
                'tipos' => $this->cartaTipoService->getAll(),
            ]);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store(StoreRequest $request)
    {
        try {
            $this->cartaTipoService->store($request->validated());

            return redirect()
                ->route('carta.index')
                ->with('success', 'Tipo para elemento de carta creado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(CartaTipo $carta_tipo)
    {
        try {
            $this->cartaTipoService->destroy($carta_tipo);

            return redirect()
                ->route('carta.tipo.index')
                ->with('success', 'Tipo de elemento de carta borrado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
