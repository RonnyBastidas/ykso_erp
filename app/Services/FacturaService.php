<?php

namespace App\Services;

use App\Models\Empresa;
use App\Models\Factura;
use App\Models\Iso;
use App\Models\Linea;
use App\Models\Liquidacion;
use App\Models\MesaSesion;
use App\Models\Producto;
use Carbon\Carbon;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\Printer;

class FacturaService
{
    private $factura;

    private $response;

    private $empresaService;

    public function __construct(EmpresaService $empresaService)
    {
        $this->empresaService = $empresaService;
    }

    public function getAll()
    {
        $this->_getAll();

        return $this->response;
    }

    public function checkStep1(array $data)
    {
        $this->facturaExists($data['numero_factura'], $data['cifnif_emisor']);
        $this->checkDate($data['fecha_emision']);
        $this->checkISO(strtoupper($data['moneda']));
        $this->createFacturaSession($data);
    }

    public function updateStep1(array $data)
    {
        $this->checkSession();
        $this->facturaExists($data['numero_factura'], $data['cifnif_emisor']);
        $this->checkDate($data['fecha_emision']);
        $this->checkISO(strtoupper($data['moneda']));
        $this->updateFacturaSession($data);
    }

    public function storeLinea(array $data)
    {
        $this->checkSession();
        $data = $this->recalculateLinea($data);
        $this->recalculateFactura($data);
        $data = $this->putProductoNombre($data);
        $this->storeLineSession($data);
    }

    public function updateLinea(array $data, $index)
    {
        $this->checkSession();
        $data = $this->recalculateLinea($data);
        $this->fixFactura($index);
        $this->recalculateFactura($data);
        $data = $this->putProductoNombre($data);
        $this->updateLineSession($data, $index);
    }

    public function store($tipo)
    {
        $this->checkSession();
        $this->storeFactura($tipo);
        $this->liquidacion($tipo);
        $this->_storeLinea();
        $this->deleteSession();
    }

    public function lineaDestroy($index)
    {
        $this->fixFactura($index);
        $this->_lineaDestroy($index);
    }

    public function storePedido(MesaSesion $mesaSesion, $metodo_pago, $userName)
    {
        $factura = $this->_storeFacturaPedido($mesaSesion->pedidos, $this->empresaService->getDatosGenerales(), $metodo_pago);
        $this->_storeLineasPedido($mesaSesion->pedidos, $factura);
        //$this->_printTicket($factura, $mesaSesion, $userName);
    }

    public function ventaUpdate(array $data, Factura $factura)
    {
        $this->_ventaUpdate($data, $factura);
    }

    //

    private function _printTicket($factura, $mesaSesion, $userName)
    {
        $connector1 = new FilePrintConnector('/dev/usb/lp0');
        $printer = new Printer($connector1);

        $printer->setTextSize(1, 1);

        $printer->text('MESA: '.$mesaSesion->mesa->nombre."\n");
        $printer->text('ASISTENTE: '.$userName."\n");
        $printer->feed(1);

        $printer->text('Nº TICKET: '.$factura->numero_factura."\n");
        $printer->text('FECHA: '.$factura->fecha_emision."\n");
        $printer->text('LUGAR: '.$factura->domicilio_emisor."\n");
        $printer->feed(1);

        $printer->text('BASE: '.$factura->importe_base."\n");
        $printer->text('IVA: '.$factura->impuestos."\n");
        $printer->text('TOTAL: '.$factura->importe_total."\n");
        $printer->feed(1);

        $printer->text('MÉTODO: '.$factura->metodo_pago."\n");

        $printer->feed(3);
        $printer->text("________________\n");

        $printer->text("--- PRODUCTOS ---\n");
        $printer->feed(3);

        foreach ($factura->lineas as $linea) {

            $printer->text('ITEM: '.$linea->producto->nombre."\n");
            $printer->text('CANTIDAD: '.$linea->cantidad."\n");
            $printer->text('PRECIO UNIDAD: '.$linea->precio_unitario."\n");
            $printer->text('IVA: '.$linea->impuesto."\n");
            $printer->text('SUBTOTAL: '.$linea->precio_unitario."\n");
            $printer->text('TOTAL: '.$linea->impuesto."\n");
            $printer->text("________________\n");
        }

        $printer->feed(5);
        $printer->cut();
        $printer->close();
    }

    private function _ventaUpdate($data, $factura)
    {
        $update = $factura->update([
            'nombre_cliente' => $data['nombre_cliente'],
            'cifnif_cliente' => $data['cifnif_cliente'],
            'domicilio_cliente' => $data['domicilio_cliente'],
        ]);

        if (! $update) {
            throw new \Exception('Error al actualizar la factura con los datos del cliente.');
        }
    }

    private function _storeLineasPedido($mesaSesionPedidos, $factura)
    {
        foreach ($mesaSesionPedidos as $pedido) {
            foreach ($pedido->pedidos_linea as $linea) {
                $nuevaLinea = Linea::create([
                    'factura_id' => $factura->id,
                    'producto_id' => $linea->carta->id,
                    'cantidad' => $linea->cantidad,
                    'precio_unitario' => $linea->precio_unitario,
                    'descuento' => $linea->descuento,
                    'impuesto' => $linea->impuesto,
                    'subtotal' => $linea->subtotal,
                    'total' => $linea->total,
                ]);

                if (! $nuevaLinea) {
                    throw new \Exception('Error al crear la linea desde la linea de pedido.');
                }
            }
        }
    }

    private function _storeFacturaPedido($mesaSesionPedidos, Empresa $datosGenerales, $metodo_pago)
    {
        $nuevaFactura = new Factura;
        $nuevaFactura->numero_factura = 'empty';
        $nuevaFactura->fecha_emision = today();
        $nuevaFactura->nombre_emisor = $datosGenerales->nombre;
        $nuevaFactura->cifnif_emisor = $datosGenerales->cifnif;
        $nuevaFactura->domicilio_emisor = $datosGenerales->domicilio;
        $nuevaFactura->nombre_cliente = 'Consumidor final';
        $nuevaFactura->cifnif_cliente = 'Consumidor final';
        $nuevaFactura->domicilio_cliente = 'Sin domicilio';
        $nuevaFactura->importe_base = 0.00;
        $nuevaFactura->importe_total = 0.00;
        $nuevaFactura->impuestos = 0.00;
        $nuevaFactura->metodo_pago = $metodo_pago;
        $nuevaFactura->moneda = $datosGenerales->moneda;
        $nuevaFactura->moneda = 'Pagada';
        $nuevaFactura->tipo = 'venta';

        foreach ($mesaSesionPedidos as $pedido) {
            $nuevaFactura->importe_base += $pedido->importe_base;
            $nuevaFactura->importe_total += $pedido->importe_total;
            $nuevaFactura->impuestos += $pedido->impuestos;
        }
        $nuevaFactura->save();

        $numero_factura = str_pad($nuevaFactura->id, 9, '0', STR_PAD_LEFT);
        $nuevaFactura->numero_factura = $numero_factura;
        $nuevaFactura->save();

        return $nuevaFactura;
    }

    private function _lineaDestroy($index)
    {
        $lineas = session('factura.lineas');
        unset($lineas[$index]);
        session()->put('factura.lineas', $lineas);
    }

    private function facturaExists($numeroFactura, $cifNifEmisor): void
    {
        $exists = Factura::where('numero_factura', $numeroFactura)->where('cifnif_emisor', $cifNifEmisor)->exists();
        if ($exists) {
            throw new \Exception('Ya existe una factura que tiene el mismo número y emisor.');
        }
    }

    private function checkDate($fechaEmision): void
    {
        $fechaCarbon = Carbon::parse($fechaEmision);
        if ($fechaCarbon->gte(Carbon::tomorrow())) {
            throw new \Exception('No puede usar una fecha de mañana en adelante.');
        }
    }

    private function checkISO($moneda): void
    {
        $exists = Iso::where('iso', $moneda)->exists();
        if (! $exists) {
            throw new \Exception('No existe esta moneda.');
        }
    }

    private function createFacturaSession(array $data): void
    {
        if (! session()->has('factura')) {
            session()->put('factura', [
                'numero_factura' => $data['numero_factura'],
                'fecha_emision' => $data['fecha_emision'],
                'nombre_emisor' => $data['nombre_emisor'],
                'cifnif_emisor' => $data['cifnif_emisor'],
                'domicilio_emisor' => $data['domicilio_emisor'],
                'nombre_cliente' => $data['nombre_cliente'],
                'cifnif_cliente' => $data['cifnif_cliente'],
                'domicilio_cliente' => $data['domicilio_cliente'],
                'importe_base' => 0.0,
                'importe_total' => 0.0,
                'impuestos' => 0.0,
                'metodo_pago' => $data['metodo_pago'],
                'moneda' => $data['moneda'],
                'estado' => $data['estado'],
                'lineas' => [],
            ]);
        }
    }

    private function updateFacturaSession(array $data): void
    {
        $factura = session('factura', []);

        session()->put('factura', array_merge($factura, [
            'numero_factura' => $data['numero_factura'],
            'fecha_emision' => $data['fecha_emision'],
            'nombre_emisor' => $data['nombre_emisor'],
            'cifnif_emisor' => $data['cifnif_emisor'],
            'domicilio_emisor' => $data['domicilio_emisor'],
            'nombre_cliente' => $data['nombre_cliente'],
            'cifnif_cliente' => $data['cifnif_cliente'],
            'domicilio_cliente' => $data['domicilio_cliente'],
            'metodo_pago' => $data['metodo_pago'],
            'moneda' => $data['moneda'],
            'estado' => $data['estado'],
        ]));
    }

    private function checkSession(): void
    {
        if (! session('factura')) {
            throw new \Exception('Error en la creación de la factura.');
        }
    }

    private function recalculateLinea($data)
    {
        $subtotal = (float) $data['precio_unitario'] * (float) $data['cantidad'];
        $descuento = (float) ($data['descuento'] ?? 0);
        $impuesto = (float) ($data['impuesto'] ?? 0);

        $total = $subtotal - ($subtotal * ($descuento / 100));
        $total = $total * (1 + $impuesto / 100);

        $data['subtotal'] = round($subtotal, 2);
        $data['total'] = round($total, 2);

        return $data;
    }

    private function recalculateFactura($data)
    {
        $nuevoImporteBase = session('factura.importe_base') + $data['subtotal'];
        $nuevoImporteTotal = session('factura.importe_total') + $data['total'];
        $nuevoImpuesto = session('factura.impuestos') + ($data['total'] - $data['subtotal']);

        session()->put('factura.importe_base', $nuevoImporteBase);
        session()->put('factura.importe_total', $nuevoImporteTotal);
        session()->put('factura.impuestos', $nuevoImpuesto);
    }

    private function fixFactura($index)
    {
        $linea = session('factura.lineas')[$index];

        $nuevoImporteBase = session('factura.importe_base') - $linea['subtotal'];
        $nuevoImporteTotal = session('factura.importe_total') - $linea['total'];
        $nuevoImpuesto = session('factura.impuestos') - ($linea['total'] - $linea['subtotal']);

        session()->put('factura.importe_base', $nuevoImporteBase);
        session()->put('factura.importe_total', $nuevoImporteTotal);
        session()->put('factura.impuestos', $nuevoImpuesto);
    }

    private function putProductoNombre($data)
    {
        $nombre = Producto::where('id', $data['producto_id'])->value('nombre');
        if (! $nombre) {
            throw new \Exception('No existe este producto o por lo menos ya no lo tienes registrado.');
        }
        $data['nombre'] = $nombre;

        return $data;
    }

    private function storeLineSession($data): void
    {
        $nuevasLineas = session('factura.lineas');
        $nuevasLineas[] = $data;
        session()->put('factura.lineas', $nuevasLineas);
    }

    private function updateLineSession($data, $index): void
    {
        $lineas = session('factura.lineas', []);
        $lineas[$index] = $data;
        session(['factura.lineas' => $lineas]);
    }

    private function storeFactura($tipo): void
    {
        $factura = session('factura');
        unset($factura['lineas']);
        $factura['tipo'] = $tipo;
        $this->factura = Factura::create($factura);
        if (! $this->factura) {
            throw new \Exception('Error en la creación de la factura.');
        }
    }

    private function liquidacion($tipo)
    {
        $liquidacion = Liquidacion::where('cerrado', false)->first();
        if (! $liquidacion) {
            throw new \Exception('Error al cargar tu liquidación.');
        }
        if ($tipo == 'compra') {
            $liquidacion->soportado += $this->factura->impuestos;
            $liquidacion->save();
        } else {
            $liquidacion->repercutido += $this->factura->impuestos;
            $liquidacion->save();
        }
    }

    private function _storeLinea(): void
    {
        $lineas = session('factura.lineas');
        foreach ($lineas as $linea) {
            $linea['factura_id'] = $this->factura->id;

            if (! Linea::create($linea)) {
                $this->factura->delete();
                throw new \Exception('Error en la creación de la factura.');
            }

            $producto = Producto::find($linea['producto_id']);

            if ($producto->precio_unitario < $linea['precio_unitario']) {
                $producto->precio_unitario = $linea['precio_unitario'];
            }

            if ($producto->impuesto < $linea['impuesto']) {
                $producto->impuesto = $linea['impuesto'];
            }

            $producto->cantidad += $linea['cantidad'];
            $producto->save();
        }
    }

    private function deleteSession(): void
    {
        session()->forget('factura');
    }

    private function _getAll(): void
    {
        $this->response = Factura::all();
    }
}
