@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Crear factura - <b>Paso 2.</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('factura.index') }}">Facturas</a>
                </li>
                <li class="breadcrumb-item active">
                    <a href="{{ route('factura.editStep1') }}">Editar paso 1</a>
                </li>
                <li class="breadcrumb-item active">Crear paso 2</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Creando línea</h3>
                </div>
                {{-- {{ dd(session('factura')) }} --}}
                <form action="{{ route('factura.storeLineSession') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        <div class="form-group">
                            <label for="producto_id">Producto</label>
                            <select class="custom-select form-control-border" id="producto_id" name="producto_id" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}"
                                        {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                        {{ $producto->medida_nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" class="form-control form-control-border" id="cantidad" name="cantidad"
                                step="0.01" min="1" required value="{{ old('cantidad') }}">
                        </div>

                        <div class="form-group">
                            <label for="precio_unitario">Precio unitario</label>
                            <input type="number" class="form-control form-control-border" id="precio_unitario"
                                name="precio_unitario" step="0.01" min="0.01" required
                                value="{{ old('precio_unitario') }}">
                        </div>

                        <div class="form-group">
                            <label for="descuento">Descuento %</label>
                            <input type="number" class="form-control form-control-border" id="descuento" name="descuento"
                                step="0.01" required value="{{ old('descuento', '0') }}">
                        </div>

                        <div class="form-group">
                            <label for="impuesto">Impuesto %</label>
                            <input type="number" class="form-control form-control-border" id="impuesto" name="impuesto"
                                step="0.01" required value="{{ old('impuesto', '0') }}">
                        </div>
                    </div>

                    <div class="card-footer">
                        @if (count(session('factura.lineas')) > 0)
                            <button type="button" class="btn btn-default " data-toggle="modal"
                                data-target="#modal-confirmation">
                                Finalizar factura
                            </button>
                        @endif

                        <button type="submit" class="btn btn-primary float-right">Guardar línea</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- LINEAS CREADAS -->
    @if (count(session('factura.lineas')) > 0)
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="card">

                    <div class="card-body p-0">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Impuesto</th>
                                    <th>Subtotal</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (session('factura.lineas') as $index => $linea)
                                    <tr class="clickable-row" data-href="{{ route('factura.edit.lineSession', $index) }}">
                                        <td>{{ $linea['nombre'] }}</td>
                                        <td>{{ $linea['cantidad'] }}</td>
                                        <td>{{ $linea['impuesto'] }}</td>
                                        <td>{{ $linea['subtotal'] }}</td>
                                        <td>{{ $linea['total'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODALES -->
    <div class="modal fade" id="modal-confirmation">
        <div class="modal-dialog">
            <div class="modal-content bg-default">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmar finalización</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>¿Añadiste todos los productos?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('factura.store', ['tipo' => 'compra']) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Si</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.querySelectorAll('.clickable-row').forEach(row => {
            row.addEventListener('click', () => {
                window.location = row.dataset.href
            })
        })
    </script>
@endsection
