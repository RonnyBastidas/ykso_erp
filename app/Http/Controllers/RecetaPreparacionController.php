<?php

namespace App\Http\Controllers;

use App\Http\Requests\receta\RecetaPreparacionRequest;
use App\Http\Requests\receta\RecetaPreparacionUpdateRequest;
use App\Models\Receta;
use App\Models\RecetaPreparacion;
use App\Services\RecetaPreparacionService;

class RecetaPreparacionController extends Controller
{
    private $recetaPreparacionService;

    public function __construct(RecetaPreparacionService $recetaPreparacionService)
    {
        $this->recetaPreparacionService = $recetaPreparacionService;
    }

    public function store(RecetaPreparacionRequest $request, Receta $receta)
    {
        try {
            $this->recetaPreparacionService->store($request->validated(), $receta);
            return redirect()
                ->route('receta.show', $receta)
                ->with('success', 'Preparación creada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(RecetaPreparacion $receta_preparacion)
    {
        try {
            return view('receta_preparacion.edit', [
                'receta_preparacion' => $receta_preparacion
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function update(RecetaPreparacionUpdateRequest $request, RecetaPreparacion $receta_preparacion)
    {
        try {
            $this->recetaPreparacionService->update($request->validated(), $receta_preparacion);
            return redirect()
                ->route('receta.preparacion.edit', $receta_preparacion)
                ->with('success', 'Preparación actualizada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(RecetaPreparacion $receta_preparacion)
    {
        try {
            $receta = $receta_preparacion->receta;
            $this->recetaPreparacionService->destroy($receta_preparacion);
            return redirect()
                ->route('receta.show', $receta)
                ->with('success', 'Preparación borrada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
