<?php

namespace App\Http\Controllers;

use App\Http\Requests\producto\ProductoStoreRequest;
use App\Models\Producto;
use App\Services\AppService;
use App\Services\CategoriaService;
use App\Services\ProductoService;
use App\Services\UnidadMedidaService;

class ProductoController extends Controller
{
    private $productoService;
    private $categoriaService;
    private $unidadMedidaService;

    public function __construct(CategoriaService $categoriaService, UnidadMedidaService $unidadMedidaService, ProductoService $productoService, AppService $appService)
    {
        $appService->recount();
        $this->productoService = $productoService;
        $this->categoriaService = $categoriaService;
        $this->unidadMedidaService = $unidadMedidaService;
    }

    public function index()
    {
        try {
            $productos = $this->productoService->getAll();
            $categorias = $this->categoriaService->getAll();
            $unidadesMedida = $this->unidadMedidaService->getAll();
            return view('producto.index', [
                'productos' => $productos,
                'categorias' => $categorias,
                'unidadesMedida' => $unidadesMedida
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function create()
    {
        try {
            $categorias = $this->categoriaService->getAll();
            $unidadesMedida = $this->unidadMedidaService->getAll();
            return view('producto.create', [
                'categorias' => $categorias,
                'unidadesMedida' => $unidadesMedida
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store(ProductoStoreRequest $request)
    {
        try {
            $this->productoService->store($request->validated());
            return redirect()
                ->route('producto.index')
                ->with('success', 'Producto creado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(Producto $producto)
    {
        try {
            $categorias = $this->categoriaService->getAll();
            $unidadesMedida = $this->unidadMedidaService->getAll();
            return view('producto.edit', [
                'producto' => $producto,
                'categorias' => $categorias,
                'unidadesMedida' => $unidadesMedida
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function update(ProductoStoreRequest $request, Producto $producto)
    {
        try {
            $this->productoService->update($request->validated(), $producto);
            return redirect()
                ->route('producto.edit', $producto)
                ->with('success', 'Producto actualizado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(Producto $producto)
    {
        try {
            $this->productoService->destroy($producto);
            return redirect()
                ->route('producto.index')
                ->with('success', 'Producto borrado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
