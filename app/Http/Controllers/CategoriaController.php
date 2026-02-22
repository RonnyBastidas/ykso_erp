<?php

namespace App\Http\Controllers;

use App\Http\Requests\categoria\CategoriaRequest;
use App\Models\Categoria;
use App\Services\AppService;
use App\Services\CategoriaService;

class CategoriaController extends Controller
{
    private $categoriaService;

    public function __construct(CategoriaService $categoriaService)
    {
        $this->categoriaService = $categoriaService;
    }

    public function index()
    {
        try {
            $categorias = $this->categoriaService->getAll();
            return view('categoria.index', [
                'categorias' => $categorias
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
            return view('categoria.create');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store(CategoriaRequest $request)
    {
        try {
            $this->categoriaService->store($request->validated());
            return redirect()
                ->route('categoria.index')
                ->with('success', 'Categoria creada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(Categoria $categoria)
    {
        try {
            return view('categoria.edit', [
                'categoria' => $categoria
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function update(CategoriaRequest $request, Categoria $categoria)
    {
        try {
            $categoria =  $this->categoriaService->update($request->validated(), $categoria);
            return redirect()
                ->route('categoria.edit', $categoria)
                ->with('success', 'Categoria actualizada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(Categoria $categoria)
    {
        try {
            $this->categoriaService->destroy($categoria);
            return redirect()
                ->route('categoria.index')
                ->with('success', 'Categoria borrada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
