<?php

namespace App\Services;

use App\Models\Carta;
use App\Models\Mesa;
use App\Models\MesaSesion;
use App\Models\Pedido;
use App\Models\PedidoComentario;
use App\Models\PedidoLinea;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\Printer;

class PedidoService
{
    public function putPedidoSession($mesaSesionId)
    {
        $this->_putPedidoSession($mesaSesionId);
    }

    public function addLine(Carta $elemento_carta, $mesaSesionId)
    {
        $this->_checkSession($mesaSesionId);
        $this->_addLine($elemento_carta, $mesaSesionId);
    }

    public function deleteLine(Carta $elemento_carta, $mesaSesionId)
    {
        $this->_checkSession($mesaSesionId);
        $this->_deleteLine($elemento_carta, $mesaSesionId);
    }

    public function deleteLineComplete(Carta $elemento_carta, $mesaSesionId)
    {
        $this->_checkSession($mesaSesionId);

        $carta = session("pedido$mesaSesionId.carta");
        unset($carta[$elemento_carta->id]);

        session()->put("pedido$mesaSesionId.carta", $carta);
    }

    public function destroySession($mesaSesionId)
    {
        $this->_destroySession($mesaSesionId);
    }

    public function addComentario(array $data, $mesaSesionId)
    {
        $this->_checkSession($mesaSesionId);
        $this->_addComentario($data, $mesaSesionId);
    }

    public function deleteComentario($mesaSesionId, $comentario_index)
    {
        $this->_checkSession($mesaSesionId);
        $this->_deleteComentario($mesaSesionId, $comentario_index);
    }

    public function pedidoDestroy($mesaSesionId)
    {
        $this->_destroySession($mesaSesionId);
    }

    public function store(Mesa $mesa, $userName)
    {
        $this->_checkSession($mesa->sesionActiva->id);
        $pedido = $this->_storePedido($mesa, $mesa->sesionActiva->id);

        $this->_storePedidoLines($mesa->sesionActiva->id, $pedido);
        $this->_storePedidoComentarios($mesa->sesionActiva->id, $pedido);
        $this->_printBebidas($mesa->sesionActiva->id, $mesa, $userName);
        $this->_printComidas($mesa->sesionActiva->id, $mesa, $userName);
        $this->_destroySession($mesa->sesionActiva->id);
    }

    public function getByMesaSesionActivaId($mesaSesionId)
    {
        return $this->_getByMesaSesionActivaId($mesaSesionId);
    }

    public function pay(Mesa $mesa)
    {
        $this->_pedidoPagado($mesa->sesionActiva);
    }

    //
    private function _printComidas($mesaSesionId, $mesa, $userName)
    {
        $productos = collect(session("pedido$mesaSesionId.carta"));
            $comidas = $productos->where('tipo_id', '!=', 2);
            $comentarios = collect(session("pedido$mesaSesionId.comentarios"));

            $connector = new NetworkPrintConnector('192.168.1.30', 9100);
            $printer = new Printer($connector);

            $printer->setTextSize(2, 2);
            $printer->text(now()->format('H:i')."\n");
            $printer->feed(1);

            $printer->text($mesa->nombre."\n");
            $printer->feed(1);

            $printer->text($userName."\n");
            $printer->feed(3);

            foreach ($comidas as $comida) {

                $printer->text('x'.$comida['cantidad'].' - '.$comida['nombre']."\n");
                $printer->feed(3);

            }

            $printer->feed(3);
            $printer->text("________________\n");
            $printer->feed(1);

            foreach ($comentarios as $comentario) {

                $printer->text('- '.$comentario."\n");
                $printer->feed(1);

            }

            $printer->cut();
            $printer->close();
    }

    private function _printBebidas($mesaSesionId, $mesa, $userName)
    {
        $productos = collect(session("pedido$mesaSesionId.carta"));
            $bebidas = $productos->where('tipo_id', 2);
            $comentarios = collect(session("pedido$mesaSesionId.comentarios"));

            $connector1 = new FilePrintConnector('/dev/usb/lp2');
            $printer = new Printer($connector1);

            $printer->setTextSize(2, 2);

            $printer->text(now()->format('H:i')."\n");
            $printer->feed(1);
            $printer->text($mesa->nombre."\n");
            $printer->feed(1);
            $printer->text($userName."\n");
            $printer->feed(3);

            foreach ($bebidas as $bebida) {

                $printer->text('x'.$bebida['cantidad'].' - '.$bebida['nombre']."\n");
                $printer->feed(3);
            }

            $printer->feed(3);
            $printer->text("________________\n");
            $printer->feed(1);

            foreach ($comentarios as $comentario) {

                $printer->text('- '.$comentario."\n");
                $printer->feed(1);

            }

            $printer->feed(7);
            $printer->text("________________\n");
            $printer->cut();
            $printer->close();
    }

    private function _pedidoPagado(MesaSesion $mesaSesion)
    {
        foreach ($mesaSesion->pedidos as $pedido) {
            $update = $pedido->update([
                'estado' => 'Pagada',
            ]);

            if (! $update) {
                throw new \Exception('Error al actualizar el pedido a pagado.');
            }
        }
    }

    private function _getByMesaSesionActivaId($mesaSesionId)
    {
        return Pedido::where('mesa_sesion_id', $mesaSesionId)->get();
    }

    private function _storePedidoComentarios($mesaSesionId, $pedido)
    {
        foreach (session("pedido$mesaSesionId.comentarios") as $comentario) {

            $nuevoComentario = PedidoComentario::create([
                'pedido_id' => $pedido->id,
                'comentario' => $comentario,
            ]);

            if (! $nuevoComentario) {
                throw new \Exception('Error al guardar un comentario del pedido.');
            }
        }
    }

    private function _storePedidoLines($mesaSesionId, $pedido)
    {
        foreach (session("pedido$mesaSesionId.carta") as $carta) {
            $nuevaLinea = PedidoLinea::create([
                'pedido_id' => $pedido->id,
                'carta_id' => $carta['carta_id'],
                'cantidad' => $carta['cantidad'],
                'precio_unitario' => $carta['precio_unitario'],
                'impuesto' => $carta['impuesto'],
                'subtotal' => $carta['precio_neto'],
                'total' => $carta['precio_total'],
            ]);

            if (! $nuevaLinea) {
                throw new \Exception('Error al guardar una linea del pedido.');
            }
        }
    }

    private function _storePedido($mesa, $mesaSesionId)
    {
        $precioNeto = array_sum(array_column(session("pedido$mesaSesionId.carta"), 'precio_neto'));
        $precioTotal = array_sum(array_column(session("pedido$mesaSesionId.carta"), 'precio_total'));

        $nuevoPedido = Pedido::create([
            'mesa_sesion_id' => $mesaSesionId,
            'importe_base' => $precioNeto,
            'importe_total' => $precioTotal,
            'impuestos' => $precioTotal - $precioNeto,
            'estado' => 'Pendiente',
        ]);
        if (! $nuevoPedido) {
            throw new \Exception('Error al guardar el pedido.');
        }

        return $nuevoPedido;
    }

    private function _deleteComentario($mesaSesionId, $comentario_index)
    {
        $comentarios = session("pedido$mesaSesionId.comentarios");
        unset($comentarios[$comentario_index]);
        session()->put("pedido$mesaSesionId.comentarios", $comentarios);
    }

    private function _addComentario($data, $mesaSesionId)
    {
        $comentarios = session("pedido$mesaSesionId.comentarios");
        $comentarios[] = $data['comentario'];
        session()->put("pedido$mesaSesionId.comentarios", $comentarios);
    }

    private function _deleteLine($elemento_carta, $mesaSesionId)
    {
        $carta = session("pedido$mesaSesionId.carta");
        $carta[$elemento_carta->id]['cantidad'] -= 1;
        $carta[$elemento_carta->id]['precio_neto'] -= $elemento_carta->precio_venta;
        $carta[$elemento_carta->id]['precio_total'] -= $elemento_carta->precio_venta_con_impuesto;

        if ($carta[$elemento_carta->id]['cantidad'] == 0) {
            unset($carta[$elemento_carta->id]);
        }

        session()->put("pedido$mesaSesionId.carta", $carta);
    }

    private function _destroySession($mesaSesionId)
    {
        if (session("pedido$mesaSesionId")) {
            session()->forget("pedido$mesaSesionId");
        }
    }

    private function _checkSession($mesaSesionId)
    {
        if (! session("pedido$mesaSesionId")) {
            throw new \Exception('Error al agregar el elemento carta.');
        }
    }

    private function _addLine($elemento_carta, $mesaSesionId)
    {
        $carta = session("pedido$mesaSesionId.carta");
        if (! isset($carta[$elemento_carta->id])) {
            $carta[$elemento_carta->id] = [
                'nombre' => $elemento_carta->nombre,
                'carta_id' => $elemento_carta->id,
                'tipo_id' => $elemento_carta->tipo_id,
                'cantidad' => 1,
                'precio_unitario' => $elemento_carta->precio_venta,
                'precio_neto' => $elemento_carta->precio_venta,
                'precio_total' => $elemento_carta->precio_venta_con_impuesto,
                'impuesto' => $elemento_carta->impuesto,
            ];
        } else {
            $carta[$elemento_carta->id]['cantidad'] += 1;
            $carta[$elemento_carta->id]['precio_neto'] += $elemento_carta->precio_venta;
            $carta[$elemento_carta->id]['precio_total'] += $elemento_carta->precio_venta_con_impuesto;
        }
        session()->put("pedido$mesaSesionId.carta", $carta);
    }

    private function _putPedidoSession($mesaSesionId)
    {
        if (! session()->has('pedido'.$mesaSesionId)) {
            session()->put('pedido'.$mesaSesionId, [
                'mesa_sesion_id' => $mesaSesionId,
                'importe_base' => 0.00,
                'importe_total' => 0.00,
                'impuestos' => 0.00,
                'carta' => [],
                'comentarios' => [],
            ]);
        }
    }
}
