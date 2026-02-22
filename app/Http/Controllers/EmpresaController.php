<?php

namespace App\Http\Controllers;

use App\Http\Requests\empresa\EmpresaRequest;
use App\Models\Empresa;
use App\Services\EmpresaService;
use App\Services\IsoService;
use App\Services\UserService;

class EmpresaController extends Controller
{
    private $empresaService;
    private $isoService;
    private $userService;

    public function __construct(EmpresaService $empresaService, IsoService $isoService, UserService $userService)
    {
        $this->empresaService = $empresaService;
        $this->isoService = $isoService;
        $this->userService = $userService;
    }

    public function index()
    {
        try {
            $empresa = $this->empresaService->getDatosGenerales();
            $liquidacion = $this->empresaService->getDatosLiquidacion();
            $usuarios = $this->userService->getAll();
            return view('empresa.index', [
                'empresa' => $empresa,
                'liquidacion' => $liquidacion,
                'usuarios' => $usuarios
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(Empresa $empresa)
    {
        try {
            $isos = $this->isoService->getAll();
            return view('empresa.edit', [
                'empresa' => $empresa,
                'isos' => $isos
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function update(EmpresaRequest $request, Empresa $empresa)
    {
        try {
            $empresa =  $this->empresaService->update($request->validated(), $empresa);
            return redirect()
                ->route('empresa.edit', $empresa)
                ->with('success', 'Datos generales actualizados.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
