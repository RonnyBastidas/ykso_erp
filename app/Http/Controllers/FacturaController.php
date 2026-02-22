<?php

namespace App\Http\Controllers;

use App\Http\Requests\factura\FacturaStoreRequest;
use App\Http\Requests\factura\LineaStoreRequest;
use App\Http\Requests\factura\VentaUpdateRequest;
use App\Models\Factura;
use App\Services\EmpresaService;
use App\Services\EstadoFacturaService;
use App\Services\FacturaService;
use App\Services\IsoService;
use App\Services\MetodoPagoService;
use App\Services\ProductoService;

class FacturaController extends Controller
{
    private $facturaService;

    private $isoService;

    private $estadoFacturaService;

    private $metodoPagoService;

    private $productoService;

    private $empresaService;

    public function __construct(
        FacturaService $facturaService,
        IsoService $isoService,
        EstadoFacturaService $estadoFacturaService,
        MetodoPagoService $metodoPagoService,
        ProductoService $productoService,
        EmpresaService $empresaService
    ) {
        $this->facturaService = $facturaService;
        $this->isoService = $isoService;
        $this->estadoFacturaService = $estadoFacturaService;
        $this->metodoPagoService = $metodoPagoService;
        $this->productoService = $productoService;
        $this->empresaService = $empresaService;
    }

    public function index()
    {
        try {
            $facturas = $this->facturaService->getAll();

            return view('factura.index', [
                'facturas' => $facturas,
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function createStep1()
    {
        try {
            $metodosPago = $this->metodoPagoService->getAll();
            $isos = $this->isoService->getAll();
            $estadosFactura = $this->estadoFacturaService->getAll();
            $empresa = $this->empresaService->getDatosGenerales();

            return view('factura.createStep1', [
                'isos' => $isos,
                'estadosFactura' => $estadosFactura,
                'metodosPago' => $metodosPago,
                'empresa' => $empresa,
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function editStep1()
    {
        try {
            $metodosPago = $this->metodoPagoService->getAll();
            $isos = $this->isoService->getAll();
            $estadosFactura = $this->estadoFacturaService->getAll();

            return view('factura.editStep1', [
                'isos' => $isos,
                'estadosFactura' => $estadosFactura,
                'metodosPago' => $metodosPago,
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function storeFacturaSession(FacturaStoreRequest $request)
    {
        try {
            $this->facturaService->checkStep1($request->validated());

            return redirect()
                ->route('factura.createStep2');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function updateFacturaSession(FacturaStoreRequest $request)
    {
        try {
            $this->facturaService->updateStep1($request->validated());

            return redirect()
                ->route('factura.createStep2')
                ->with('success', 'Paso 1 acutalizado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function createStep2()
    {
        try {
            $productos = $this->productoService->getAll();

            return view('factura.createStep2', [
                'productos' => $productos,
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function storeLineSession(LineaStoreRequest $request)
    {
        try {
            $this->facturaService->storeLinea($request->validated());

            return redirect()
                ->route('factura.createStep2');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function editLineSession($index)
    {
        try {
            return view('factura.editLine', [
                'linea' => session('factura.lineas')[$index],
                'indexActual' => $index,
                'productos' => $this->productoService->getAll(),
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function updateLineSession(LineaStoreRequest $request, $index)
    {
        try {
            $this->facturaService->updateLinea($request->validated(), $index);

            return redirect()
                ->route('factura.createStep2')
                ->with('success', 'Línea '.$index + 1 .' actualizada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store($tipo)
    {
        try {
            $this->facturaService->store($tipo);

            return redirect()
                ->route('factura.index')
                ->with('success', 'Factura creada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(Factura $factura)
    {
        try {
            return view('factura.show', [
                'factura' => $factura,
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function lineaDestroy($index)
    {
        try {
            $this->facturaService->lineaDestroy($index);

            return redirect()
                ->route('factura.createStep2')
                ->with('success', 'Línea '.$index + 1 .' borrada.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function ventaUpdate(VentaUpdateRequest $request,Factura $factura)
    {
        try {
            $this->facturaService->ventaUpdate($request->validated(),$factura);

            return redirect()
                ->route('factura.show',$factura)
                ->with('success', 'Datos del cliente agregados.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
