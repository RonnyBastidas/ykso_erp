@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Receta - <b>{{ $receta->nombre }}</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">

                <li class="breadcrumb-item active">
                    <a href="{{ route('receta.index') }}">Recetas</a>
                </li>

                <li class="breadcrumb-item active">{{ $receta->nombre }}</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="btn-group">
                        <a class="btn btn-danger" data-toggle="modal" data-target="#modal-receta-delete">
                            Borrar receta.
                        </a>
                        <a class="btn btn-primary" data-toggle="modal" data-target="#modal-receta_producto-store">
                            Agregar productos.
                        </a>
                        <a class="btn btn-secondary" data-toggle="modal" data-target="#modal-create-receta-preparacion">
                            Agregar preparación.
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLA CON LOS PRODUCTOS QUE TIENE LA RECETA --}}
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">
                        Productos
                    </h3>
                </div>

                <div class="card-body p-0">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($receta->receta_productos as $receta_producto)
                                <tr class="clickable-row" data-href="{{ route('receta_producto.edit', $receta_producto) }}">
                                    <td>{{ $receta_producto->producto->medida_nombre }}</td>
                                    <td class="text-center">{{ $receta_producto->cantidad }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="text-lime">
                                <th><b>Precio de compra</b></th>
                                <th class="text-center">
                                    {{ $receta->precio_compra_con_impuesto ?? '0' }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>

    @if ($receta->receta_preparaciones->count())
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            Preparación
                        </h3>
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Orden</th>
                                    <th class="text-center">Nombre</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($receta->receta_preparaciones as $receta_preparacion)
                                    <tr class="clickable-row"
                                        data-href="{{ route('receta.preparacion.edit', $receta_preparacion) }}">
                                        <td>{{ $receta_preparacion->orden }}</td>
                                        <td class="text-center">{{ $receta_preparacion->nombre }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="modal fade" id="modal-create-receta-preparacion" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Agregando preparación</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('receta.preparacion.store', $receta) }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre') }}">
                        </div>

                        <div class="form-group">
                            <label for="preparacion">Preparación</label>
                            <textarea class="form-control" rows="15" id="preparacion" name="preparacion" maxlength="2000" required>{{ old('preparacion') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-receta_producto-store" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Agregando producto</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('receta_producto.store', $receta) }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="producto_id">Producto</label>
                            <select class="custom-select form-control-border" id="producto_id" name="producto_id"
                                required>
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
                            <input type="number" class="form-control form-control-border" id="cantidad"
                                name="cantidad" step="0.01" min="1" required value="{{ old('cantidad') }}">
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Continuar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- MODAL PARA ELIMINAR RECETA --}}
    <div class="modal fade" id="modal-receta-delete">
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
                        ¿Estás seguro de que deseas borrar esta receta?
                    </p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('receta.destroy', $receta) }}" method="POST">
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
