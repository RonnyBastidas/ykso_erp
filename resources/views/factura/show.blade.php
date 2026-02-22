@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Nº Factura - <b>{{ $factura->numero_factura }}</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('factura.index') }}">Facturas</a>
                </li>
                <li class="breadcrumb-item active">{{ $factura->numero_factura }}</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    @if ($factura->tipo != 'compra')
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="btn-group">
                            <button class="btn btn-primary" data-toggle="modal" data-target="#modal-factura-venta-update">
                                Agregar datos del cliente
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-12">

            <div class="invoice p-3 mb-3" id="invoice">
                <div class="row">
                    <div class="col-12">
                        <h4>
                            <i class="fas fa-globe"></i> {{ $factura->nombre_emisor }}
                            <small class="float-right">Fecha:
                                {{ date('d-m-Y', strtotime($factura->fecha_emision)) }}</small>
                        </h4>
                    </div>
                </div>
                <div class="row invoice-info">
                    <div class="col-sm-4 invoice-col">
                        EMISOR
                        <address>
                            <strong>{{ $factura->nombre_emisor }}</strong><br>
                            {{ $factura->domicilio_emisor }}<br>
                            {{ $factura->cifnif_emisor }}<br>
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        RECEPTOR
                        <address>
                            <strong>{{ $factura->nombre_cliente }}</strong><br>
                            {{ $factura->domicilio_cliente }}<br>
                            {{ $factura->cifnif_cliente }}<br>
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        <b> Nº Factura </b>{{ $factura->numero_factura }}<br>
                        <b> Método pago </b>{{ $factura->metodo_pago }}<br>
                        <b> Moneda </b>{{ $factura->moneda }}<br>
                        <b> Estado </b>{{ $factura->estado }}<br>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 table-responsive table-hover">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio unitario</th>
                                    <th>Descuento</th>
                                    <th>Impuesto</th>
                                    <th>Subtotal</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($factura->lineas as $linea)
                                    <tr>
                                        <td>{{ $linea->producto->nombre }}</td>
                                        <td>{{ $linea->cantidad }}</td>
                                        <td>{{ $linea->precio_unitario }}</td>
                                        <td>{{ $linea->descuento }}</td>
                                        <td>{{ $linea->impuesto }}</td>
                                        <td>{{ $linea->subtotal }}</td>
                                        <td>{{ $linea->total }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row">

                    <div class="col-6">
                        <p class="lead">Resumen de totales</p>

                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <th style="width:50%">Subtotal:</th>
                                    <td>{{ $factura->importe_base }}</td>
                                </tr>
                                <tr>
                                    <th>Impuestos</th>
                                    <td>{{ $factura->impuestos }}</td>
                                </tr>
                                <tr>
                                    <th>Total:</th>
                                    <td>{{ $factura->importe_total }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row no-print">
                    <div class="col-12">
                        <button type="button" class="btn btn-success float-right" style="margin-right: 5px;"
                            id="btn-pdf">
                            <i class="fas fa-download"></i> Generar PDF
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="modal-factura-venta-update" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">
                <div class="modal-header">
                    <h4 class="modal-title">Editando</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('factura.venta.update', $factura) }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="modal-body">

                        <div class="form-group">
                            <label for="nombre_cliente">Nombre del cliente</label>
                            <input type="text" class="form-control form-control-border" id="nombre_cliente"
                                name="nombre_cliente" maxlength="100" required value="{{ old('nombre_cliente') }}">
                        </div>

                        <div class="form-group">
                            <label for="cifnif_cliente">CIF/NIF del cliente</label>
                            <input type="text" class="form-control form-control-border" id="cifnif_cliente"
                                name="cifnif_cliente" maxlength="100" required value="{{ old('cifnif_cliente') }}">
                        </div>

                        <div class="form-group">
                            <label for="domicilio_cliente">Domicilio del cliente</label>
                            <input type="text" class="form-control form-control-border" id="domicilio_cliente"
                                name="domicilio_cliente" maxlength="250" required value="{{ old('domicilio_cliente') }}">
                        </div>

                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
/*         const hoy = new Date().toISOString().split("T")[0];
        document.getElementById("fecha_emision").setAttribute("max", hoy); */

        document.getElementById('btn-pdf').addEventListener('click', function() {
            const invoice = document.getElementById('invoice');

            const opciones = {
                margin: 10,
                filename: 'factura-{{ $factura->numero_factura }}.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    letterRendering: true
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            // Ocultar temporalmente el botón
            const btnPdf = document.getElementById('btn-pdf');
            btnPdf.style.display = 'none';

            html2pdf().set(opciones).from(invoice).save().then(() => {
                // Mostrar el botón de nuevo
                btnPdf.style.display = 'block';
            });
        });
    </script>
@endsection
