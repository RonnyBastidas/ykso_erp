@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Mesa <b>{{ $mesa->nombre }}</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('mesa.index') }}">Mesas disponibles</a>
                </li>
                <li class="breadcrumb-item active">{{ $mesa->nombre }}</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <!--DESKTOP-->
                    <div class="btn-group d-none d-md-inline-flex">
                        <button class="btn btn-danger" data-toggle="modal" data-target="#modal-sesion-delete">
                            Cancelar sesión
                        </button>

                        <button data-toggle="modal" data-target="#modal-pedido-pay" class="btn btn-success">
                            Pago finalizado
                        </button>

                        <a class="btn btn-warning" href="{{ route('printer.ticket', $mesa->sesionActiva) }}">
                            Ticket
                        </a>

                        <a class="btn btn-primary" href="{{ route('pedido.create', $mesa) }}">
                            {{ session("pedido$mesaSesionId") ? 'Continuar pedido' : ' Agregar pedido' }}
                        </a>

                    </div>

                    <!--MOBIL-->
                    <div class="btn-group-vertical w-100 d-md-none">

                        <a class="btn btn-primary" href="{{ route('pedido.create', $mesa) }}">
                            {{ session("pedido$mesaSesionId") ? 'Continuar pedido' : ' Agregar pedido' }}
                        </a>

                        <a class="btn btn-warning" href="{{ route('printer.ticket', $mesa->sesionActiva) }}">
                            Ticket
                        </a>

                        <button data-toggle="modal" data-target="#modal-pedido-pay" class="btn btn-success">
                            Pago finalizado
                        </button>

                        <button class="btn btn-danger" data-toggle="modal" data-target="#modal-sesion-delete">
                            Cancelar sesión
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        @if ($mesa->sesionActiva->pedidos->count() > 0)
            {{-- LISTA DE ELEMENTOS CARTA SELECCIONADOS --}}
            <div class="col-12 col-sm-4 col-md-4 col-lg-4">

                <div class="info-box">
                    <span class="info-box-icon bg-olive">
                        <i class="fas fa-euro-sign"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">Total de cuenta</span>
                        <span class="info-box-number">
                            {{ number_format($mesa->sesionActiva->pedidos->sum('importe_total'), 2) }} €
                        </span>
                    </div>
                </div>

                @foreach ($mesa->sesionActiva->pedidos as $pedido)
                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">Pedido {{ $loop->iteration }}</h3>
                        </div>

                        <div class="card-body p-0">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th class="text-center">Precio</th>
                                        <th class="text-center">Cantidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pedido->pedidos_linea as $linea)
                                        <tr>
                                            <td>{{ $linea->carta->nombre }}</td>
                                            <td class="text-center">{{ $linea->total }}</td>
                                            <td class="text-center">{{ $linea->cantidad }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="text-lime">
                                        <th>TOTAL</th>
                                        <th class="text-center" colspan="2">
                                            {{ $pedido->importe_total }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- AYUDANTE DE PAGO EN EFECTIVO --}}
            <div class="col-12 col-sm-8 col-md-8 col-lg-8">
                <div class="card">

                    <div class="card-body text-center">
                        <div class="form-group">
                            <label for="devolver">A devolver</label>
                            <input type="number" class="form-control form-control-border text-center" id="devolver"
                                name="devolver" disabled value="0">
                        </div>

                        <div class="form-group">
                            <label for="falta">Falta</label>
                            <input type="number" class="form-control form-control-border text-center" id="falta"
                                name="falta" disabled value="{{ $mesa->sesionActiva->pedidos->sum('importe_total') }}">
                        </div>

                        <div class="form-group">
                            <label for="recibido">Dinero recibido</label>
                            <input type="number" class="form-control form-control-border text-center" id="recibido"
                                name="recibido" placeholder="Puedes usar los botones o el teclado">
                        </div>
                    </div>
                </div>


                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Billetes</h3>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-6 col-sm-2 col-md-2">
                                <div class="info-box bg-olive" id="btn-5-euros" data-value="5">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>5</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-2 col-md-2">

                                <div class="info-box bg-olive" id="btn-10-euros" data-value="10">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>10</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-2 col-md-2">

                                <div class="info-box bg-olive" id="btn-20-euros" data-value="20">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>20</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-2 col-md-2">

                                <div class="info-box bg-olive" id="btn-50-euros" data-value="50">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>50</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-2 col-md-2">

                                <div class="info-box bg-olive" id="btn-100-euros" data-value="100">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>100</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-2 col-md-2">
                                <div class="info-box bg-olive" id="btn-200-euros" data-value="200">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>200</b></span>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Monedas</h3>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-4 col-sm-1 col-md-1">

                                <div class="info-box bg-orange" id="btn-1-centimo" data-value="0.01">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>1</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-4 col-sm-1 col-md-1">
                                <div class="info-box bg-orange" id="btn-2-centimo" data-value="0.02">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>2</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-4 col-sm-1 col-md-1">

                                <div class="info-box bg-orange" id="btn-5-centimo" data-value="0.05">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>5</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-4 col-sm-1 col-md-1">

                                <div class="info-box bg-orange" id="btn-10-centimo" data-value="0.10">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>10</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-4 col-sm-1 col-md-1">

                                <div class="info-box bg-orange" id="btn-20-centimo" data-value="0.20">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>20</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-4 col-sm-1 col-md-1">

                                <div class="info-box bg-orange" id="btn-50-centimo" data-value="0.50">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>50</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-4 col-sm-1 col-md-1">

                                <div class="info-box bg-white" id="btn-1-euros" data-value="1">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>1</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-4 col-sm-1 col-md-1">

                                <div class="info-box bg-white" id="btn-2-euros" data-value="2">
                                    <div class="info-box-content">

                                        <span class="info-box-text"><b>2</b></span>

                                    </div>
                                </div>
                            </div>

                            <div class="col-8 col-sm-4 col-md-4">

                                <div class="info-box bg-danger" id="btn-resetear">
                                    <div class="info-box-content">

                                        <span class="info-box-text text-center"><b>RESETEAR</b></span>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @endif

    </div>

    <div class="modal fade" id="modal-sesion-delete">
        <div class="modal-dialog">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h4 class="modal-title">Confirmar cancelación</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p>¿Estás seguro de que deseas cancelar esta sesión?</p>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('mesa.sesion.destroy', $mesa) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Si</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <div class="modal" id="modal-pedido-pay">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h4 class="modal-title">Confirmando</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p>¿Cual fue el método de pago usado?</p>
                </div>

                <div class="modal-footer justify-content-between">

                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>

                    <div class="btn-group">
                        <a href="{{ route('pedido.pay', ['mesa' => $mesa, 'metodo_pago' => 'Efectivo']) }}"
                            class="btn btn-primary">Finalizar</a>
{{--                         <a href="{{ route('pedido.pay', ['mesa' => $mesa, 'metodo_pago' => 'Transferencia bancaria']) }}"
                            class="btn btn-primary">Transferencia</a>
                        <a href="{{ route('pedido.pay', ['mesa' => $mesa, 'metodo_pago' => 'Tarjeta de crédito/débito']) }}"
                            class="btn btn-primary">Crédito / Débito</a>
                        <a href="{{ route('pedido.pay', ['mesa' => $mesa, 'metodo_pago' => 'Otros']) }}"
                            class="btn btn-primary">Bizum, paypal, etc</a> --}}
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection


@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const recibidoInput = document.getElementById('recibido');
            const faltaInput = document.getElementById('falta');
            const devolverInput = document.getElementById('devolver');
            const btnReset = document.getElementById('btn-resetear');

            const totalCuenta = parseFloat(faltaInput.value) || 0;

            const toCents = (value) => Math.round(parseFloat(value || 0) * 100);
            const fromCents = (value) => (value / 100).toFixed(2);

            let recibidoCents = 0;
            const totalCents = toCents(totalCuenta);

            function recalcular() {
                const diferencia = recibidoCents - totalCents;

                if (diferencia >= 0) {
                    devolverInput.value = fromCents(diferencia);
                    faltaInput.value = "0.00";
                } else {
                    faltaInput.value = fromCents(Math.abs(diferencia));
                    devolverInput.value = "0.00";
                }
            }

            function actualizarDesdeBotones() {
                recibidoInput.value = fromCents(recibidoCents);
                recalcular();
            }

            document.querySelectorAll('.info-box[data-value]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const value = toCents(btn.dataset.value);
                    recibidoCents += value;
                    actualizarDesdeBotones();
                });
            });

            recibidoInput.addEventListener('input', () => {
                recibidoCents = toCents(recibidoInput.value);
                recalcular();
            });

            btnReset.addEventListener('click', () => {
                recibidoCents = 0;
                recibidoInput.value = "";
                devolverInput.value = "0.00";
                faltaInput.value = fromCents(totalCents);
            });

        });
    </script>
@endsection
