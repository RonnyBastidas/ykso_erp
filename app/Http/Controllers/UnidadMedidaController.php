<?php

namespace App\Http\Controllers;

use App\Http\Requests\unidad_medida\UnidadMedidaRequest;
use App\Models\UnidadMedida;
use App\Services\UnidadMedidaService;
use Illuminate\Http\Request;

class UnidadMedidaController extends Controller
{
    private $unidadMedidaService;

    public function __construct(UnidadMedidaService $unidadMedidaService)
    {
        $this->unidadMedidaService = $unidadMedidaService;
    }

    public function index()
    {
        try {
            $unidadesMedida = $this->unidadMedidaService->getAll();
            return view('unidad_medida.index', [
                'unidadesMedida' => $unidadesMedida
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store(UnidadMedidaRequest $request)
    {
        try {
            $unidad_medida = $this->unidadMedidaService->store($request->validated());
            return redirect()
                ->route('unidad_medida.edit', $unidad_medida)
                ->with('success', 'Unidad de medida creada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


    public function edit(UnidadMedida $unidad_medida)
    {
        try {
            return view('unidad_medida.edit', [
                'unidad_medida' => $unidad_medida
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function update(UnidadMedidaRequest $request, UnidadMedida $unidad_medida)
    {
        try {
            $unidad_medida = $this->unidadMedidaService->update($request->validated(), $unidad_medida);
            return redirect()
                ->route('unidad_medida.edit', $unidad_medida)
                ->with('success', 'Unidad de medida actualizada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(UnidadMedida $unidad_medida)
    {
        try {
            $this->unidadMedidaService->destroy($unidad_medida);
            return redirect()
                ->route('unidad_medida.index')
                ->with('success', 'Unidad de medida borrada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
