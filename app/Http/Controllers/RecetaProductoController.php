<?php

namespace App\Http\Controllers;

use App\Http\Requests\receta\RecetaAddRequest;
use App\Models\Receta;
use App\Models\RecetaProducto;
use App\Services\ProductoService;
use App\Services\RecetaProductoService;
use App\Services\RecetaService;

class RecetaProductoController extends Controller
{
    private $productoService;
    private $recetaService;
    private $recetaProductoService;

    public function __construct(ProductoService $productoService, RecetaService $recetaService, RecetaProductoService $recetaProductoService)
    {
        $this->productoService = $productoService;
        $this->recetaService = $recetaService;
        $this->recetaProductoService = $recetaProductoService;
    }

    public function edit(RecetaProducto $receta_producto)
    {
        try {
            return view('receta_producto.edit', [
                'receta_producto' => $receta_producto,
                'productos' => $this->productoService->getAll()
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function update(RecetaAddRequest $request, RecetaProducto $receta_producto)
    {
        try {
            $this->recetaProductoService->update($request->validated(), $receta_producto);
            return redirect()
                ->route('receta.show', $receta_producto->receta)
                ->with('success', 'Producto actualizado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(RecetaProducto $receta_producto)
    {
        try {
            $receta = $receta_producto->receta;
            $this->recetaProductoService->destroy($receta_producto);
            return redirect()
                ->route('receta.show', $receta)
                ->with('success', 'Producto borrado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store(RecetaAddRequest $request, Receta $receta)
    {
        try {
            $this->recetaProductoService->store($request->validated(), $receta);
            return redirect()
                ->route('receta.show', $receta)
                ->with('success', 'Producto agregado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
