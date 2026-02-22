<?php

namespace App\Http\Controllers;

use App\Http\Requests\receta\RecetaAddRequest;
use App\Http\Requests\receta\RecetaStore1Request;
use App\Http\Requests\receta\RecetaUpdateProductoRequest;
use App\Models\Receta;
use App\Services\ProductoService;
use App\Services\RecetaService;

class RecetaController extends Controller
{
    private $productoService;
    private $recetaService;

    public function __construct(ProductoService $productoService, RecetaService $recetaService)
    {
        $this->productoService = $productoService;
        $this->recetaService = $recetaService;
    }

    public function index()
    {
        try {
            return view('receta.index', [
                'recetas' => $this->recetaService->getAll()
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store1(RecetaStore1Request $request)
    {
        try {
            $this->recetaService->store1($request->validated());
            return redirect()
                ->route('receta.productos');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function productos()
    {
        try {
            return view('receta.productos', [
                'productos' => $this->productoService->getAll()
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function add(RecetaAddRequest $request)
    {
        try {
            $this->recetaService->addProducto($request->validated());
            return redirect()
                ->route('receta.productos');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store2()
    {
        try {
            $this->recetaService->store2();
            return redirect()
                ->route('receta.index')
                ->with('success', 'Receta creada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function updateNombre(RecetaStore1Request $request)
    {
        try {
            $this->recetaService->updateNombre($request->validated());
            return redirect()
                ->route('receta.productos')
                ->with('success', 'Nombre de receta actualizado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function editProducto($nombre)
    {
        try {
            return view('receta.edit_producto', [
                'nombre' => $nombre,
                'productos' => $this->productoService->getAll()
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function updateProducto(RecetaUpdateProductoRequest $request, $nombre)
    {
        try {
            $this->recetaService->updateProducto($request->validated(), $nombre);
            return redirect()
                ->route('receta.productos')
                ->with('success', 'Producto actualizado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroyProducto($nombre)
    {
        try {
            $this->recetaService->destroyProducto($nombre);
            return redirect()
                ->route('receta.productos')
                ->with('success', 'Producto borrado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(Receta $receta)
    {
        try {
            return view('receta.show', [
                'receta' => $receta,
                'productos' => $this->productoService->getAll()
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroyReceta(Receta $receta)
    {
        try {
            $this->recetaService->destroyReceta($receta);
            return redirect()
                ->route('receta.index')
                ->with('success', 'Receta borrada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
