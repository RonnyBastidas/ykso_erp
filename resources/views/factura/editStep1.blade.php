@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Editando - <b>Paso 1.</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('factura.index') }}">Facturas</a>
                </li>
                <li class="breadcrumb-item active">Editando paso 1</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <form action="{{ route('factura.updateFacturaSession') }}" method="POST">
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
                                value="{{ old('numero_factura', session('factura.numero_factura')) }}" name="numero_factura"
                                maxlength="100" required>
                        </div>

                        <div class="form-group">
                            <label for="fecha_emision">Fecha de emision</label>
                            <input type="date" class="form-control form-control-border" id="fecha_emision" max=""
                                value="{{ old('fecha_emision', session('factura.fecha_emision')) }}" name="fecha_emision"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="metodo_pago">Método de pago</label>
                            <select class="custom-select form-control-border" id="metodo_pago" name="metodo_pago" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($metodosPago as $metodo)
                                    <option value="{{ $metodo->nombre }}"
                                        {{ old('metodo_pago', session('factura.metodo_pago')) == $metodo->nombre ? 'selected' : '' }}>
                                        {{ $metodo->nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="moneda">Moneda ISO 4217</label>
                            <select class="custom-select form-control-border" id="moneda" name="moneda" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($isos as $iso)
                                    <option value="{{ $iso->iso }}"
                                        {{ old('moneda', session('factura.moneda')) == $iso->iso ? 'selected' : '' }}>
                                        {{ $iso->iso }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado</label>
                            <select class="custom-select form-control-border" id="estado" name="estado" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($estadosFactura as $estado)
                                    <option value="{{ $estado->nombre }}"
                                        {{ old('estado', session('factura.estado')) == $estado->nombre ? 'selected' : '' }}>
                                        {{ $estado->nombre }}
                                    </option>
                                @endforeach

                            </select>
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
                                name="nombre_emisor" maxlength="100" required
                                value="{{ old('nombre_emisor', session('factura.nombre_emisor')) }}">
                        </div>

                        <div class="form-group">
                            <label for="cifnif_emisor">CIF/NIF del emisor</label>
                            <input type="text" class="form-control form-control-border" id="cifnif_emisor"
                                name="cifnif_emisor" maxlength="100" required
                                value="{{ old('cifnif_emisor', session('factura.cifnif_emisor')) }}">
                        </div>

                        <div class="form-group">
                            <label for="domicilio_emisor">Domicilio del emisor</label>
                            <input type="text" class="form-control form-control-border" id="domicilio_emisor"
                                name="domicilio_emisor" maxlength="250" required
                                value="{{ old('domicilio_emisor', session('factura.domicilio_emisor')) }}">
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
                                name="nombre_cliente" maxlength="100" required
                                value="{{ old('nombre_cliente', session('factura.nombre_cliente')) }}">
                        </div>

                        <div class="form-group">
                            <label for="cifnif_cliente">CIF/NIF del cliente</label>
                            <input type="text" class="form-control form-control-border" id="cifnif_cliente"
                                name="cifnif_cliente" maxlength="100" required
                                value="{{ old('cifnif_cliente', session('factura.cifnif_cliente')) }}">
                        </div>

                        <div class="form-group">
                            <label for="domicilio_cliente">Domicilio del cliente</label>
                            <input type="text" class="form-control form-control-border" id="domicilio_cliente"
                                name="domicilio_cliente" maxlength="250" required
                                value="{{ old('domicilio_cliente', session('factura.domicilio_cliente')) }}">
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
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
