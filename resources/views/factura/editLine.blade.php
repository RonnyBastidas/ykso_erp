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
                <li class="breadcrumb-item active">Editando línea</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Editando línea {{ $indexActual + 1 }}</h3>
                </div>

                <form action="{{ route('factura.updateLineSession', $indexActual) }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="card-body">

                        <div class="form-group">
                            <label for="producto_id">Producto</label>
                            <select class="custom-select form-control-border" id="producto_id" name="producto_id" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}"
                                        {{ old('producto_id', $linea['producto_id']) == $producto->id ? 'selected' : '' }}>
                                        {{ $producto->medida_nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" class="form-control form-control-border" id="cantidad" name="cantidad"
                                step="0.01" min="1" required value="{{ old('cantidad', $linea['cantidad']) }}">
                        </div>

                        <div class="form-group">
                            <label for="precio_unitario">Precio unitario</label>
                            <input type="number" class="form-control form-control-border" id="precio_unitario"
                                name="precio_unitario" step="0.01" min="0.01" required
                                value="{{ old('precio_unitario', $linea['precio_unitario']) }}">
                        </div>

                        <div class="form-group">
                            <label for="descuento">Descuento %</label>
                            <input type="number" class="form-control form-control-border" id="descuento" name="descuento"
                                step="0.01" required value="{{ old('descuento', $linea['descuento']) }}">
                        </div>

                        <div class="form-group">
                            <label for="impuesto">Impuesto %</label>
                            <input type="number" class="form-control form-control-border" id="impuesto" name="impuesto"
                                step="0.01" required value="{{ old('impuesto', $linea['impuesto']) }}">
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="button" class="btn btn-danger " data-toggle="modal"
                            data-target="#modal-delete-linea">
                            Borrar esta línea
                        </button>

                        <button type="submit" class="btn btn-primary float-right">Guardar cambios</button>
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
                                    <th>Subtotal</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (session('factura.lineas') as $index => $linea)
                                    <tr class="{{ $index == $indexActual ? 'bg-secondary' : 'clickable-row ' }}"
                                        data-href="{{ route('factura.edit.lineSession', $index) }}">
                                        <td>{{ $linea['nombre'] }}</td>
                                        <td>{{ $linea['cantidad'] }}</td>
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


    <div class="modal fade" id="modal-delete-linea">
        <div class="modal-dialog">
            <div class="modal-content bg-default">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmar eliminación</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>
                        ¿Estás seguro de que deseas borrar esta línea?
                    </p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('factura.linea.destroy', $indexActual) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Si</button>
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
