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
<form action="{{ route('factura.storeFacturaSession') }}" method="POST">
    @csrf

    <!-- DATOS GENERALES -->
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Datos generales</h3>
                </div>

                <div class="card-body">

                    <div class="form-group">
                        <label for="numero_factura">Número de factura</label>
                        <input type="text" class="form-control form-control-border" id="numero_factura"
                            name="numero_factura" maxlength="100" required value="{{ $factura->numero_factura }}">
                    </div>

                    <div class="form-group">
                        <label for="fecha_emision">Fecha de emision</label>
                        <input type="date" class="form-control form-control-border" id="fecha_emision" max=""
                            name="fecha_emision" required value="{{ $factura->fecha_emision }}">
                    </div>

                    <div class="form-group">
                        <label for="metodo_pago">Método de pago</label>
                        <input type="text" class="form-control form-control-border" id="metodo_pago"
                            name="metodo_pago" maxlength="100" required value="{{ $factura->metodo_pago }}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="moneda">Moneda ISO 4217</label>
                        <input type="text" class="form-control form-control-border" id="moneda"
                            name="moneda" maxlength="100" required value="{{ $factura->moneda }}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <input type="text" class="form-control form-control-border" id="estado"
                            name="estado" maxlength="100" required value="{{ $factura->estado }}" disabled>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- DATOS EMISOR -->
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-primary">

                <div class="card-header">
                    <h3 class="card-title">Emisor</h3>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <label for="nombre_emisor">Nombre del emisor</label>
                        <input type="text" class="form-control form-control-border" id="nombre_emisor"
                            name="nombre_emisor" maxlength="100" required value="{{ $factura->nombre_emisor }}"
                            disabled>
                    </div>

                    <div class="form-group">
                        <label for="cifnif_emisor">CIF/NIF del emisor</label>
                        <input type="text" class="form-control form-control-border" id="cifnif_emisor"
                            name="cifnif_emisor" maxlength="100" required value="{{ $factura->cifnif_emisor }}"
                            disabled>
                    </div>

                    <div class="form-group">
                        <label for="domicilio_emisor">Domicilio del emisor</label>
                        <input type="text" class="form-control form-control-border" id="domicilio_emisor"
                            name="domicilio_emisor" maxlength="250" required value="{{ $factura->domicilio_emisor }}"
                            disabled>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- DATOS CLIENTE -->
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Cliente</h3>
                </div>

                <div class="card-body">

                    <div class="form-group">
                        <label for="nombre_cliente">Nombre del cliente</label>
                        <input type="text" class="form-control form-control-border" id="nombre_cliente"
                            name="nombre_cliente" maxlength="100" required value="{{ $factura->nombre_cliente }}"
                            disabled>
                    </div>

                    <div class="form-group">
                        <label for="cifnif_cliente">CIF/NIF del cliente</label>
                        <input type="text" class="form-control form-control-border" id="cifnif_cliente"
                            name="cifnif_cliente" maxlength="100" required value="{{ $factura->cifnif_cliente }}"
                            disabled>
                    </div>

                    <div class="form-group">
                        <label for="domicilio_cliente">Domicilio del cliente</label>
                        <input type="text" class="form-control form-control-border" id="domicilio_cliente"
                            name="domicilio_cliente" maxlength="250" required disabled
                            value="{{ $factura->domicilio_cliente }}">
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- LINEAS CREADAS -->
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">

                <div class="card-body p-0">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($factura->lineas as $linea)
                            <tr>
                                <td>{{ $linea->producto->nombre }}</td>
                                <td>{{ $linea->cantidad }}</td>
                                <td>{{ $linea->subtotal }}</td>
                                <td>{{ $linea->total }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</form>
@endsection

@section('script')
<script>
    const hoy = new Date().toISOString().split("T")[0];
    document.getElementById("fecha_emision").setAttribute("max", hoy);
</script>
@endsection