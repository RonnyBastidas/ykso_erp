<?php

namespace App\Http\Controllers;

use App\Http\Requests\mesa\MesaRequest;
use App\Models\Mesa;
use App\Services\MesaService;
use Illuminate\Support\Facades\Auth;

class MesaController extends Controller
{
    private $mesaService;

    public function __construct(MesaService $mesaService)
    {
        $this->mesaService = $mesaService;
    }

    public function index()
    {
        try {
            return view('mesa.index', [
                'mesas' => $this->mesaService->getAll(),
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store(MesaRequest $request)
    {
        try {
            $this->mesaService->store($request->validated());

            return redirect()
                ->route('mesa.index')
                ->with('success', 'Mesa creada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function ocupar(Mesa $mesa)
    {
        try {
            $this->mesaService->ocupar($mesa, Auth::id());

            return redirect()
                ->route('mesa.show', $mesa)
                ->with('success', 'Esta mesa ahora está ocupada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(Mesa $mesa)
    {
        try {
            return view('mesa.sesion', [
                'mesa' => $mesa,
                'mesaSesionId' => $mesa->sesionActiva->id,
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroySesion(Mesa $mesa)
    {
        try {
            $this->mesaService->destroySesion($mesa);

            return redirect()
                ->route('mesa.index')
                ->with('success', 'Sesión cancelada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(Mesa $mesa)
    {
        try {
            $this->mesaService->destroy($mesa);

            return redirect()
                ->route('mesa.index')
                ->with('success', 'Mesa borrada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
