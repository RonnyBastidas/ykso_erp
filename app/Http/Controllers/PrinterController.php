<?php

namespace App\Http\Controllers;

use App\Models\MesaSesion;
use App\Models\Pedido;
use App\Services\EmpresaService;
use Illuminate\Support\Facades\Auth;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\Printer;

class PrinterController extends Controller
{
    private $printerSala;

    private $printerConcina;

    private $userName;

    private $empresaService;

    public function __construct(EmpresaService $empresaService)
    {
        /* $this->printerConcina = new Printer(new NetworkPrintConnector('192.168.1.30', 9100)); */
        $this->userName = Auth::user()->name;
        $this->empresaService = $empresaService;
    }

    public function ticket(MesaSesion $mesaSesion)
    {
        $pedidos = Pedido::where('mesa_sesion_id', $mesaSesion->id)->get();

        $importe_base = $pedidos->sum('importe_base');
        $impuestos = $pedidos->sum('impuestos');
        $importe_total = $pedidos->sum('importe_total');

/*         foreach ($pedidos as $pedido) {
            foreach ($pedido->pedidos_linea as $linea) {
                $importe_base += $linea->subtotal;
                $impuestos = $linea->total - $linea->subtotal;
                $importe_total = $linea->total;
            }
        } */

        $this->printerSala = new Printer(new FilePrintConnector('/dev/usb/lp2'));
        $this->printerSala->setTextSize(1, 1);

        $this->printerSala->text('MESA: '.$mesaSesion->mesa->nombre."\n");
        $this->printerSala->text('ASISTENTE: '.$this->userName."\n");
        $this->printerSala->feed(1);

        $this->printerSala->text('BASE: '.$importe_base."\n");
        $this->printerSala->text('IVA: '.$impuestos."\n");
        $this->printerSala->text('TOTAL: '.$importe_total."\n");
        $this->printerSala->feed(1);

        $this->printerSala->feed(1);
        $this->printerSala->text("--- PRODUCTOS ---\n");
        $this->printerSala->feed(1);

        foreach ($pedidos as $pedido) {
            foreach ($pedido->pedidos_linea as $linea) {

                $this->printerSala->text('ITEM: '.$linea->carta->nombre."\n");
                $this->printerSala->text('CANTIDAD: '.$linea->cantidad."\n");
                $this->printerSala->text('PRECIO UNIDAD: '.$linea->precio_unitario."\n");
                $this->printerSala->text('IVA: '.$linea->impuesto."\n");
                $this->printerSala->text('SUBTOTAL: '.$linea->subtotal."\n");
                $this->printerSala->text('TOTAL: '.$linea->total."\n");
                $this->printerSala->text("________________\n");
            }
        }

        $this->printerSala->feed(5);
        $this->printerSala->cut();
        $this->printerSala->close();

        return redirect()
            ->route('mesa.show', $mesaSesion->mesa);

    }
}
